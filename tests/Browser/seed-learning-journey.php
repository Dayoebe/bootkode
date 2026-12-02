<?php

declare(strict_types=1);

use App\Models\Ai\AiLearningProfile;
use App\Models\Assessment\Assessment;
use App\Models\Assessment\Question;
use App\Models\Career\JobPortal;
use App\Models\Core\User;
use App\Models\Learning\Course;
use App\Models\Learning\CourseCategory;
use App\Models\Learning\CourseEnrollment;
use App\Models\Learning\Lesson;
use App\Models\Learning\Section;
use App\Services\Career\JobRequirementService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$action = $argv[1] ?? '';
$scenario = $argv[2] ?? '';
$manifestPath = $argv[3] ?? '';
$allowedScenarios = ['app-reliability', 'career-intelligence', 'complete-learning-journey', 'learning-profile'];
$database = (string) DB::connection()->getDatabaseName();

if (! $app->environment('testing')) {
    throw new RuntimeException('Browser fixtures require APP_ENV=testing.');
}
if (! str_ends_with($database, '_test') && ! str_ends_with($database, '_testing')) {
    throw new RuntimeException("Refusing browser fixtures in non-test database: {$database}");
}
if (! in_array($scenario, $allowedScenarios, true)) {
    throw new InvalidArgumentException('Unknown browser scenario.');
}
if ($manifestPath === '' || ! str_starts_with(realpath(dirname($manifestPath)) ?: '', sys_get_temp_dir())) {
    throw new RuntimeException('The fixture manifest must be stored under the system temporary directory.');
}

/** @param array<int, int|string> $ids */
function deleteWhereIn(string $table, string $column, array $ids): void
{
    if ($ids !== [] && Schema::hasTable($table) && Schema::hasColumn($table, $column)) {
        DB::table($table)->whereIn($column, $ids)->delete();
    }
}

/** @return array<string, mixed> */
function readManifest(string $path, string $scenario, string $database): array
{
    if (! is_file($path)) {
        throw new RuntimeException('Fixture manifest does not exist.');
    }

    $manifest = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
    if (($manifest['scenario'] ?? null) !== $scenario || ($manifest['database'] ?? null) !== $database) {
        throw new RuntimeException('Fixture manifest does not match this scenario and database.');
    }
    if (! preg_match('/^browser-harness-[a-z0-9]{12}$/', (string) ($manifest['marker'] ?? ''))) {
        throw new RuntimeException('Fixture manifest marker is invalid.');
    }

    return $manifest;
}

/** @param array<string, mixed> $manifest */
function cleanup(array $manifest): void
{
    $ids = $manifest['cleanup'] ?? [];
    $userIds = array_map('intval', $ids['user_ids'] ?? []);
    $courseIds = array_map('intval', $ids['course_ids'] ?? []);
    $sectionIds = array_map('intval', $ids['section_ids'] ?? []);
    $lessonIds = array_map('intval', $ids['lesson_ids'] ?? []);
    $assessmentIds = array_map('intval', $ids['assessment_ids'] ?? []);
    $questionIds = array_map('intval', $ids['question_ids'] ?? []);
    $jobIds = array_map('intval', $ids['job_ids'] ?? []);
    $categoryIds = array_map('intval', $ids['category_ids'] ?? []);
    $marker = (string) $manifest['marker'];

    $unexpectedUsers = User::whereIn('id', $userIds)->where('email', 'not like', $marker.'-%@example.test')->count();
    $unexpectedCourses = Course::whereIn('id', $courseIds)->where('slug', 'not like', $marker.'-%')->count();
    $unexpectedJobs = JobPortal::withTrashed()->whereIn('id', $jobIds)->where('slug', 'not like', $marker.'-%')->count();
    if ($unexpectedUsers || $unexpectedCourses || $unexpectedJobs) {
        throw new RuntimeException('Cleanup refused records that do not carry the fixture marker.');
    }

    foreach (DB::table('certificates')->whereIn('user_id', $userIds)->get(['pdf_path', 'qr_code_path']) as $certificate) {
        Storage::disk('public')->delete(array_filter([$certificate->pdf_path, $certificate->qr_code_path]));
    }

    DB::transaction(function () use ($userIds, $courseIds, $sectionIds, $lessonIds, $assessmentIds, $questionIds, $jobIds, $categoryIds): void {
        foreach (['student_answers', 'learning_sessions', 'assessment_attempts'] as $table) {
            deleteWhereIn($table, 'user_id', $userIds);
        }
        foreach (['saved_resources', 'lesson_progress', 'lesson_user'] as $table) {
            deleteWhereIn($table, 'user_id', $userIds);
        }
        foreach (['user_progress', 'course_enrollments', 'course_user', 'downloadable_contents', 'course_reviews', 'wishlists'] as $table) {
            deleteWhereIn($table, 'user_id', $userIds);
        }
        foreach (['ai_learning_profiles', 'competency_evidence', 'job_applications', 'learning_goals', 'user_achievements'] as $table) {
            deleteWhereIn($table, 'user_id', $userIds);
        }
        foreach (['gamification_transactions', 'gamification_data', 'user_badges', 'user_store_purchases'] as $table) {
            deleteWhereIn($table, 'user_id', $userIds);
        }
        deleteWhereIn('certificates', 'user_id', $userIds);
        deleteWhereIn('model_has_roles', 'model_id', $userIds);
        deleteWhereIn('model_has_permissions', 'model_id', $userIds);
        deleteWhereIn('personal_access_tokens', 'tokenable_id', $userIds);

        deleteWhereIn('student_answers', 'assessment_id', $assessmentIds);
        deleteWhereIn('questions', 'id', $questionIds);
        deleteWhereIn('assessments', 'id', $assessmentIds);
        if ($lessonIds !== [] && Schema::hasTable('saved_resources')) {
            DB::table('saved_resources')
                ->where('resourceable_type', Lesson::class)
                ->whereIn('resourceable_id', $lessonIds)
                ->delete();
        }
        deleteWhereIn('lesson_user', 'lesson_id', $lessonIds);
        deleteWhereIn('lesson_progress', 'lesson_id', $lessonIds);
        deleteWhereIn('user_progress', 'lesson_id', $lessonIds);
        deleteWhereIn('lessons', 'id', $lessonIds);
        deleteWhereIn('sections', 'id', $sectionIds);
        deleteWhereIn('course_enrollments', 'course_id', $courseIds);
        deleteWhereIn('course_user', 'course_id', $courseIds);
        deleteWhereIn('user_progress', 'course_id', $courseIds);
        deleteWhereIn('courses', 'id', $courseIds);
        deleteWhereIn('job_portal', 'id', $jobIds);
        deleteWhereIn('course_categories', 'id', $categoryIds);

        if (Schema::hasTable('activity_log')) {
            DB::table('activity_log')->where(function ($query) use ($userIds): void {
                $query->where(function ($inner) use ($userIds): void {
                    $inner->where('causer_type', User::class)->whereIn('causer_id', $userIds);
                })->orWhere(function ($inner) use ($userIds): void {
                    $inner->where('subject_type', User::class)->whereIn('subject_id', $userIds);
                });
            })->delete();
        }
        deleteWhereIn('users', 'id', $userIds);
    });
}

if ($action === 'cleanup') {
    cleanup(readManifest($manifestPath, $scenario, $database));
    if (! unlink($manifestPath)) {
        throw new RuntimeException('Fixtures were removed, but the manifest could not be deleted.');
    }
    fwrite(STDOUT, "Removed {$scenario} fixtures from {$database}.\n");
    exit(0);
}
if ($action !== 'setup') {
    throw new InvalidArgumentException('Use setup or cleanup.');
}
if (is_file($manifestPath)) {
    throw new RuntimeException('Refusing to overwrite an existing fixture manifest.');
}

$password = getenv('BROWSER_TEST_PASSWORD');
if (! is_string($password) || strlen($password) < 16) {
    throw new RuntimeException('BROWSER_TEST_PASSWORD must contain at least 16 characters.');
}

$marker = 'browser-harness-'.Str::lower(Str::random(12));
$cleanup = [
    'user_ids' => [], 'course_ids' => [], 'section_ids' => [], 'lesson_ids' => [],
    'assessment_ids' => [], 'question_ids' => [], 'job_ids' => [], 'category_ids' => [],
];

/** @return array{id: int, email: string, role: string} */
$makeUser = function (string $label, string $role) use ($marker, $password, &$cleanup): array {
    Role::findOrCreate($role, 'web');
    $user = User::factory()->create([
        'name' => 'Browser '.Str::headline($label),
        'email' => "{$marker}-{$label}@example.test",
        'password' => Hash::make($password),
        'role' => $role,
        'email_verified_at' => now(),
        'is_active' => true,
    ]);
    $user->syncRoles([$role]);
    $cleanup['user_ids'][] = $user->id;

    return ['id' => (int) $user->id, 'email' => $user->email, 'role' => $role];
};

/** @return array<string, mixed> */
$makeCourse = function (string $label, array $learner) use ($marker, &$cleanup): array {
    $instructor = User::findOrFail($learner['instructor_id']);
    $course = Course::withoutEvents(fn () => Course::create([
        'instructor_id' => $instructor->id,
        'title' => $label,
        'slug' => $marker.'-'.Str::slug($label),
        'description' => 'Synthetic browser fixture created only in the guarded test database.',
        'price' => 0,
        'is_free' => true,
        'is_published' => true,
        'is_approved' => true,
        'published_at' => now(),
        'has_offline_content' => false,
    ]));
    $section = Section::create(['course_id' => $course->id, 'title' => 'Browser practice', 'order' => 1, 'is_locked' => false]);
    $lessons = collect([
        ['title' => 'Evidence and boundaries', 'content' => '<p>Verify evidence at the server boundary.</p>', 'order' => 1],
        ['title' => 'Review and reflect', 'content' => '<p>Review the recorded result before continuing.</p>', 'order' => 2],
    ])->map(fn (array $attributes) => Lesson::withoutEvents(fn () => Lesson::create([
        'section_id' => $section->id,
        'slug' => $marker.'-'.$course->id.'-'.Str::slug($attributes['title']),
        'published_at' => now(),
        'content_type' => 'text',
        'duration_minutes' => 5,
        ...$attributes,
    ])));
    CourseEnrollment::create([
        'course_id' => $course->id, 'user_id' => $learner['id'], 'enrolled_at' => now(),
        'progress_percentage' => 0, 'is_completed' => false, 'enrollment_type' => 'browser-fixture', 'amount_paid' => 0,
    ]);
    DB::table('course_user')->insert([
        'course_id' => $course->id, 'user_id' => $learner['id'], 'progress' => 0,
        'created_at' => now(), 'updated_at' => now(),
    ]);
    $cleanup['course_ids'][] = $course->id;
    $cleanup['section_ids'][] = $section->id;
    $cleanup['lesson_ids'] = [...$cleanup['lesson_ids'], ...$lessons->pluck('id')->all()];

    return [
        'id' => (int) $course->id,
        'title' => $course->title,
        'slug' => $course->slug,
        'path' => route('course.view', $course->slug, false),
        'lesson_ids' => $lessons->pluck('id')->map(fn ($id) => (int) $id)->all(),
        'lesson_titles' => $lessons->pluck('title')->all(),
    ];
};

$fixtures = DB::transaction(function () use ($scenario, $marker, $makeUser, $makeCourse, &$cleanup): array {
    $widths = [390, 768, 1024, 1440];

    if ($scenario === 'learning-profile') {
        $categories = collect(['Business practice', 'Communication and languages'])->map(function (string $name) use ($marker, &$cleanup): CourseCategory {
            $category = CourseCategory::create(['name' => Str::headline($marker).' '.$name]);
            $cleanup['category_ids'][] = $category->id;
            return $category;
        });

        return [
            'accounts' => collect($widths)->mapWithKeys(fn (int $width) => [$width => $makeUser("profile-{$width}", User::ROLE_STUDENT)])->all(),
            'categories' => $categories->map(fn (CourseCategory $category) => ['id' => (int) $category->id, 'name' => $category->name])->all(),
            'profile_path' => route('learning.profile', absolute: false),
            'dashboard_path' => route('student.dashboard', absolute: false),
        ];
    }

    if ($scenario === 'career-intelligence') {
        $sets = [];
        foreach ($widths as $width) {
            $reviewer = $makeUser("career-reviewer-{$width}", User::ROLE_ACADEMY_ADMIN);
            $learner = $makeUser("career-learner-{$width}", User::ROLE_STUDENT);
            $job = JobPortal::withoutEvents(fn () => JobPortal::create([
                'posted_by' => $reviewer['id'],
                'title' => "Browser SQL Analyst {$width}",
                'slug' => "{$marker}-career-{$width}",
                'description' => 'SQL is essential. Python is preferred.',
                'requirements' => 'SQL is essential. Python is preferred.',
                'company_name' => 'Browser Fixture Company',
                'company_industry' => 'Technology',
                'category' => 'analytics',
                'location' => 'Lagos',
                'employment_type' => 'full-time',
                'work_type' => 'hybrid',
                'status' => 'active',
                'is_public' => true,
                'application_method' => 'internal',
                'expires_at' => now()->addWeek(),
            ]));
            $job->refresh();
            Auth::loginUsingId($reviewer['id']);
            $requirements = app(JobRequirementService::class);
            $requirements->publish($job->id, [
                ['kind' => 'skill', 'label' => 'SQL', 'mandatory' => true, 'minimum_years' => null, 'excerpt' => 'SQL is essential.'],
                ['kind' => 'skill', 'label' => 'Python', 'mandatory' => false, 'minimum_years' => null, 'excerpt' => 'Python is preferred.'],
            ], $requirements->hash($job), 'Checked the synthetic source and its mandatory and preferred distinction.');
            Auth::logout();
            $cleanup['job_ids'][] = $job->id;
            $sets[(string) $width] = ['learner' => $learner, 'reviewer' => $reviewer, 'job' => ['id' => (int) $job->id, 'title' => $job->title]];
        }

        return ['sets' => $sets, 'career_path' => route('career.centre', absolute: false), 'review_path' => route('career.review', absolute: false)];
    }

    if ($scenario === 'complete-learning-journey') {
        $sets = [];
        foreach ($widths as $width) {
            $instructor = $makeUser("journey-instructor-{$width}", User::ROLE_INSTRUCTOR);
            $learner = $makeUser("journey-learner-{$width}", User::ROLE_STUDENT);
            $course = $makeCourse("Browser learning journey {$width}", ['id' => $learner['id'], 'instructor_id' => $instructor['id']]);
            $assessment = Assessment::create([
                'course_id' => $course['id'], 'lesson_id' => $course['lesson_ids'][0],
                'title' => "Browser checkpoint {$width}", 'description' => 'A persisted browser checkpoint.',
                'type' => 'quiz', 'pass_percentage' => 70, 'estimated_duration_minutes' => 5,
                'max_attempts' => 2, 'order' => 1, 'shuffle_questions' => false, 'shuffle_options' => false,
            ]);
            $question = Question::create([
                'assessment_id' => $assessment->id,
                'question_text' => 'Which boundary protects a learner action?',
                'question_type' => 'multiple_choice',
                'options' => ['Only hiding the button', 'Server authorization and enrollment checks'],
                'correct_answers' => [1],
                'explanation' => 'The server rechecks authorization and enrollment.',
                'points' => 1, 'order' => 1,
            ]);
            $cleanup['assessment_ids'][] = $assessment->id;
            $cleanup['question_ids'][] = $question->id;
            $sets[(string) $width] = [
                'learner' => $learner, 'course' => $course, 'assessment_id' => (int) $assessment->id,
                'correct_answer' => 'Server authorization and enrollment checks',
            ];
        }

        return ['sets' => $sets, 'certificates_path' => route('student.certificates.index', absolute: false)];
    }

    $instructor = $makeUser('reliability-instructor', User::ROLE_INSTRUCTOR);
    $learner = $makeUser('reliability-learner', User::ROLE_STUDENT);
    $administrator = $makeUser('reliability-administrator', User::ROLE_ACADEMY_ADMIN);
    AiLearningProfile::create([
        'user_id' => $learner['id'],
        'goal' => 'Verify responsive application reliability',
        'interests' => ['category_ids' => [], 'topics' => ['Browser reliability']],
        'existing_knowledge' => ['skills' => [], 'completed_courses' => [], 'experience' => null, 'practical_experience' => null],
        'learning_preferences' => ['pace' => 'steady', 'formats' => ['reading'], 'minutes_per_week' => 60, 'target_weeks' => 4, 'language' => 'English'],
        'onboarding_completed_at' => now(),
    ]);
    $course = $makeCourse('Browser application reliability', ['id' => $learner['id'], 'instructor_id' => $instructor['id']]);

    return [
        'learner' => $learner,
        'administrator' => $administrator,
        'course' => $course,
        'dashboard_path' => route('student.dashboard', absolute: false),
        'profile_path' => route('profile.view', absolute: false),
        'settings_path' => route('content.settings', absolute: false),
    ];
});

$manifest = [
    'scenario' => $scenario,
    'database' => $database,
    'marker' => $marker,
    'fixtures' => $fixtures,
    'cleanup' => $cleanup,
];
if (file_put_contents($manifestPath, json_encode($manifest, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)) === false) {
    cleanup($manifest);
    throw new RuntimeException("Unable to write fixture manifest: {$manifestPath}");
}

fwrite(STDOUT, "Created {$scenario} fixtures in {$database}.\n");
