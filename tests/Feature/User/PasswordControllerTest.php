<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('redirects guests to login', function (): void {
    $response = $this->put(route('user.password.update'), [
        'current_password' => 'password',
        'password' => 'new-secret-password',
        'password_confirmation' => 'new-secret-password',
    ]);

    $response->assertRedirect(route('login'));
});

it('updates the authenticated user password when current password is valid', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('user.profile'))
        ->put(route('user.password.update'), [
            'current_password' => 'password',
            'password' => 'new-secret-password',
            'password_confirmation' => 'new-secret-password',
        ]);

    $response
        ->assertRedirect(route('user.profile'))
        ->assertSessionHas('status', 'password-updated')
        ->assertSessionHasNoErrors();
    expect(Hash::check('new-secret-password', $user->fresh()->password))->toBeTrue();
});

it('rejects password update when current password is incorrect', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('user.profile'))
        ->put(route('user.password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'new-secret-password',
            'password_confirmation' => 'new-secret-password',
        ]);

    $response
        ->assertRedirect(route('user.profile'))
        ->assertSessionHasErrors([
            'current_password' => 'The password is incorrect.',
        ], null, 'updatePassword');
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('requires current password and new password', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('user.profile'))
        ->put(route('user.password.update'), []);

    $response
        ->assertRedirect(route('user.profile'))
        ->assertSessionHasErrors([
            'current_password' => 'The current password field is required.',
            'password' => 'The password field is required.',
        ], null, 'updatePassword');
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('rejects password update when confirmation does not match', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('user.profile'))
        ->put(route('user.password.update'), [
            'current_password' => 'password',
            'password' => 'new-secret-password',
            'password_confirmation' => 'different-password',
        ]);

    $response
        ->assertRedirect(route('user.profile'))
        ->assertSessionHasErrors([
            'password' => 'The password field confirmation does not match.',
        ], null, 'updatePassword');
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('rejects a new password shorter than eight characters', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('user.profile'))
        ->put(route('user.password.update'), [
            'current_password' => 'password',
            'password' => 'short7',
            'password_confirmation' => 'short7',
        ]);

    $response
        ->assertRedirect(route('user.profile'))
        ->assertSessionHasErrors([
            'password' => 'The password field must be at least 8 characters.',
        ], null, 'updatePassword');
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});
