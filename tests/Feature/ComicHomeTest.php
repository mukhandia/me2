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
        ->assertSee(route('register.church', absolute: false), false)
        ->assertSee('Join a Training', false)
        ->assertSee('Access Resources', false)
        ->assertSee('Partner with CoMiC', false);
});
