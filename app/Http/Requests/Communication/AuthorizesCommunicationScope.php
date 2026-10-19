<?php

namespace App\Http\Requests\Communication;

use App\Communication\Access;
use App\Models\User;

trait AuthorizesCommunicationScope
{
    abstract protected function permission(): string;

    protected function prepareCommunicationScope(): void
    {
        if ($this->input('church_id') === '' || $this->input('church_id') === 'platform') {
            $this->merge(['church_id' => null]);
        }

        if ($this->input('hub_id') === '') {
            $this->merge(['hub_id' => null]);
        }

        foreach (['timeline_start', 'timeline_end', 'scheduled_for', 'occurred_at', 'conducted_at'] as $field) {
            if ($this->input($field) === '') {
                $this->merge([$field => null]);
            }
        }

        $user = $this->user();

        if (! $user instanceof User || $this->filled('church_id')) {
            return;
        }

        if ($this->route('project') || $this->route('contentItem') || $this->route('plan') || $this->route('incident')) {
            return;
        }

        if (Access::coversAllScopes($user, $this->permission())) {
            return;
        }

        $churchIds = Access::churchIds($user, $this->permission());

        if (count($churchIds) === 1) {
            $this->merge(['church_id' => $churchIds[0]]);
        }
    }

    protected function churchId(): ?int
    {
        $value = $this->input('church_id');

        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    protected function hubId(): ?int
    {
        $value = $this->input('hub_id');

        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    /**
     * @return list<string>
     */
    protected function lines(string $key): array
    {
        $value = $this->input($key);

        if (! is_string($value)) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n|,/', $value))
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    protected function failedAuthorization(): void
    {
        $user = $this->user();

        if ($user instanceof User && ! Access::allows($user, $this->permission(), $this->churchId(), $this->hubId())) {
            Access::authorize($user, $this->permission(), $this->churchId(), $this->hubId());
        }

        abort(404);
    }
}
