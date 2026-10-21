<?php

namespace App\Comic\Access;

use App\Geography\Models\Region;
use App\Mentorship\Models\ExpertProfile;
use App\Models\User;
use App\Network\NetworkProfession;
use Database\Factories\ComicApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'email',
    'church_name',
    'message',
    'status',
    'profession',
    'expertise',
    'experience',
    'country',
    'county',
    'region',
    'region_id',
    'availability',
    'support_areas',
    'user_id',
    'expert_profile_id',
    'reviewed_by',
    'reviewed_at',
])]
class ComicApplication extends Model
{
    /** @use HasFactory<ComicApplicationFactory> */
    use HasFactory;

    protected static function newFactory(): ComicApplicationFactory
    {
        return ComicApplicationFactory::new();
    }

    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'profession' => NetworkProfession::class,
            'support_areas' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function expertProfile(): BelongsTo
    {
        return $this->belongsTo(ExpertProfile::class);
    }

    public function geographyRegion(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
