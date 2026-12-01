<?php

namespace Tests\Feature;

use App\Livewire\Content\Partial\DocumentSettings;
use App\Models\Core\User;
use App\Models\Learning\Document;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DocumentSettingsIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_sees_only_recorded_document_state_and_honest_unavailable_operations(): void
    {
        $administrator = $this->userWithRole(User::ROLE_ACADEMY_ADMIN);
        $document = Document::withoutEvents(fn () => Document::create([
            'title' => 'Recorded operations guide',
            'slug' => 'recorded-operations-guide',
            'content' => 'Persisted document content.',
            'type' => 'guide',
            'created_by' => $administrator->id,
            'status' => 'draft',
            'visibility' => 'internal',
        ]));

        $this->actingAs($administrator)
            ->get(route('content.settings'))
            ->assertOk()
            ->assertSee('Document operations readiness')
            ->assertSee('Configuration unavailable');

        Livewire::actingAs($administrator)
            ->test(DocumentSettings::class)
            ->assertOk()
            ->assertSee('Document operations readiness')
            ->assertSee('Configuration unavailable')
            ->assertSee('Counted from the documents table.')
            ->assertSee(number_format(Document::count()))
            ->assertSee($document->updated_at->timezone(config('app.timezone'))->format('j M Y, H:i T'))
            ->assertSee('No settings were changed and no manual or scheduled backup has been recorded')
            ->assertDontSee('Trigger Manual Backup')
            ->assertDontSee('Save General Settings')
            ->assertDontSee('2.3 GB')
            ->assertDontSee('v2.5.0')
            ->assertDontSee('2 hours ago')
            ->assertDontSee('wire:click', escape: false);
    }

    public function test_simulated_mutation_methods_are_not_exposed(): void
    {
        foreach ([
            'saveGeneralSettings',
            'saveSecuritySettings',
            'saveNotificationSettings',
            'saveBackupSettings',
            'triggerManualBackup',
            'resetToDefaults',
        ] as $method) {
            $this->assertFalse(method_exists(DocumentSettings::class, $method), $method);
        }
    }

    public function test_direct_and_subsequent_component_requests_recheck_administration_role(): void
    {
        $learner = $this->userWithRole(User::ROLE_STUDENT);
        Livewire::actingAs($learner)->test(DocumentSettings::class)->assertForbidden();

        $administrator = $this->userWithRole(User::ROLE_ACADEMY_ADMIN);
        $component = Livewire::actingAs($administrator)->test(DocumentSettings::class)->assertOk();
        $administrator->syncRoles(User::ROLE_STUDENT);

        $component->call('$refresh')->assertForbidden();
    }

    private function userWithRole(string $role): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create(['role' => $role]);
        $user->assignRole($role);

        return $user;
    }
}
