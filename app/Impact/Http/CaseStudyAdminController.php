<?php

namespace App\Impact\Http;

use App\Comic\Access\ComicNavigation;
use App\Http\Controllers\Controller;
use App\Impact\CaseStudy;
use App\Models\Church;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CaseStudyAdminController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        return view('impact.manage', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'case-studies'),
            'studies' => CaseStudy::query()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new CaseStudy);
    }

    public function store(SaveCaseStudyRequest $request): RedirectResponse
    {
        $study = new CaseStudy;
        $this->fill($study, $request);
        $study->author_id = $request->user()?->id;
        $study->slug = CaseStudy::uniqueSlug($study->title);
        $study->save();

        return redirect()
            ->route('comic.case-studies.manage')
            ->with('status', __('Case study saved.'));
    }

    public function edit(CaseStudy $caseStudy): View
    {
        return $this->form($caseStudy);
    }

    public function update(SaveCaseStudyRequest $request, CaseStudy $caseStudy): RedirectResponse
    {
        $this->fill($caseStudy, $request);

        if ($caseStudy->isDirty('title')) {
            $caseStudy->slug = CaseStudy::uniqueSlug($caseStudy->title, $caseStudy->id);
        }

        $caseStudy->save();

        return redirect()
            ->route('comic.case-studies.manage')
            ->with('status', __('Case study updated.'));
    }

    public function destroy(CaseStudy $caseStudy): RedirectResponse
    {
        $caseStudy->delete();

        return redirect()
            ->route('comic.case-studies.manage')
            ->with('status', __('Case study removed.'));
    }

    private function form(CaseStudy $study): View
    {
        $user = $this->authenticatedUser();

        return view('impact.form', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'case-studies'),
            'study' => $study,
            'churches' => Church::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    private function fill(CaseStudy $study, SaveCaseStudyRequest $request): void
    {
        $consent = $request->boolean('consent_granted');

        $study->fill([
            'title' => $request->string('title')->toString(),
            'church_id' => $request->input('church_id'),
            'church_profile' => $request->string('church_profile')->toString(),
            'initial_challenge' => $request->string('initial_challenge')->toString(),
            'assessment' => $request->string('assessment')->toString(),
            'intervention' => $request->string('intervention')->toString(),
            'implementation' => $request->string('implementation')->toString(),
            'results' => $request->string('results')->toString(),
            'lessons_learned' => $request->string('lessons_learned')->toString(),
            'testimonial' => $request->input('testimonial'),
            'before_indicators' => $request->input('before_indicators'),
            'after_indicators' => $request->input('after_indicators'),
            'consent_granted' => $consent,
            'consent_holder' => $consent ? $request->input('consent_holder') : null,
            'consent_role' => $consent ? $request->input('consent_role') : null,
            'consent_notes' => $consent ? $request->input('consent_notes') : null,
            'consented_at' => $consent ? ($study->consented_at ?? now()) : null,
            'is_published' => $request->boolean('is_published'),
        ]);
    }
}
