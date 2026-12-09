<?php

it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('shows the landing page hero and footer', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Shop the latest.')
        ->assertSee('Shop Now')
        ->assertSee('All rights reserved');
});
