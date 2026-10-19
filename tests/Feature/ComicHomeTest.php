<?php

test('comic home includes required CoMiC sections and primary actions', function () {
    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee('CoMiC', false)
        ->assertSee('Communications Mission for Churches', false)
        ->assertSee('CoMiC (Communications Mission for Churches) is a structured church-strengthening initiative', false)
        ->assertSee('Vision', false)
        ->assertSee('A Church in Kenya that communicates the Gospel and its ministry with clarity, credibility, and contemporary relevance across all platforms and generations.', false)
        ->assertSee('Mission', false)
        ->assertSee('Core Problem Statement', false)
        ->assertSee('CoMiC Framework: Pillars as Development Levels', false)
        ->assertSee('LEVEL 1: FOUNDATION – Theology &amp; Literacy', false)
        ->assertSee('LEVEL 2: SYSTEMS – Infrastructure &amp; Capacity', false)
        ->assertSee('LEVEL 3: ACCELERATION – Emerging Technologies', false)
        ->assertSee('Implementation Approach', false)
        ->assertSee('Phase 1: Communication Status Assessment', false)
        ->assertSee('Key Intervention Areas', false)
        ->assertSee('Expected Outcomes', false)
        ->assertSee('CoMiC equips churches to move from to a structured fragmented communication, clear, and credible Gospel witness.', false)
        ->assertSee('Assess Your Church', false)
        ->assertSee('Register Your Church', false)
        ->assertSee('Join a Training', false)
        ->assertSee('Access Resources', false)
        ->assertSee('Partner with CoMiC', false);
});

test('the comic home hero presents the three development pillars', function () {
    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee('Communications Mission for Churches', false)
        ->assertSee('Foundation', false)
        ->assertSee('Systems', false)
        ->assertSee('Acceleration', false)
        ->assertSee('theology and literacy', false)
        ->assertSee('infrastructure and capacity', false)
        ->assertSee('emerging technologies', false)
        ->assertSee('media and digital literacy', false)
        ->assertSee('crisis communication', false)
        ->assertSee('digital innovation', false)
        ->assertSee('Explore the framework', false)
        ->assertSee('Take the assessment', false)
        ->assertSee('Join CoMiC', false)
        ->assertSee(route('comic.home').'#framework', false)
        ->assertSee(route('comic.join'), false)
        ->assertSee(route('contact'), false);
});
