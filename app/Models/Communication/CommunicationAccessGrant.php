<?php

namespace App\Models\Communication;

use App\Models\Church;
use App\Models\User;
use Database\Factories\Communication\CommunicationAccessGrantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'scope', 'church_id', 'hub_id', 'permissions'])]
class CommunicationAccessGrant extends Model
{
    /** @use HasFactory<CommunicationAccessGrantFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'permissions' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function covers(string $permission, ?int $churchId, ?int $hubId): bool
    {
        if (! in_array($permission, $this->permissions ?? [], true)) {
            return false;
        }

        return match ($this->scope) {
            'global' => true,
            'platform' => $churchId === null && $hubId === null,
            'church' => $churchId !== null && (int) $this->church_id === $churchId,
            'hub' => $hubId !== null && (int) $this->hub_id === $hubId,
            default => false,
        };
    }

    /**
     * @param  list<string>  $permissions
     */
    public static function storeFor(User $user, string $scope, ?int $churchId, ?int $hubId, array $permissions): self
    {
        $query = static::query()->where('user_id', $user->id)->where('scope', $scope);
        $query = $churchId === null ? $query->whereNull('church_id') : $query->where('church_id', $churchId);
        $query = $hubId === null ? $query->whereNull('hub_id') : $query->where('hub_id', $hubId);

        $grant = $query->first() ?? new self([
            'user_id' => $user->id,
            'scope' => $scope,
            'church_id' => $churchId,
            'hub_id' => $hubId,
        ]);

        $grant->permissions = array_values($permissions);
        $grant->save();

        return $grant;
    }
}
