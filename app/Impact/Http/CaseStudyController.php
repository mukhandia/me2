<?php

namespace App\Impact\Http;

use App\Http\Controllers\Controller;
use App\Impact\CaseStudy;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function index(): View
    {
        return view('impact.index', [
            'studies' => CaseStudy::query()->publiclyVisible()->latest('published_at')->get(),
        ]);
    }

    public function show(CaseStudy $caseStudy): View
    {
        if (! $caseStudy->isPublic()) {
            abort(404);
        }

        return view('impact.show', [
            'study' => $caseStudy,
        ]);
    }
}
