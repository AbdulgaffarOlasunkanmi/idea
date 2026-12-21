<?php

use Illuminate\Support\Facades\Auth;

it('register a user', function () {
    visit('/register')
        ->fill('name', 'Lasun Leey')
        ->fill('email', 'lasunleey@gmail.com')
        ->fill('password', '12345678')
        ->click('Create Account')
        ->assertRoute('idea.index');

    $this->assertAuthenticated();

    expect(Auth::user())->toMatchArray([
        'name' => 'Lasun Leey',
        'email' => 'lasunleey@gmail.com',
    ]);

});

it('required a valid email', function () {
    visit('/register')
        ->fill('name', 'Lasun Leey')
        ->fill('email', 'lasunleey')
        ->fill('password', '12345678')
        ->click('Create Account')
        ->assertPathIs('/register');

});
