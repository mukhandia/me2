<?php

namespace App\Http\Requests\Portal\Admin;

use App\Rules\EligibleProfileUser;
use App\Support\Admin\AdminTableDefinition;
use App\Support\Admin\AdminTables;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminAjaxResourceRequest extends FormRequest
{
    private ?AdminTableDefinition $table = null;

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function table(): AdminTableDefinition
    {
        return $this->table ??= AdminTables::get((string) $this->route('resource'));
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $table = $this->table();
        $isUpdate = in_array($this->method(), ['PUT', 'PATCH'], true);
        $rules = $isUpdate
            ? ($table->updateRules !== [] ? $table->updateRules : $table->storeRules)
            : $table->storeRules;

        if ($rules === []) {
            return [];
        }

        $id = $this->route('id');
        $ignoreId = $isUpdate && is_numeric($id) ? (int) $id : null;

        foreach ($rules as $field => $fieldRules) {
            $rules[$field] = collect($fieldRules)
                ->map(function ($rule) use ($field, $id, $isUpdate, $ignoreId) {
                    if ($rule instanceof EligibleProfileUser && $ignoreId !== null) {
                        return $rule->ignoreProfile($ignoreId);
                    }

                    if (! $isUpdate || ! is_string($rule) || ! str_starts_with($rule, 'unique:')) {
                        return $rule;
                    }

                    [$tableName, $column] = array_pad(explode(',', substr($rule, 7)), 2, $field);

                    return Rule::unique($tableName, $column ?: $field)->ignore($id);
                })
                ->all();
        }

        if ($isUpdate && $table->key === 'users') {
            $rules['email'] = [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id),
            ];
        }

        if ($isUpdate && $table->key === 'me-indicators') {
            $rules['code'] = [
                'required',
                'string',
                'max:40',
                Rule::unique('me_indicators', 'code')->ignore($id),
            ];
        }

        if ($isUpdate && $table->key === 'safeguarding') {
            $rules['reference_code'] = [
                'required',
                'string',
                'max:40',
                Rule::unique('safeguarding_records', 'reference_code')->ignore($id),
            ];
        }

        if ($isUpdate && $table->key === 'sponsorships') {
            $rules['child_id'] = [
                'required',
                'integer',
                'exists:children,id',
                Rule::unique('sponsorships', 'child_id')->ignore($id),
            ];
        }

        return $rules;
    }
}
