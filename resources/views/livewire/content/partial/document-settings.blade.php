<div class="space-y-6">
    <x-ui.panel title="Document operations readiness">
        <div class="max-w-3xl space-y-4">
            <p class="text-sm leading-6 text-content-muted">
                Document policy settings, revision history, activity notifications and automated backups are not configured.
                BootKode does not save these preferences or claim that a backup ran until durable storage, a queue worker,
                retention rules and a tested restore procedure exist.
            </p>

            <div class="rounded-lg border border-amber-300 bg-amber-50 p-4 text-amber-950 dark:border-amber-400/40 dark:bg-amber-400/10 dark:text-amber-100" role="status">
                <div class="flex items-start gap-3">
                    <i class="fas fa-triangle-exclamation mt-0.5" aria-hidden="true"></i>
                    <div>
                        <h3 class="font-semibold">Configuration unavailable</h3>
                        <p class="mt-1 text-sm leading-6">
                            No settings were changed and no manual or scheduled backup has been recorded from this screen.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </x-ui.panel>

    <x-ui.panel title="Current recorded state">
        <dl class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg border border-themed-primary bg-themed-secondary p-4">
                <dt class="text-sm font-medium text-themed-secondary">Document records</dt>
                <dd class="mt-2 text-2xl font-semibold tabular-nums text-themed-primary">{{ number_format($documentCount) }}</dd>
                <p class="mt-1 text-sm text-themed-secondary">Counted from the documents table.</p>
            </div>

            <div class="rounded-lg border border-themed-primary bg-themed-secondary p-4">
                <dt class="text-sm font-medium text-themed-secondary">Latest recorded document change</dt>
                <dd class="mt-2 text-base font-semibold text-themed-primary">
                    {{ $latestChangeAt?->timezone(config('app.timezone'))->format('j M Y, H:i T') ?? 'No document change recorded' }}
                </dd>
                <p class="mt-1 text-sm text-themed-secondary">Based on the latest saved document timestamp.</p>
            </div>
        </dl>
    </x-ui.panel>

    <x-ui.panel title="Required before these controls can be enabled">
        <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-6 text-content-muted">
            <li>Persisted, validated policy settings that are enforced by document creation and publication.</li>
            <li>Immutable document revisions with author, reviewer, change summary and rollback evidence.</li>
            <li>Private backup storage, queued execution, checksums, retention and an audited restore drill.</li>
            <li>Operational monitoring that records success and failure without exposing document contents or credentials.</li>
        </ul>
    </x-ui.panel>
</div>
