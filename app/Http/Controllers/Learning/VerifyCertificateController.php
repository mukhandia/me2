<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Learning\Certificate;
use App\Support\Learning\LearningCentre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifyCertificateController extends Controller
{
    public function create(): View
    {
        return view('learning.verify', [
            'certificate' => null,
            'searched' => false,
            'code' => '',
            'brand' => LearningCentre::BRAND,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
        ]);

        return redirect()->route('learning.verify.show', [
            'code' => strtoupper(trim($data['code'])),
        ]);
    }

    public function show(string $code): View
    {
        return view('learning.verify', [
            'certificate' => Certificate::findByCode($code),
            'searched' => true,
            'code' => strtoupper(trim($code)),
            'brand' => LearningCentre::BRAND,
        ]);
    }
}
