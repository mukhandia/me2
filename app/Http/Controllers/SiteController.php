<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Learning\Course;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $featuredChildren = Child::query()
            ->featuredOpportunities()
            ->limit(3)
            ->get();

        if ($featuredChildren->isEmpty()) {
            $featuredChildren = Child::query()
                ->matchable()
                ->whereNotNull('public_slug')
                ->orderByDesc('approved_at')
                ->limit(3)
                ->get();
        }

        return view('pages.home', [
            'featuredChildren' => $featuredChildren,
        ]);
    }

    public function whoWeAre(): View
    {
        return view('pages.who-we-are');
    }

    public function pillarsIndex(): View
    {
        return view('pages.pillars.index');
    }

    public function pillarsEducation(): View
    {
        return view('pages.pillars.education');
    }

    public function pillarsEntrepreneurship(): View
    {
        return view('pages.pillars.entrepreneurship');
    }

    public function pillarsChurchCommunication(): View
    {
        return view('pages.pillars.church-communication');
    }

    public function comicHome(): View
    {
        $foundationCourses = Schema::hasTable('learning_courses')
            ? Course::query()->published()->forFrameworkLevel('foundation')->orderBy('title')->get()
            : collect();

        return view('pages.comic.home', [
            'foundationCourses' => $foundationCourses,
        ]);
    }

    public function sponsorship(): View
    {
        $opportunities = Child::query()
            ->matchable()
            ->whereNotNull('public_slug')
            ->orderByDesc('is_featured')
            ->orderByDesc('approved_at')
            ->limit(6)
            ->get();

        return view('pages.sponsorship', [
            'opportunities' => $opportunities,
        ]);
    }

    public function volunteer(): View
    {
        return view('pages.volunteer');
    }

    public function partner(): View
    {
        return view('pages.partner');
    }

    public function give(): View
    {
        return view('pages.give', [
            'paymentDriver' => config('payments.driver'),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function news(): View
    {
        return view('pages.news');
    }
}
