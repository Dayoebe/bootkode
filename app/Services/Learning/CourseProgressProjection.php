<?php

namespace App\Services\Learning;

use App\Models\Learning\Course;
use App\Models\Learning\Section;

class CourseProgressProjection
{
    public function sectionPercentage(Section $section, array $completedLessonIds): int
    {
        $lessonIds = $section->lessons->pluck('id');

        if ($lessonIds->isEmpty()) {
            return 0;
        }

        $completed = $lessonIds->filter(fn ($id) => in_array($id, $completedLessonIds, true))->count();

        return (int) round(($completed / $lessonIds->count()) * 100);
    }

    public function coursePercentage(Course $course, array $completedLessonIds): int
    {
        $lessonIds = $course->sections->flatMap->lessons->pluck('id');

        if ($lessonIds->isEmpty()) {
            return 0;
        }

        $completed = $lessonIds->filter(fn ($id) => in_array($id, $completedLessonIds, true))->count();

        return (int) round(($completed / $lessonIds->count()) * 100);
    }

    /** @return list<int> */
    public function unlockedSectionIds(Course $course, array $completedLessonIds, int $threshold): array
    {
        $unlocked = [];

        foreach ($course->sections->values() as $index => $section) {
            if ($index === 0) {
                $unlocked[] = (int) $section->id;

                continue;
            }

            $previous = $course->sections->values()->get($index - 1);
            if ($previous->lessons->isEmpty() || $this->sectionPercentage($previous, $completedLessonIds) >= $threshold) {
                $unlocked[] = (int) $section->id;
            }
        }

        return $unlocked;
    }
}
