<?php

namespace App\Http\Controllers\Portal;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Child;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\Programme;
use App\Models\User;
use App\Models\Volunteer;
use App\Support\Admin\AdminTables;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.portal.admin', [
            ...$this->metrics(),
            'givingTrend' => $this->givingTrend(),
            'programmes' => Programme::query()->orderBy('name')->get(),
            'matchingQueue' => $this->matchingQueue(),
            'unreadMessages' => ContactMessage::query()->unread()->count(),
            'activity' => AuditLog::query()->latest()->limit(6)->get(),
            'auditLogs' => AuditLog::query()->latest()->limit(8)->get(),
            'groups' => AdminTables::navGroups('dashboard'),
            'user' => $this->user(),
        ]);
    }

    /**
     * @return array{childrenCount: int, activeSponsors: int, donationsYtd: float, volunteersEngaged: int}
     */
    private function metrics(): array
    {
        return [
            'childrenCount' => Child::query()->count(),
            'activeSponsors' => User::query()
                ->where('role', UserRole::Sponsor)
                ->whereHas('sponsorships', fn ($q) => $q->where('status', 'active'))
                ->count(),
            'donationsYtd' => (float) Donation::query()
                ->whereYear('donated_at', Carbon::now()->year)
                ->sum('amount'),
            'volunteersEngaged' => Volunteer::query()->where('status', 'engaged')->count(),
        ];
    }

    /**
     * @return list<array{label: string, value: int}>
     */
    private function givingTrend(): array
    {
        return collect(range(1, 8))->map(function (int $month) {
            $label = Carbon::create(null, $month, 1)->format('M');
            $total = (float) Donation::query()
                ->whereYear('donated_at', Carbon::now()->year)
                ->whereMonth('donated_at', $month)
                ->sum('amount');

            return [
                'label' => $label,
                'value' => max(1, (int) round($total / 1000)),
            ];
        })->all();
    }

    /**
     * @return Collection<int, Child>
     */
    private function matchingQueue(): Collection
    {
        return Child::query()
            ->with(['sponsorship.sponsor'])
            ->orderByRaw("CASE status WHEN 'approved' THEN 1 WHEN 'awaiting_match' THEN 1 WHEN 'in_review' THEN 2 WHEN 'under_review' THEN 2 ELSE 3 END")
            ->orderBy('last_name')
            ->limit(8)
            ->get();
    }

    /**
     * @return list<array{label: string, items: list<array{label: string, icon: string, href: string, active?: bool}>}>
     */
    public static function navGroups(string $active): array
    {
        return AdminTables::navGroups($active);
    }
}
