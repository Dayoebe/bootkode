<?php

namespace App\Services\Learning;

use App\Models\Core\User;
use App\Models\Learning\Course;
use App\Models\Learning\CourseEnrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateCourseProgress
{
    public function handle(User $user, Course $course, int $percentage): void
    {
        if ($percentage < 0 || $percentage > 100) {
            throw new \InvalidArgumentException('Course progress must be between 0 and 100.');
        }

        DB::transaction(function () use ($user, $course, $percentage): void {
            $enrollment = CourseEnrollment::where('course_id', $course->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $enrollment->update(['progress_percentage' => $percentage]);

            if (Schema::hasTable('course_user')) {
                DB::table('course_user')
                    ->where('course_id', $course->id)
                    ->where('user_id', $user->id)
                    ->update([
                        'progress' => $percentage,
                        'last_accessed_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        });
    }
}
