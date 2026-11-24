<?php

declare(strict_types=1);

it('register a user', function () {
    visit('/register')
        ->fill('name', 'Lasun Leey')
        ->fill('email', 'lasunleey@gmail.com')
        ->fill('password', '12345678')
        ->click('Create Account')
        ->assertPathIs('/')
        ->debug();
});
