<?php

namespace App\Livewire\UserManagement;

use App\Livewire\Concerns\AuthorizesEnterpriseAbility;
use App\Models\Core\User;
use App\Services\Authorization\EnterpriseAccessMatrix;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Response;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard', ['title' => 'All Users', 'description' => 'Manage all users in the system', 'icon' => 'fas fa-users', 'active' => 'all-users'])]
class AllUser extends Component
{
    use AuthorizesEnterpriseAbility;
    use WithPagination;

    protected function enterpriseAbility(): string
    {
        return EnterpriseAccessMatrix::USER_ADMINISTRATION;
    }

    public $search = '';

    public $sortField = 'name';

    public $sortDirection = 'asc';

    public $perPage = 20;

    public $roleFilter = '';

    public $lastLoginStart = '';

    public $lastLoginEnd = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'roleFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    protected function getUsersQuery()
    {
        return User::query()
            ->withCount('enrollments')
            ->withCount([
                'enrollments as completed_enrollments_count' => fn ($query) => $query->where('is_completed', true),
                'enrollments as in_progress_enrollments_count' => fn ($query) => $query->where('progress_percentage', '>', 0)->where('is_completed', false),
            ])
            ->when($this->search, fn ($query) => $query->where(
                fn ($q) => $q
                    ->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%')
            ))
            ->when($this->roleFilter, fn ($query) => $query->role($this->roleFilter))
            ->when($this->lastLoginStart, fn ($query) => $query->where('last_login_at', '>=', $this->lastLoginStart))
            ->when($this->lastLoginEnd, fn ($query) => $query->where('last_login_at', '<=', $this->lastLoginEnd.' 23:59:59'))
            ->orderBy($this->sortField, $this->sortDirection);
    }

    public function viewUser($userId)
    {
        if (Gate::allows('view-user-activity')) {
            $this->redirectRoute('user.activity', ['user' => $userId]);
        } else {
            session()->flash('error', 'Unauthorized to view user activity.');
        }
    }

    public function exportCsv()
    {
        $users = $this->getUsersQuery()->get();
        $filename = 'users_export_'.now()->format('Ymd_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        return Response::stream(function () use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Email', 'Role', 'Verified', 'Courses Registered', 'Completed Courses', 'In-Progress Courses', 'Last Login', 'Active']);
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->name,
                    $user->email,
                    $user->getRoleNames()->first() ?? 'N/A',
                    $user->email_verified_at ? 'Yes' : 'No',
                    $user->enrollments_count,
                    $user->completed_enrollments_count,
                    $user->in_progress_enrollments_count,
                    $user->last_login_at ? $user->last_login_at->toDateTimeString() : 'Never',
                    $user->is_active ? 'Yes' : 'No',
                ]);
            }
            fclose($file);
        }, 200, $headers);
    }

    public function getUserActivity($userId)
    {
        $user = User::findOrFail($userId);

        return [
            'enrollments' => $user->enrollments()->with('course')->get()->map(fn ($e) => [
                'course_title' => $e->course->title,
                'progress' => $e->progress_percentage,
                'completed' => $e->is_completed,
            ]),
            'certificates' => $user->certificates()->count(),
            'recent_activity' => activity()->causedBy($user)->take(5)->get()->pluck('description'),
        ];
    }

    public function getRoleStats()
    {
        $roles = User::getRoles();
        $stats = [];

        foreach ($roles as $role) {
            $stats[$role] = User::where('role', $role)->count();
        }

        return $stats;
    }

    public function render()
    {
        $roles = User::getRoles();
        $roleStats = $this->getRoleStats();

        return view('livewire.user-management.alluser', [
            'users' => $this->getUsersQuery()->paginate($this->perPage),
            'roles' => $roles,
            'roleStats' => $roleStats,
        ]);
    }
}
