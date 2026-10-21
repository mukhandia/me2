<?php

namespace App\Http\Controllers\Comic;

use App\Comic\ComicAccess;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssessmentIntroController extends Controller
{
    public function show(Request $request, ComicAccess $access): View|RedirectResponse
    {
        $user = $request->user();

        if ($user instanceof User && $access->takeAssessment($user)) {
            return redirect()->route('portal.church.assessments.index');
        }

        if ($user === null) {
            $request->session()->put('url.intended', route('comic.assess'));
        }

        return view('pages.comic.assess', [
            'guest' => $user === null,
        ]);
    }
}
