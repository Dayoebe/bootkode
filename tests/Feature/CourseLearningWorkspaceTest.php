<?php

namespace Tests\Feature;

use App\Livewire\StudentManagement\CourseView as CourseViewComponent;
use App\Livewire\StudentManagement\CourseView\LessonContentViewer;
use App\Livewire\StudentManagement\CourseView\LessonToolsPanel;
use App\Models\Core\User;
use App\Models\Learning\Course;
use App\Models\Learning\CourseEnrollment;
use App\Models\Learning\Lesson;
use App\Models\Learning\SavedResource;
use App\Models\Learning\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CourseLearningWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_enrolled_student_sees_the_dedicated_learning_workspace_and_real_lesson_content(): void
    {
        [$student, $course, $lesson] = $this->createEnrolledCourse();

        $this->actingAs($student)
            ->get(route('course.view', ['course' => $course->slug]))
            ->assertOk()
            ->assertSee('BootKode Learning')
            ->assertSee('id="dashboard-navigation"', escape: false)
            ->assertSee('aria-label="Mobile dashboard navigation"', escape: false)
            ->assertSee('aria-label="Open navigation"', escape: false)
            ->assertSee($course->title)
            ->assertSee($lesson->title)
            ->assertSee('Course Map')
            ->assertSee('Private note')
            ->assertSee('enhanceBootKodeLesson', escape: false);
    }

    public function test_unenrolled_student_cannot_open_the_learning_workspace(): void
    {
        [, $course] = $this->createEnrolledCourse();
        $otherStudent = User::factory()->create();

        $this->actingAs($otherStudent)
            ->get(route('course.view', ['course' => $course->slug]))
            ->assertForbidden();
    }

    public function test_unlocked_lesson_links_select_the_requested_lesson(): void
    {
        [$student, $course, $firstLesson] = $this->createEnrolledCourse();
        $secondLesson = Lesson::create([
            'section_id' => $firstLesson->section_id,
            'title' => 'Resolve a concrete service',
            'slug' => 'practical-laravel-foundations-resolve-a-concrete-service',
            'description' => 'Select another published lesson from the course map.',
            'content' => '<h2>Second lesson article</h2><p>Bind the contract deliberately.</p>',
            'duration_minutes' => 9,
            'order' => 2,
            'published_at' => now(),
        ]);

        $selectionUrl = route('course.view', ['course' => $course->slug, 'lesson' => $secondLesson->id]);

        $this->actingAs($student)
            ->get(route('course.view', ['course' => $course->slug]))
            ->assertOk()
            ->assertSee($selectionUrl, escape: false)
            ->assertSee('Next Lesson');

        $this->actingAs($student)
            ->get($selectionUrl)
            ->assertOk()
            ->assertSee('Second lesson article')
            ->assertSee('aria-current="step"', escape: false);
    }

    public function test_lesson_interface_dispatches_previous_and_next_navigation_to_its_parent(): void
    {
        [$student, , $firstLesson] = $this->createEnrolledCourse();
        $secondLesson = Lesson::create([
            'section_id' => $firstLesson->section_id,
            'title' => 'Navigate through the interface',
            'slug' => 'practical-laravel-foundations-navigate-through-the-interface',
            'description' => 'Use the lesson navigation controls.',
            'content' => '<h2>Navigation target</h2>',
            'duration_minutes' => 8,
            'order' => 2,
            'published_at' => now(),
        ]);
        $lessons = [$firstLesson->fresh()->toArray(), $secondLesson->fresh()->toArray()];

        Livewire::actingAs($student)
            ->test(LessonContentViewer::class, [
                'lesson' => $firstLesson->fresh(),
                'allLessons' => $lessons,
            ])
            ->call('goToNextLesson')
            ->assertDispatched('advance-to-next-lesson', lessonId: $firstLesson->id);

        Livewire::actingAs($student)
            ->test(LessonContentViewer::class, [
                'lesson' => $secondLesson->fresh(),
                'allLessons' => $lessons,
            ])
            ->call('goToPreviousLesson')
            ->assertDispatched('lesson-selected', lessonId: $firstLesson->id);
    }

    public function test_course_without_published_lessons_has_an_honest_availability_state(): void
    {
        [$student, $course, $lesson] = $this->createEnrolledCourse();
        $lesson->update(['published_at' => null]);

        $this->actingAs($student)
            ->get(route('course.view', ['course' => $course->slug]))
            ->assertOk()
            ->assertSee('Lessons are not available yet')
            ->assertDontSee('No lesson selected');
    }

    public function test_course_completion_stays_observable_before_the_learner_opens_their_certificate(): void
    {
        [$student, $course, $lesson] = $this->createEnrolledCourse();

        Livewire::actingAs($student)
            ->test(CourseViewComponent::class, ['course' => $course->slug])
            ->call('completeCourseFromLesson', $lesson->id)
            ->assertSet('completionSaved', true)
            ->assertSee('Course completion saved')
            ->assertSee('Open my certificates');

        $this->assertDatabaseHas('certificates', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_lesson_and_course_documents_open_in_the_course_page_overlay(): void
    {
        [$student, $course, $lesson] = $this->createEnrolledCourse();
        $lesson->update(['documents' => [[
            'path' => 'lessons/documents/practical-guide.pdf',
            'name' => 'Practical guide.pdf',
            'size' => 1024,
            'type' => 'pdf',
        ]]]);
        $course->update(['documents' => [[
            'path' => 'courses/documents/course-workbook.pdf',
            'name' => 'Course workbook.pdf',
            'size' => 2048,
            'type' => 'pdf',
        ]]]);

        $response = $this->actingAs($student)
            ->get(route('course.view', ['course' => $course->slug]))
            ->assertOk()
            ->assertSee('Practical guide.pdf')
            ->assertSee('Course workbook.pdf')
            ->assertSee('data-file-preview-overlay', escape: false)
            ->assertSee('embed=1', escape: false);

        $this->assertSame(2, substr_count($response->getContent(), 'data-file-preview-overlay'));
    }

    public function test_private_notes_and_bookmarks_are_scoped_to_the_authenticated_student(): void
    {
        [$student, , $lesson] = $this->createEnrolledCourse();

        Livewire::actingAs($student)
            ->test(LessonToolsPanel::class, ['lesson' => $lesson])
            ->set('lessonNotes', 'Review dependency injection before the assessment.')
            ->call('saveNotes')
            ->assertSet('statusMessage', 'Private note saved.')
            ->call('toggleBookmark')
            ->assertSet('isBookmarked', true);

        $this->assertDatabaseHas('saved_resources', [
            'user_id' => $student->id,
            'resourceable_type' => Lesson::class,
            'resourceable_id' => $lesson->id,
            'type' => 'note',
            'notes' => 'Review dependency injection before the assessment.',
        ]);
        $this->assertDatabaseHas('saved_resources', [
            'user_id' => $student->id,
            'resourceable_type' => Lesson::class,
            'resourceable_id' => $lesson->id,
            'type' => 'lesson',
        ]);

        $otherStudent = User::factory()->create();
        CourseEnrollment::create([
            'course_id' => $lesson->section->course_id,
            'user_id' => $otherStudent->id,
            'enrolled_at' => now(),
        ]);

        Livewire::actingAs($otherStudent)
            ->test(LessonToolsPanel::class, ['lesson' => $lesson])
            ->assertSet('lessonNotes', '')
            ->assertSet('isBookmarked', false);

        $this->assertSame(2, SavedResource::where('user_id', $student->id)->count());
        $this->assertSame(0, SavedResource::where('user_id', $otherStudent->id)->count());
    }

    private function createEnrolledCourse(): array
    {
        $instructor = User::factory()->create();
        $student = User::factory()->create();
        $course = Course::create([
            'instructor_id' => $instructor->id,
            'title' => 'Practical Laravel Foundations',
            'subtitle' => 'Build a reliable application one lesson at a time.',
            'slug' => 'practical-laravel-foundations',
            'description' => 'A structured technical course.',
            'difficulty_level' => 'beginner',
            'is_published' => true,
            'is_approved' => true,
            'is_free' => true,
            'published_at' => now(),
        ]);
        $section = Section::create([
            'course_id' => $course->id,
            'title' => 'Application foundations',
            'order' => 1,
            'is_locked' => false,
        ]);
        $lesson = Lesson::create([
            'section_id' => $section->id,
            'title' => 'Understand the service container',
            'slug' => 'practical-laravel-foundations-understand-the-service-container',
            'description' => 'Learn how Laravel resolves application dependencies.',
            'content' => '<h2>Resolve dependencies</h2><p>Use the container deliberately.</p><pre><code class="language-php">app(Service::class);</code></pre>',
            'duration_minutes' => 12,
            'order' => 1,
            'published_at' => now(),
        ]);
        CourseEnrollment::create([
            'course_id' => $course->id,
            'user_id' => $student->id,
            'enrolled_at' => now(),
        ]);

        return [$student, $course, $lesson];
    }
}
