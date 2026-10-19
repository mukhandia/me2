<?php

namespace App\Models\Crisis;

use App\Crisis\PlanStatus;
use App\Crisis\PreparednessChecklist;
use App\Models\Church;
use App\Models\Communication\Concerns\ScopesCommunication;
use App\Models\User;
use App\Policies\Crisis\CrisisPlanPolicy;
use Database\Factories\Crisis\CrisisPlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'church_id',
    'hub_id',
    'created_by',
    'title',
    'status',
    'purpose',
    'spokesperson',
    'holding_statement',
    'internal_alert_process',
    'audience_notes',
])]
#[UsePolicy(CrisisPlanPolicy::class)]
class CrisisPlan extends Model
{
    /** @use HasFactory<CrisisPlanFactory> */
    use HasFactory, ScopesCommunication;

    protected $attributes = [
        'status' => 'draft',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PlanStatus::class,
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function checklistItems(): HasMany
    {
        return $this->hasMany(CrisisChecklistItem::class)->orderBy('sort_order');
    }

    public function seedDefaultChecklist(): void
    {
        if ($this->checklistItems()->exists()) {
            return;
        }

        foreach (PreparednessChecklist::items() as $index => $item) {
            $this->checklistItems()->create([
                'label' => $item['label'],
                'details' => $item['details'],
                'sort_order' => $index + 1,
            ]);
        }
    }
}
