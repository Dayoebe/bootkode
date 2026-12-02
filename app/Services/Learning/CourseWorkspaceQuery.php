<?php

namespace App\Services\Learning;

use App\Models\Learning\Course;
use App\Models\Learning\Lesson;
use App\Models\Learning\Section;
use Illuminate\Support\Collection;

class CourseWorkspaceQuery
{
    /** @return Collection<int, array{lesson: Lesson, section: Section}> */
    public function orderedLessons(Course $course): Collection
    {
        return $course->sections
            ->flatMap(fn ($section) => $section->lessons->map(fn ($lesson) => [
                'lesson' => $lesson,
                'section' => $section,
            ]))
            ->values();
    }

    /** @return list<int> */
    public function lessonIds(Course $course): array
    {
        return $this->orderedLessons($course)
            ->pluck('lesson.id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /** @return array{lesson: Lesson, section: Section}|null */
    public function lesson(Course $course, int $lessonId): ?array
    {
        return $this->orderedLessons($course)
            ->first(fn ($item) => (int) $item['lesson']->id === $lessonId);
    }

    /** @return array{lesson: Lesson, section: Section}|null */
    public function adjacent(Course $course, int $lessonId, string $direction = 'next'): ?array
    {
        $lessons = $this->orderedLessons($course);
        $currentIndex = $lessons->search(fn ($item) => (int) $item['lesson']->id === $lessonId);

        if ($currentIndex === false) {
            return null;
        }

        return $lessons->get($direction === 'previous' ? $currentIndex - 1 : $currentIndex + 1);
    }

    /** @return array{lesson: Lesson, section: Section}|null */
    public function firstAccessible(Course $course, array $unlockedSectionIds, array $completedLessonIds = []): ?array
    {
        return $this->orderedLessons($course)->first(function ($item) use ($unlockedSectionIds, $completedLessonIds): bool {
            return in_array($item['section']->id, $unlockedSectionIds, true)
                && ($completedLessonIds === [] || ! in_array($item['lesson']->id, $completedLessonIds, true));
        });
    }
}
