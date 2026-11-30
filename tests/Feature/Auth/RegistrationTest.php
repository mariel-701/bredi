<?php

test('registration screen can be rendered for account request', function () {
    $response = $this->get('/register');

    $response->assertOk();
    $response->assertSee('Request a B-READY Account');
});

test('new user registration creates pending account request', function () {
    $response = $this->post('/register', [
        'name' => 'Self Registering User',
        'email' => 'selfreg@gmail.com',
        'role' => 'teacher',
        'id_number' => 'DEPED-TEST-999',
    ]);

    $response->assertSessionHas('request_submitted');
    $this->assertGuest();
});
