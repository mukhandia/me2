<?php

namespace App\Reporting;

use App\Enums\UserRole;
use App\Models\MeIndicator;

class MeIndicatorsSnapshotReport extends AbstractReport
{
    public function key(): string
    {
        return 'me-indicators-snapshot';
    }

    public function name(): string
    {
        return 'M&E indicators snapshot';
    }

    public function description(): string
    {
        return 'Current values for active monitoring & evaluation indicators, with targets where set.';
    }

    public function allowedRoles(): array
    {
        return [UserRole::Admin->value, UserRole::PartnerOrganization->value];
    }

    public function generate(array $filters = []): array
    {
        $indicators = MeIndicator::query()
            ->when(
                isset($filters['pillar']),
                fn ($q) => $q->where('pillar', $filters['pillar']),
            )
            ->where('status', 'active')
            ->orderBy('pillar')
            ->orderBy('code')
            ->get([
                'code',
                'name',
                'pillar',
                'unit',
                'baseline_value',
                'target_value',
                'current_value',
                'updated_at',
            ])
            ->map(fn (MeIndicator $indicator) => [
                'code' => $indicator->code,
                'name' => $indicator->name,
                'pillar' => $indicator->pillar,
                'unit' => $indicator->unit,
                'baseline_value' => $indicator->baseline_value !== null ? (float) $indicator->baseline_value : null,
                'target_value' => $indicator->target_value !== null ? (float) $indicator->target_value : null,
                'current_value' => $indicator->current_value !== null ? (float) $indicator->current_value : null,
                'updated_at' => optional($indicator->updated_at)?->toIso8601String(),
            ]);

        return [
            'count' => $indicators->count(),
            'indicators' => $indicators->all(),
        ];
    }
}
