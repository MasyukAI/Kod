<?php

it('has homepage page', function () {
    $response = $this->get('/sss');

    $response->assertStatus(200);

    $response->assertSee('enter kod');
});
