<?php

namespace App\Partnerships;

use App\Models\User;
use Database\Factories\Partnerships\PartnershipApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'organization_name',
    'contact_name',
    'email',
    'phone',
    'partner_type',
    'website',
    'country',
    'region',
    'proposal',
    'status',
    'reviewed_by',
    'reviewed_at',
])]
class PartnershipApplication extends Model
{
    /** @use HasFactory<PartnershipApplicationFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'partner_type' => PartnerType::class,
            'status' => PartnershipStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function newFactory(): PartnershipApplicationFactory
    {
        return PartnershipApplicationFactory::new();
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
