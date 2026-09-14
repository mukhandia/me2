<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\View\View;

class DonorDashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = $this->authenticatedUser();

        $donations = Donation::query()
            ->where('user_id', $user->id)
            ->orderByDesc('donated_at')
            ->paginate(20);

        $totalGiven = (float) Donation::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('amount');

        return view('pages.portal.donor', [
            'user' => $user,
            'donations' => $donations,
            'totalGiven' => $totalGiven,
            'groups' => [[
                'label' => 'Donor',
                'items' => [
                    ['label' => 'Home', 'href' => route('portal.donor'), 'icon' => 'layout-dashboard', 'active' => true],
                    ['label' => 'Give again', 'href' => route('give'), 'icon' => 'gift', 'active' => false],
                ],
            ]],
        ]);
    }
}
