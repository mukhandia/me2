<?php

namespace App\Http\Controllers\Learning\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\SaveTrainerRequest;
use App\Models\Learning\Trainer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class TrainerController extends Controller
{
    public function index(): View
    {
        return view('learning.admin.trainers.index', [
            'trainers' => Trainer::query()->withCount('courses')->orderBy('name')->get(),
            'trainer' => new Trainer(['is_active' => true]),
        ]);
    }

    public function store(SaveTrainerRequest $request): RedirectResponse
    {
        Trainer::query()->create($this->attributes($request));

        return redirect()
            ->route('learning.admin.trainers.index')
            ->with('status', 'Trainer saved.');
    }

    public function update(SaveTrainerRequest $request, Trainer $trainer): RedirectResponse
    {
        $trainer->update($this->attributes($request));

        return redirect()
            ->route('learning.admin.trainers.index')
            ->with('status', 'Trainer updated.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(SaveTrainerRequest $request): array
    {
        return [
            'name' => $request->string('name')->toString(),
            'email' => $request->input('email'),
            'bio' => $request->input('bio'),
            'specialty' => $request->input('specialty'),
            'user_id' => $request->input('user_id') ?: null,
            'church_id' => $request->input('church_id') ?: null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
