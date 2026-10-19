<?php

namespace App\Models\Learning;

use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Issued when an enrollment meets its course completion requirements.
 * Look up a public certificate with Certificate::findByCode().
 */
#[Fillable([
    'enrollment_id',
    'user_id',
    'course_id',
    'church_id',
    'certificate_number',
    'verification_code',
    'participant_name',
    'course_title',
    'programme_name',
    'issued_at',
    'pdf_path',
])]
class Certificate extends Model
{
    protected $table = 'certificates';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function scopeIssuedBetween(Builder $query, mixed $from, mixed $to): Builder
    {
        return $query->whereBetween('issued_at', [$from, $to]);
    }

    public function verificationUrl(): string
    {
        return route('learning.verify.show', ['code' => $this->verification_code]);
    }

    public static function findByCode(string $code): ?self
    {
        $normalized = strtoupper(trim($code));

        if ($normalized === '') {
            return null;
        }

        return static::query()
            ->where(function (Builder $query) use ($normalized) {
                $query->where('verification_code', $normalized)
                    ->orWhere('certificate_number', $normalized);
            })
            ->first();
    }
}
