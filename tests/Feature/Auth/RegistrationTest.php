<?php

test('registration is disabled for public users', function () {
    $response = $this->get('/register');
    $response->assertNotFound();

    $postResponse = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);
    $postResponse->assertNotFound();
});
