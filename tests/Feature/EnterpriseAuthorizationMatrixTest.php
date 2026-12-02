<?php

namespace Tests\Feature;

use App\Http\Middleware\RequireEnterpriseAbility;
use App\Livewire\SystemManagement\AnnouncementManagement;
use App\Livewire\UserManagement\PendingVerifications;
use App\Livewire\UserManagement\RolesPermissions;
use App\Livewire\UserManagement\UserManagement;
use App\Models\Core\User;
use App\Services\Authorization\EnterpriseAccessMatrix;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class EnterpriseAuthorizationMatrixTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{0: string, 1: list<string>}> */
    public static function abilityProvider(): array
    {
        return [
            'platform administration' => [EnterpriseAccessMatrix::PLATFORM_ADMINISTRATION, [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN]],
            'user administration' => [EnterpriseAccessMatrix::USER_ADMINISTRATION, [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN]],
            'role administration' => [EnterpriseAccessMatrix::ROLE_ADMINISTRATION, [User::ROLE_SUPER_ADMIN]],
            'course authoring' => [EnterpriseAccessMatrix::COURSE_AUTHORING, [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN, User::ROLE_INSTRUCTOR]],
            'course quality' => [EnterpriseAccessMatrix::COURSE_QUALITY, [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN, User::ROLE_CONTENT_EDITOR]],
            'course approval' => [EnterpriseAccessMatrix::COURSE_APPROVAL, [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN]],
            'interview administration' => [EnterpriseAccessMatrix::INTERVIEW_ADMINISTRATION, [User::ROLE_SUPER_ADMIN, User::ROLE_ACADEMY_ADMIN, User::ROLE_INSTRUCTOR, User::ROLE_CONTENT_EDITOR]],
        ];
    }

    #[DataProvider('abilityProvider')]
    public function test_every_enterprise_ability_has_an_explicit_role_matrix(string $ability, array $allowedRoles): void
    {
        $access = app(EnterpriseAccessMatrix::class);

        $this->assertSame($allowedRoles, $access->rolesFor($ability));

        foreach (User::getRoles() as $role) {
            Role::findOrCreate($role, 'web');
            $user = User::factory()->create(['role' => $role, 'is_active' => true]);
            $user->assignRole($role);

            $this->assertSame(in_array($role, $allowedRoles, true), $access->allows($user, $ability), "Unexpected {$role} access for {$ability}.");
        }

        $inactive = User::factory()->create(['role' => $allowedRoles[0], 'is_active' => false]);
        $inactive->assignRole($allowedRoles[0]);
        $this->assertFalse($access->allows($inactive, $ability));
    }

    public function test_every_sensitive_route_uses_the_declared_enterprise_ability(): void
    {
        $routes = [
            'all-users' => EnterpriseAccessMatrix::USER_ADMINISTRATION,
            'pending-verifications' => EnterpriseAccessMatrix::USER_ADMINISTRATION,
            'user-management' => EnterpriseAccessMatrix::USER_ADMINISTRATION,
            'roles-permissions' => EnterpriseAccessMatrix::ROLE_ADMINISTRATION,
            'user.activity' => EnterpriseAccessMatrix::ROLE_ADMINISTRATION,
            'all-course' => EnterpriseAccessMatrix::COURSE_AUTHORING,
            'my-course' => EnterpriseAccessMatrix::COURSE_AUTHORING,
            'course-content.studio' => EnterpriseAccessMatrix::COURSE_AUTHORING,
            'create.course' => EnterpriseAccessMatrix::COURSE_AUTHORING,
            'edit_course' => EnterpriseAccessMatrix::COURSE_AUTHORING,
            'course-builder' => EnterpriseAccessMatrix::COURSE_AUTHORING,
            'course-reviews' => EnterpriseAccessMatrix::COURSE_AUTHORING,
            'courses.preview' => EnterpriseAccessMatrix::COURSE_AUTHORING,
            'course-categories' => EnterpriseAccessMatrix::COURSE_QUALITY,
            'course-quality.control' => EnterpriseAccessMatrix::COURSE_QUALITY,
            'course-approvals' => EnterpriseAccessMatrix::COURSE_APPROVAL,
            'announcement.management' => EnterpriseAccessMatrix::PLATFORM_ADMINISTRATION,
            'admin.interview' => EnterpriseAccessMatrix::INTERVIEW_ADMINISTRATION,
        ];

        foreach ($routes as $name => $ability) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, "Missing sensitive route {$name}.");
            $this->assertContains('auth', $route->gatherMiddleware(), "{$name} must require authentication.");
            $this->assertContains('verified', $route->gatherMiddleware(), "{$name} must require verification.");
            $this->assertContains(RequireEnterpriseAbility::class.':'.$ability, $route->gatherMiddleware(), "{$name} has no declared enterprise ability.");
        }
    }

    public function test_enterprise_middleware_enforces_the_current_active_role(): void
    {
        Role::findOrCreate(User::ROLE_ACADEMY_ADMIN, 'web');
        Role::findOrCreate(User::ROLE_STUDENT, 'web');

        $administrator = User::factory()->create(['role' => User::ROLE_ACADEMY_ADMIN, 'is_active' => true]);
        $administrator->assignRole(User::ROLE_ACADEMY_ADMIN);
        $request = Request::create('/_enterprise-access-check');
        $request->setUserResolver(fn () => $administrator->fresh());

        $response = app(RequireEnterpriseAbility::class)->handle(
            $request,
            fn () => response('allowed'),
            EnterpriseAccessMatrix::USER_ADMINISTRATION,
        );
        $this->assertSame(200, $response->getStatusCode());

        $administrator->forceFill(['role' => User::ROLE_STUDENT])->save();
        $administrator->syncRoles([User::ROLE_STUDENT]);

        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(RequireEnterpriseAbility::class)->handle(
            $request,
            fn () => response('must not run'),
            EnterpriseAccessMatrix::USER_ADMINISTRATION,
        );
    }

    public function test_user_and_platform_components_recheck_abilities_after_role_revocation(): void
    {
        Role::findOrCreate(User::ROLE_SUPER_ADMIN, 'web');
        Role::findOrCreate(User::ROLE_ACADEMY_ADMIN, 'web');
        Role::findOrCreate(User::ROLE_STUDENT, 'web');

        $cases = [
            [RolesPermissions::class, User::ROLE_SUPER_ADMIN, 'sortBy', ['email']],
            [PendingVerifications::class, User::ROLE_ACADEMY_ADMIN, 'sortBy', ['email']],
            [UserManagement::class, User::ROLE_ACADEMY_ADMIN, 'generateRandomPassword', []],
            [AnnouncementManagement::class, User::ROLE_ACADEMY_ADMIN, 'saveAnnouncement', []],
        ];

        foreach ($cases as [$componentClass, $authorizedRole, $action, $parameters]) {
            $user = User::factory()->create(['role' => $authorizedRole]);
            $user->assignRole($authorizedRole);
            $component = Livewire::actingAs($user)->test($componentClass)->assertOk();

            $user->forceFill(['role' => User::ROLE_STUDENT])->save();
            $user->syncRoles([User::ROLE_STUDENT]);

            $component->call($action, ...$parameters)->assertForbidden();
        }
    }
}
