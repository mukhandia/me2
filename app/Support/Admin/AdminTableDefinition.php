<?php

namespace App\Support\Admin;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class AdminTableDefinition
{
    /**
     * @param  class-string<Model>  $model
     * @param  list<string>  $searchable
     * @param  list<string>  $sortable
     * @param  list<array{key: string, label: string, sortable?: bool}>  $columns
     * @param  list<array{name: string, label: string, type?: string, required?: bool, options?: list<array{value: string, label: string}>, placeholder?: string, createOnly?: bool, updateOnly?: bool, relation?: string, relationParams?: array<string, scalar|null>, selectedLabelKey?: string, optionsEndpoint?: string}>  $fields
     * @param  array<string, array<int, mixed>>  $storeRules
     * @param  array<string, array<int, mixed>>  $updateRules
     * @param  list<string>  $with
     * @param  list<string>  $hidden
     * @param  Closure(Builder): void|null  $query
     * @param  Closure(Model): array<string, mixed>|null  $map
     * @param  Closure(array<string, mixed>, string): array<string, mixed>|null  $prepare
     */
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly string $model,
        public readonly string $navGroup,
        public readonly string $icon,
        public readonly array $searchable,
        public readonly array $sortable,
        public readonly string $defaultSort,
        public readonly string $defaultDirection,
        public readonly array $columns,
        public readonly array $fields,
        public readonly array $storeRules,
        public readonly array $updateRules,
        public readonly array $with = [],
        public readonly array $hidden = [],
        public readonly bool $readOnly = false,
        public readonly bool $canCreate = true,
        public readonly bool $canUpdate = true,
        public readonly bool $canDelete = true,
        public readonly ?Closure $query = null,
        public readonly ?Closure $map = null,
        public readonly ?Closure $prepare = null,
        public readonly string $singular = '',
        public readonly int $perPage = 15,
    ) {}

    public function singularLabel(): string
    {
        return $this->singular !== '' ? $this->singular : rtrim($this->label, 's');
    }

    /**
     * @return array<string, mixed>
     */
    public function toClientConfig(): array
    {
        return [
            'key' => $this->key,
            'label' => $this->label,
            'singular' => $this->singularLabel(),
            'columns' => $this->columns,
            'fields' => array_map(fn (array $field): array => $this->enrichField($field), $this->fields),
            'readOnly' => $this->readOnly,
            'canCreate' => $this->canCreate && ! $this->readOnly,
            'canUpdate' => $this->canUpdate && ! $this->readOnly,
            'canDelete' => $this->canDelete && ! $this->readOnly,
            'defaultSort' => $this->defaultSort,
            'defaultDirection' => $this->defaultDirection,
            'perPage' => $this->perPage,
            'endpoint' => route('portal.admin.api.resources.index', $this->key),
        ];
    }

    /**
     * @param  array<string, mixed>  $field
     * @return array<string, mixed>
     */
    private function enrichField(array $field): array
    {
        if (($field['type'] ?? null) !== 'relation') {
            return $field;
        }

        $relation = $field['relation'] ?? 'users';
        $route = match ($relation) {
            'users' => 'portal.admin.api.options.users',
            'children' => 'portal.admin.api.options.children',
            default => throw new \InvalidArgumentException("Unknown relation options [{$relation}]."),
        };

        $field['optionsEndpoint'] = route($route);
        $field['relationParams'] = $field['relationParams'] ?? [];
        $field['selectedLabelKey'] = $field['selectedLabelKey'] ?? ($field['name'].'_label');

        return $field;
    }
}
