<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

beforeEach(function (): void {
    Route::middleware(['web', 'admin'])->get('/_test/admin-middleware', fn (): string => 'admin-ok');
    Route::middleware(['web', 'auth', 'admin'])->get('/_test/auth-admin-middleware', fn (): string => 'auth-admin-ok');
});

it('allows an admin user to access routes protected by the admin middleware', function (): void {
    $admin = User::factory()->make()->forceFill(['role' => 1]);

    $response = $this->actingAs($admin)->get('/_test/auth-admin-middleware');

    $response
        ->assertOk()
        ->assertSee('auth-admin-ok');
});

it('forbids authenticated non-admin users from accessing admin routes', function (mixed $role): void {
    $user = User::factory()->make()->forceFill(['role' => $role]);

    $response = $this->actingAs($user)->get('/_test/auth-admin-middleware');

    $response->assertForbidden();
})->with([
    'zero role' => [0],
    'non-admin role' => [2],
    'null role' => [null],
]);

it('forbids guests when a route uses only the admin middleware', function (): void {
    $response = $this->get('/_test/admin-middleware');

    $response->assertForbidden();
});

it('redirects guests to login when combined with the auth middleware', function (): void {
    $response = $this->get('/_test/auth-admin-middleware');

    $response->assertRedirect(route('login'));
});
