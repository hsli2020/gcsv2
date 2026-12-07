<?php

use App\Models\User;

it('renders the solar landing page with login links for guests', function (): void {
    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertSee('Harness every ray with precision solar operations.')
        ->assertSee('favicon.svg')
        ->assertSee(route('login'))
        ->assertDontSee(route('logout'));
});

it('renders dashboard and logout controls on the solar landing page for authenticated users', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('home'));

    $response
        ->assertOk()
        ->assertSee('Harness every ray with precision solar operations.')
        ->assertSee(route('dashboard'))
        ->assertSee(route('logout'))
        ->assertDontSee(route('login'));
});
