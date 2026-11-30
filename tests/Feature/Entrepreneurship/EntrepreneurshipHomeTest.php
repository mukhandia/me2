<?php

use App\Entrepreneurship\Content\EntrepreneurshipPage;

test('entrepreneurship home presents approved Discover Develop Deploy content', function () {
    $this->get(route('pillars.entrepreneurship'))
        ->assertOk()
        ->assertSee(EntrepreneurshipPage::headline(), false)
        ->assertSee(EntrepreneurshipPage::subCopy(), false)
        ->assertSee('DISCOVER', false)
        ->assertSee('DEVELOP', false)
        ->assertSee('DEPLOY', false)
        ->assertSee('Why Entrepreneurship?', false)
        ->assertSee('Who We Support', false)
        ->assertSee('Entrepreneurial interest and initiative', false)
        ->assertSee('does not automatically guarantee progression', false)
        ->assertSee('Entrepreneurship Ecosystem', false)
        ->assertSee('Young Entrepreneurs', false)
        ->assertSee('Skills Camps', false)
        ->assertSee('Enterprise Due Diligence', false)
        ->assertSee('Start-Up Support', false)
        ->assertSee('START-UP', false)
        ->assertSee('SURVIVAL', false)
        ->assertSee('STABILITY', false)
        ->assertSee('GROWTH', false)
        ->assertSee('not an automatic grant', false)
        ->assertSee('Are young people becoming more capable of creating and sustaining opportunities', false)
        ->assertSee('Reach &amp; Activity', false)
        ->assertSee('Enterprise Progress', false)
        ->assertSee('Economic &amp; Community Impact', false)
        ->assertSee('Join a Skills Camp', false)
        ->assertSee('Submit an Enterprise Idea', false)
        ->assertSee('Become a Mentor', false)
        ->assertSee(route('contact', ['interest' => 'Become a Mentor'], absolute: false), false)
        ->assertDontSee(route('mentorship.index', absolute: false), false)
        ->assertSee('Book a Session with a Mentor', false)
        ->assertSee('Partner With ME2', false)
        ->assertSee('Explore Our Impact', false)
        ->assertSee('submission does not guarantee funding', false)
        ->assertDontSee('Start Small Initiative', false)
        ->assertDontSee('Cultivating a Generation of Job Creators', false);
});

test('entrepreneurship impact indicators render without invented values', function () {
    $response = $this->get(route('pillars.entrepreneurship'))->assertOk();

    foreach (EntrepreneurshipPage::impactGroups()['groups'] as $group) {
        $response->assertSee($group['name']);
        foreach ($group['indicators'] as $indicator) {
            $response->assertSee($indicator['label']);
        }
    }

    expect($response->getContent())->toContain('—');
});
