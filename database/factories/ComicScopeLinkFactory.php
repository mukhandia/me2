<?php

namespace Database\Factories;

use App\Comic\Access\ComicScopeLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComicScopeLink>
 */
class ComicScopeLinkFactory extends Factory
{
    protected $model = ComicScopeLink::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'church_id' => null,
            'region_id' => null,
            'hub_id' => null,
            'denomination_id' => null,
        ];
    }
}
