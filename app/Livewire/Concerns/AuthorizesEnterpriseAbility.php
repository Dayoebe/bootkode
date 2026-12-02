<?php

namespace App\Livewire\Concerns;

use App\Services\Authorization\EnterpriseAccessMatrix;

trait AuthorizesEnterpriseAbility
{
    public function bootAuthorizesEnterpriseAbility(): void
    {
        app(EnterpriseAccessMatrix::class)->authorize(auth()->user(), $this->enterpriseAbility());
    }

    abstract protected function enterpriseAbility(): string;
}
