<?php

namespace Tests\Feature;

use App\Models\Core\User;
use App\Models\Learning\Course;
use App\Models\Learning\CourseEnrollment;
use App\Models\Learning\Lesson;
use App\Models\Learning\Section;
use App\Services\Learning\CourseProgressProjection;
use App\Services\Learning\CourseWorkspaceQuery;
use App\Services\Learning\UpdateCourseProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CourseWorkspaceServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_workspace_query_and_projection_use_the_loaded_course_sequence(): void
    {
        [$student, $course, $sections, $lessons] = $this->createCourseGraph();
        $query = app(CourseWorkspaceQuery::class);
        $projection = app(CourseProgressProjection::class);

        $this->assertSame(array_column($lessons, 'id'), $query->lessonIds($course));
        $this->assertSame($lessons[1]['id'], $query->adjacent($course, $lessons[0]['id'])['lesson']->id);
        $this->assertSame($lessons[0]['id'], $query->adjacent($course, $lessons[1]['id'], 'previous')['lesson']->id);
        $this->assertNull($query->lesson($course, 999999));

        $completed = [$lessons[0]['id']];
        $this->assertSame(50, $projection->sectionPercentage($sections[0], $completed));
        $this->assertSame(33, $projection->coursePercentage($course, $completed));
        $this->assertSame([$sections[0]->id], $projection->unlockedSectionIds($course, $completed, 80));
        $this->assertSame($lessons[1]['id'], $query->firstAccessible($course, [$sections[0]->id], $completed)['lesson']->id);

        $completed[] = $lessons[1]['id'];
        $this->assertSame([$sections[0]->id, $sections[1]->id], $projection->unlockedSectionIds($course, $completed, 80));
        $this->assertSame($lessons[2]['id'], $query->firstAccessible($course, [$sections[0]->id, $sections[1]->id], $completed)['lesson']->id);
        $this->assertSame($student->id, CourseEnrollment::where('course_id', $course->id)->value('user_id'));
    }

    public function test_progress_command_updates_current_and_legacy_enrollment_records_atomically(): void
    {
        [$student, $course] = $this->createCourseGraph();

        app(UpdateCourseProgress::class)->handle($student, $course, 67);

        $this->assertDatabaseHas('course_enrollments', [
            'course_id' => $course->id,
            'user_id' => $student->id,
            'progress_percentage' => 67,
        ]);
        $this->assertDatabaseHas('course_user', [
            'course_id' => $course->id,
            'user_id' => $student->id,
            'progress' => 67,
        ]);

        $this->expectException(\InvalidArgumentException::class);
        app(UpdateCourseProgress::class)->handle($student, $course, 101);
    }

    /** @return array{0: User, 1: Course, 2: list<Section>, 3: list<array{id: int, title: string}>} */
    private function createCourseGraph(): array
    {
        $instructor = User::factory()->create();
        $student = User::factory()->create();
        $course = Course::create([
            'instructor_id' => $instructor->id,
            'title' => 'Service-oriented learning',
            'slug' => 'service-oriented-learning-'.str()->random(8),
            'description' => 'A synthetic course graph for isolated service tests.',
            'difficulty_level' => 'beginner',
            'is_published' => true,
            'is_approved' => true,
            'is_free' => true,
            'published_at' => now(),
        ]);

        $sections = collect(['Foundations', 'Application'])->map(fn (string $title, int $index) => Section::create([
            'course_id' => $course->id,
            'title' => $title,
            'order' => $index + 1,
            'is_locked' => false,
        ]))->all();

        $lessons = collect([
            [$sections[0], 'Boundary one', 1],
            [$sections[0], 'Boundary two', 2],
            [$sections[1], 'Boundary three', 1],
        ])->map(function (array $definition) use ($course): array {
            [$section, $title, $order] = $definition;
            $lesson = Lesson::create([
                'section_id' => $section->id,
                'title' => $title,
                'slug' => $course->slug.'-'.str()->slug($title),
                'content' => '<p>Recorded test lesson.</p>',
                'duration_minutes' => 5,
                'order' => $order,
                'published_at' => now(),
            ]);

            return ['id' => (int) $lesson->id, 'title' => $lesson->title];
        })->all();

        CourseEnrollment::create([
            'course_id' => $course->id,
            'user_id' => $student->id,
            'enrolled_at' => now(),
            'progress_percentage' => 0,
        ]);
        DB::table('course_user')->insert([
            'course_id' => $course->id,
            'user_id' => $student->id,
            'progress' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $course->load(['sections' => fn ($query) => $query->orderBy('order'), 'sections.lessons' => fn ($query) => $query->orderBy('order')]);

        return [$student, $course, $sections, $lessons];
    }
}
