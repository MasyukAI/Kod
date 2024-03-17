<?php

it('has homepage page', function () {
    $response = $this->get('/');

    $response->assertStatus(200);

    $response->assertSee('Enter your code');
});
