<?php

it('redirects root to login when guest', function () {
    $this->get('/')
        ->assertStatus(302)
        ->assertRedirect('/login');
});
