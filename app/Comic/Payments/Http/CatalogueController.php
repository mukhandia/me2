<?php

namespace App\Comic\Payments\Http;

use App\Comic\Payments\Models\Offering;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class CatalogueController extends Controller
{
    public function index(): View
    {
        return view('comic.payments.catalogue', [
            'offerings' => Offering::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }
}
