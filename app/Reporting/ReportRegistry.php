<?php

namespace App\Reporting;

use App\Models\User;
use App\Reporting\Contracts\Report;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class ReportRegistry
{
    /** @var array<string, Report> */
    private array $reports = [];

    public function register(Report $report): void
    {
        $this->reports[$report->key()] = $report;
    }

    /**
     * @return Collection<int, Report>
     */
    public function all(): Collection
    {
        return collect($this->reports)->values();
    }

    public function get(string $key): Report
    {
        if (! isset($this->reports[$key])) {
            throw new InvalidArgumentException("Unknown report [{$key}].");
        }

        return $this->reports[$key];
    }

    /**
     * @return Collection<int, Report>
     */
    public function forUser(User $user): Collection
    {
        if ($user->isAdmin()) {
            return $this->all();
        }

        $role = $user->role?->value;

        return $this->all()->filter(
            fn (Report $report) => in_array($role, $report->allowedRoles(), true),
        )->values();
    }
}
