<?php

namespace App\Http\Controllers\Portal\Concerns;

use App\Enums\ComicInterventionStatus;
use App\Models\ComicIntervention;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

trait UpdatesComicIntervention
{
    /**
     * @return array<string, mixed>
     */
    protected function interventionData(Request $request): array
    {
        return $request->validate([
            'problem' => ['required', 'string'],
            'objective' => ['required', 'string'],
            'recommended_action' => ['required', 'string'],
            'responsible' => ['required', 'string', 'max:255'],
            'required_resources' => ['required', 'string'],
            'estimated_duration' => ['required', 'string', 'max:255'],
            'priority_level' => ['required', 'string', 'max:40'],
            'target_outcome' => ['required', 'string'],
            'status' => ['required', Rule::enum(ComicInterventionStatus::class)],
            'review_date' => ['nullable', 'date'],
        ]);
    }

    protected function saveIntervention(ComicIntervention $intervention, Request $request): void
    {
        $data = $this->interventionData($request);
        $data['name'] = $intervention->name;
        $intervention->update($data);
    }
}
