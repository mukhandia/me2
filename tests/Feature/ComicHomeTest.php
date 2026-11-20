<?php

test('comic home includes required CoMiC sections and supporting actions', function () {
    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee('data-header-theme="comic"', false)
        ->assertSee('comic-palette', false)
        ->assertSee('bg-secondary', false)
        ->assertSee('CoMiC', false)
        ->assertSee('Communications Mission for Churches', false)
        ->assertSee('CoMiC (Communications Mission for Churches) is a structured church-strengthening initiative', false)
        ->assertSee('Vision', false)
        ->assertSee('A Church in Kenya that communicates the Gospel and its ministry with clarity, credibility, and contemporary relevance across all platforms and generations.', false)
        ->assertSee('Mission', false)
        ->assertSee('Accreditation &amp; partners', false)
        ->assertSee('YouVersion', false)
        ->assertSee('Core Problem Statement', false)
        ->assertSee('CoMiC Framework: Pillars as Development Levels', false)
        ->assertSee('LEVEL 1: FOUNDATION – Theology &amp; Literacy', false)
        ->assertSee('LEVEL 2: SYSTEMS – Infrastructure &amp; Capacity', false)
        ->assertSee('LEVEL 3: ACCELERATION – Emerging Technologies', false)
        ->assertSee('Implementation Approach', false)
        ->assertSee('Accelerate with Technology', false)
        ->assertSee('Diagnose', false)
        ->assertSee('Key Intervention Areas', false)
        ->assertSee('Expected Outcomes', false)
        ->assertSee('CoMiC equips churches to move from fragmented communication to a structured, clear and credible Gospel witness.', false)
        ->assertSee('Assess Your Church', false)
        ->assertSee(route('comic.assess', absolute: false), false)
        ->assertDontSee('Register Your Church', false)
        ->assertDontSee('Join a Training', false)
        ->assertDontSee('Access Resources', false)
        ->assertDontSee('Partner with CoMiC', false)
        ->assertSee('Request Support', false)
        ->assertSee(route('mentorship.index', absolute: false), false)
        ->assertSee('Become a Mentor', false)
        ->assertSee('Join the CoMiC Network', false)
        ->assertSee(route('comic.join', absolute: false), false)
        ->assertSee('Internship Opportunities', false)
        ->assertSee('Apply for Internship', false)
        ->assertSee(route('comic.internships.create', absolute: false), false)
        ->assertSee('Signing in unlocks the full questionnaire, scoring, and downloadable report.', false);
});

test('comic theology and literacy explainer pages are linked from home and resolve', function () {
    $theologyUrl = route('comic.theology', absolute: false);
    $literacyUrl = route('comic.literacy', absolute: false);

    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee($theologyUrl, false)
        ->assertSee($literacyUrl, false);

    $this->get(route('comic.theology'))
        ->assertOk()
        ->assertSee('Theology', false);

    $this->get(route('comic.literacy'))
        ->assertOk()
        ->assertSee('Literacy', false);
});
