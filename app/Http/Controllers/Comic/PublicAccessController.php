<?php

namespace App\Http\Controllers\Comic;

use App\Comic\Access\ComicApplication;
use App\Http\Controllers\Controller;
use App\Http\Requests\Comic\StoreComicApplicationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicAccessController extends Controller
{
    public function show(): View
    {
        return view('comic.public');
    }

    public function create(): View
    {
        return view('comic.join');
    }

    public function store(StoreComicApplicationRequest $request): RedirectResponse
    {
        ComicApplication::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'church_name' => $request->string('church_name')->toString(),
            'message' => $request->filled('message') ? $request->string('message')->toString() : null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('comic.join')
            ->with('status', 'Application received. A CoMiC administrator will review it.');
    }
}
