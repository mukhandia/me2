<?php

test('comic home includes required CoMiC sections and primary actions', function () {
    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee('CoMiC', false)
        ->assertSee('Church Communication Maturity &amp; Impact Catalyst', false)
        ->assertSee('Vision', false)
        ->assertSee('Mission', false)
        ->assertSee('Core problem', false)
        ->assertSee('CoMiC framework', false)
        ->assertSee('Development levels', false)
        ->assertSee('Implementation journey', false)
        ->assertSee('Key intervention areas', false)
        ->assertSee('Expected outcomes', false)
        ->assertSee('Call to action', false)
        ->assertSee('Assess Your Church', false)
        ->assertSee('Register Your Church', false)
        ->assertSee('Join a Training', false)
        ->assertSee('Access Resources', false)
        ->assertSee('Partner with CoMiC', false);
});
