<?php

namespace App\Livewire\Concerns;

use App\Services\Authorization\EnterpriseAccessMatrix;

trait AuthorizesPlatformAdministration
{
    public function bootAuthorizesPlatformAdministration(): void
    {
        $this->authorizePlatformAdministration();
    }

    protected function authorizePlatformAdministration(): void
    {
        app(EnterpriseAccessMatrix::class)->authorize(
            auth()->user(),
            EnterpriseAccessMatrix::PLATFORM_ADMINISTRATION,
        );
    }
}
