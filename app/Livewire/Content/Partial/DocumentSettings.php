<?php

namespace App\Livewire\Content\Partial;

use App\Livewire\Concerns\AuthorizesPublishingAdministration;
use App\Models\Learning\Document;
use App\Services\Authorization\PublishingAccess;
use Illuminate\Support\Carbon;
use Livewire\Component;

class DocumentSettings extends Component
{
    use AuthorizesPublishingAdministration;

    protected function publishingAbility(): string
    {
        return PublishingAccess::CONTENT_ADMINISTRATION;
    }

    public function render()
    {
        $documentCount = Document::query()->count();
        $latestChange = Document::query()->max('updated_at');

        return view('livewire.content.partial.document-settings', [
            'documentCount' => $documentCount,
            'latestChangeAt' => $latestChange ? Carbon::parse($latestChange) : null,
        ]);
    }
}
