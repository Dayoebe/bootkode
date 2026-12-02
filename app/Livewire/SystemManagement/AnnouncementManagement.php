<?php

namespace App\Livewire\SystemManagement;

use App\Livewire\Concerns\AuthorizesPlatformAdministration;
use App\Models\Admin\Announcement;
use App\Models\Core\User;
use App\Models\Learning\Course;
use App\Notifications\NewAnnouncementNotification;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard', ['title' => 'Announcement Management', 'description' => 'Manage platform announcements', 'icon' => 'fas fa-bullhorn', 'active' => 'announcement.management'])]
class AnnouncementManagement extends Component
{
    use \App\Livewire\Concerns\InteractsWithAiContentAssistant;
    use AuthorizesPlatformAdministration;
    use WithPagination;

    public $title = '';

    public $content = '';

    public $course_id = null;

    public $status = 'draft';

    public $editId = null;

    public $search = '';

    public $statusFilter = 'all';

    protected $rules = [
        'title' => ['required', 'string', 'max:255'],
        'content' => ['required', 'string', 'max:2000'],
        'course_id' => ['nullable', 'exists:courses,id'],
        'status' => ['required', 'in:draft,published'],
    ];

    protected function aiAssistFormName(): string
    {
        return 'announcement';
    }

    protected function aiAssistFields(): array
    {
        return [
            'title' => ['label' => 'Announcement title', 'purpose' => 'A clear concise announcement title', 'max' => 255, 'actions' => ['generate', 'suggest', 'improve', 'shorten']],
            'content' => ['label' => 'Announcement content', 'purpose' => 'A concise actionable announcement without invented details', 'max' => 2000, 'actions' => ['add', 'continue', 'generate', 'improve', 'rewrite', 'shorten', 'grammar', 'professional'], 'appendable' => true],
        ];
    }

    protected function aiAssistContext(): array
    {
        $course = $this->course_id ? Course::publiclyAvailable()->find($this->course_id) : null;

        return [
            'scope' => $course ? 'Learners in the selected course' : 'Platform-wide audience',
            'selected course title' => $course?->title,
            'title' => $this->title,
            'content' => $this->content,
        ];
    }

    protected function authorizeAiAssistRequest(): void
    {
        abort_unless(Auth::user()?->hasAnyRole(['super_admin', 'academy_admin']), 403);
    }

    public function saveAnnouncement()
    {
        if (! Auth::user()->hasAnyRole(['super_admin', 'academy_admin'])) {
            $this->dispatch('notify', 'Unauthorized!', 'error');

            return;
        }

        $this->validate();

        $data = [
            'user_id' => Auth::id(),
            'course_id' => $this->course_id,
            'title' => $this->title,
            'content' => $this->content,
            'status' => $this->status,
            'published_at' => $this->status === 'published' ? now() : null,
        ];

        if ($this->editId) {
            $announcement = Announcement::findOrFail($this->editId);
            $announcement->update($data);
            $message = 'Announcement updated successfully!';
        } else {
            $announcement = Announcement::create($data);
            $message = 'Announcement created successfully!';
        }

        if ($this->status === 'published') {
            $users = $this->course_id
                ? Course::find($this->course_id)->enrolledUsers
                : User::all();
            foreach ($users as $user) {
                $user->notify(new NewAnnouncementNotification($announcement));
            }
            $this->dispatchTo('notifications', 'notify', [
                'message' => 'New announcement: '.$announcement->title,
                'type' => 'success',
            ]);
        }

        Auth::user()->logCustomActivity($this->editId ? 'Updated announcement' : 'Created announcement', ['announcement_id' => $announcement->id]);
        $this->dispatch('notify', $message, 'success');
        $this->reset(['title', 'content', 'course_id', 'status', 'editId']);
    }

    public function editAnnouncement($announcementId)
    {
        if (! Auth::user()->hasAnyRole(['super_admin', 'academy_admin'])) {
            $this->dispatch('notify', 'Unauthorized!', 'error');

            return;
        }

        $announcement = Announcement::findOrFail($announcementId);
        $this->title = $announcement->title;
        $this->content = $announcement->content;
        $this->course_id = $announcement->course_id;
        $this->status = $announcement->status;
        $this->editId = $announcement->id;
    }

    public function deleteAnnouncement($announcementId)
    {
        if (! Auth::user()->hasAnyRole(['super_admin', 'academy_admin'])) {
            $this->dispatch('notify', 'Unauthorized!', 'error');

            return;
        }

        $announcement = Announcement::findOrFail($announcementId);
        $announcement->delete();
        Auth::user()->logCustomActivity('Deleted announcement', ['announcement_id' => $announcementId]);
        $this->dispatch('notify', 'Announcement deleted successfully!', 'success');
    }

    public function render()
    {
        $announcements = Announcement::when($this->search, function ($query) {
            $query->where('title', 'like', '%'.$this->search.'%')
                ->orWhere('content', 'like', '%'.$this->search.'%');
        })
            ->when($this->statusFilter !== 'all', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->with(['user', 'course'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.system-management.announcement-management', [
            'announcements' => $announcements,
            'courses' => Course::publiclyAvailable()->get(),
        ]);
    }
}
