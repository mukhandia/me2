<?php

namespace App\Http\Requests\Communication;

use App\Communication\Access;
use App\Communication\HubLocator;
use App\Communication\Permissions;
use App\Communication\ProjectStatus;
use App\Models\Communication\CommunicationProject;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCommunicationProjectRequest extends FormRequest
{
    use AuthorizesCommunicationScope;

    protected function prepareForValidation(): void
    {
        $this->prepareCommunicationScope();

        if ($this->filled('performance_indicators_text') && ! is_array($this->input('performance_indicators'))) {
            $this->merge([
                'performance_indicators' => $this->lines('performance_indicators_text'),
            ]);
        }

        if (is_string($this->input('communication_channels'))) {
            $this->merge([
                'communication_channels' => $this->lines('communication_channels'),
            ]);
        }

        $additional = $this->lines('additional_channels');

        if ($additional !== []) {
            $channels = is_array($this->input('communication_channels')) ? $this->input('communication_channels') : [];
            $this->merge([
                'communication_channels' => array_values(array_unique([...$channels, ...$additional])),
            ]);
        }

        if (! $this->filled('budget_currency')) {
            $this->merge(['budget_currency' => 'KES']);
        } else {
            $this->merge(['budget_currency' => strtoupper((string) $this->input('budget_currency'))]);
        }
    }

    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user instanceof User) {
            return false;
        }

        $project = $this->route('project');

        if ($project instanceof CommunicationProject) {
            return Access::allows($user, Permissions::PROJECTS_UPDATE, $project->church_id, $project->hub_id)
                && Access::allows(
                    $user,
                    Permissions::PROJECTS_UPDATE,
                    $this->churchId() ?? $project->church_id,
                    $this->exists('hub_id') ? $this->hubId() : $project->hub_id,
                );
        }

        return Access::allows($user, Permissions::PROJECTS_CREATE, $this->churchId(), $this->hubId());
    }

    protected function permission(): string
    {
        return $this->route('project') instanceof CommunicationProject
            ? Permissions::PROJECTS_UPDATE
            : Permissions::PROJECTS_CREATE;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'campaign_objective' => ['required', 'string', 'max:5000'],
            'target_audience' => ['required', 'string', 'max:5000'],
            'key_message' => ['required', 'string', 'max:5000'],
            'communication_channels' => ['required', 'array', 'min:1'],
            'communication_channels.*' => ['required', 'string', 'max:80'],
            'content_plan' => ['required', 'string', 'max:10000'],
            'responsible_team' => ['required', 'string', 'max:1000'],
            'timeline_start' => ['nullable', 'date'],
            'timeline_end' => ['nullable', 'date', 'after_or_equal:timeline_start'],
            'timeline_notes' => ['nullable', 'string', 'max:5000'],
            'budget_amount' => ['nullable', 'numeric', 'min:0'],
            'budget_currency' => ['required', 'string', 'size:3'],
            'budget_notes' => ['nullable', 'string', 'max:5000'],
            'performance_indicators' => ['required', 'array', 'min:1'],
            'performance_indicators.*' => ['required', 'string', 'max:255'],
            'results' => ['nullable', 'string', 'max:10000'],
            'status' => ['required', Rule::enum(ProjectStatus::class)],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'hub_id' => HubLocator::idRules(),
            'template_id' => ['nullable', 'integer', 'exists:communication_project_templates,id'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function projectAttributes(): array
    {
        return $this->safe()->only([
            'name',
            'campaign_objective',
            'target_audience',
            'key_message',
            'communication_channels',
            'content_plan',
            'responsible_team',
            'timeline_start',
            'timeline_end',
            'timeline_notes',
            'budget_amount',
            'budget_currency',
            'budget_notes',
            'performance_indicators',
            'results',
            'status',
            'church_id',
            'hub_id',
            'template_id',
        ]);
    }
}
