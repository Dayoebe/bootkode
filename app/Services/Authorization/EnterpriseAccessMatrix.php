<?php

namespace App\Services\Authorization;

use App\Models\Core\User;

class EnterpriseAccessMatrix
{
    public const PLATFORM_ADMINISTRATION = 'platform-administration';

    public const USER_ADMINISTRATION = 'user-administration';

    public const ROLE_ADMINISTRATION = 'role-administration';

    public const COURSE_AUTHORING = 'course-authoring';

    public const COURSE_QUALITY = 'course-quality';

    public const COURSE_APPROVAL = 'course-approval';

    public const INTERVIEW_ADMINISTRATION = 'interview-administration';

    /** @var array<string, list<string>> */
    private const ROLES = [
        self::PLATFORM_ADMINISTRATION => [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN],
        self::USER_ADMINISTRATION => [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN],
        self::ROLE_ADMINISTRATION => [User::ROLE_SUPER_ADMIN],
        self::COURSE_AUTHORING => [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN, User::ROLE_INSTRUCTOR],
        self::COURSE_QUALITY => [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN, User::ROLE_CONTENT_EDITOR],
        self::COURSE_APPROVAL => [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN],
        self::INTERVIEW_ADMINISTRATION => [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN, User::ROLE_INSTRUCTOR, User::ROLE_CONTENT_EDITOR],
    ];

    /** @return list<string> */
    public function rolesFor(string $ability): array
    {
        return self::ROLES[$ability] ?? throw new \InvalidArgumentException("Unknown enterprise ability [{$ability}].");
    }

    public function allows(?User $user, string $ability): bool
    {
        return $user?->is_active === true && $user->hasAnyRole($this->rolesFor($ability));
    }

    public function authorize(?User $user, string $ability): void
    {
        abort_unless($this->allows($user, $ability), 403);
    }
}
