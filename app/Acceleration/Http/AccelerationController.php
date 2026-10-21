<?php

namespace App\Acceleration\Http;

use App\Acceleration\AccelerationCategory;
use App\Acceleration\AccelerationTechnology;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AccelerationController extends Controller
{
    public function index(): View
    {
        return view('acceleration.index', [
            'categories' => AccelerationCategory::query()
                ->active()
                ->with(['technologies' => fn ($query) => $query->published()])
                ->orderBy('position')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function show(AccelerationTechnology $technology): View
    {
        $technology->load('category');

        if (! $technology->is_published || ! $technology->category?->is_active) {
            abort(404);
        }

        return view('acceleration.show', [
            'technology' => $technology,
        ]);
    }
}
