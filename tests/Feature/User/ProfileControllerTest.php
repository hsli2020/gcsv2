<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

describe('edit', function (): void {
    it('redirects guests to login', function (): void {
        $response = $this->get(route('user.profile'));

        $response->assertRedirect(route('login'));
    });

    it('renders the profile page with escaped user details and both forms', function (): void {
        $user = User::factory()->create([
            'name' => "O'Reilly <script>alert('xss')</script>",
            'email' => 'operator@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('user.profile'));

        $response
            ->assertOk()
            ->assertSee('Profile Information')
            ->assertSee('Update Password')
            ->assertSee(route('user.profile.update'))
            ->assertSee(route('user.password.update'))
            ->assertSee('operator@example.com')
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee("<script>alert('xss')</script>", false);
    });
});

describe('update', function (): void {
    it('redirects guests to login', function (): void {
        $response = $this->patch(route('user.profile.update'), [
            'name' => 'new-username',
            'email' => 'new@example.com',
        ]);

        $response->assertRedirect(route('login'));
    });

    it('updates username and email and clears email verification when email changes', function (): void {
        $user = User::factory()->create([
            'name' => 'olduser',
            'email' => 'old@example.com',
        ]);

        $response = $this->actingAs($user)->patch(route('user.profile.update'), [
            'name' => 'newuser',
            'email' => 'new@example.com',
        ]);

        $response
            ->assertRedirect(route('user.profile'))
            ->assertSessionHas('status', 'profile-updated')
            ->assertSessionHasNoErrors();
        $user->refresh();
        expect($user->name)->toBe('newuser');
        expect($user->email)->toBe('new@example.com');
        expect($user->email_verified_at)->toBeNull();
    });

    it('keeps email verification timestamp when email is unchanged', function (): void {
        $user = User::factory()->create([
            'name' => 'olduser',
            'email' => 'same@example.com',
        ]);
        $verifiedAt = $user->email_verified_at;

        $response = $this->actingAs($user)->patch(route('user.profile.update'), [
            'name' => 'renameduser',
            'email' => 'same@example.com',
        ]);

        $response
            ->assertRedirect(route('user.profile'))
            ->assertSessionHas('status', 'profile-updated');
        $user->refresh();
        expect($user->name)->toBe('renameduser');
        expect($user->email_verified_at?->toDateTimeString())->toBe($verifiedAt?->toDateTimeString());
    });

    it('allows keeping the current username unchanged', function (): void {
        $user = User::factory()->create([
            'name' => 'sameuser',
            'email' => 'old@example.com',
        ]);

        $response = $this->actingAs($user)->patch(route('user.profile.update'), [
            'name' => 'sameuser',
            'email' => 'updated@example.com',
        ]);

        $response
            ->assertRedirect(route('user.profile'))
            ->assertSessionHas('status', 'profile-updated')
            ->assertSessionHasNoErrors();
        expect($user->fresh()->email)->toBe('updated@example.com');
    });

    it('rejects a username already taken by another user', function (): void {
        User::factory()->create(['name' => 'takenuser']);
        $user = User::factory()->create([
            'name' => 'originaluser',
            'email' => 'original@example.com',
        ]);

        $response = $this->actingAs($user)
            ->from(route('user.profile'))
            ->patch(route('user.profile.update'), [
                'name' => 'takenuser',
                'email' => 'original@example.com',
            ]);

        $response
            ->assertRedirect(route('user.profile'))
            ->assertSessionHasErrors([
                'name' => 'The username has already been taken.',
            ]);
        expect($user->fresh()->name)->toBe('originaluser');
    });

    it('requires username and email', function (): void {
        $user = User::factory()->create([
            'name' => 'originaluser',
            'email' => 'original@example.com',
        ]);

        $response = $this->actingAs($user)
            ->from(route('user.profile'))
            ->patch(route('user.profile.update'), []);

        $response
            ->assertRedirect(route('user.profile'))
            ->assertSessionHasErrors([
                'name' => 'The username field is required.',
                'email' => 'The email field is required.',
            ]);
        expect($user->fresh()->name)->toBe('originaluser');
        expect($user->fresh()->email)->toBe('original@example.com');
    });

    it('requires a valid email address', function (): void {
        $user = User::factory()->create([
            'name' => 'originaluser',
            'email' => 'original@example.com',
        ]);

        $response = $this->actingAs($user)
            ->from(route('user.profile'))
            ->patch(route('user.profile.update'), [
                'name' => 'originaluser',
                'email' => 'not-an-email',
            ]);

        $response
            ->assertRedirect(route('user.profile'))
            ->assertSessionHasErrors([
                'email' => 'The email field must be a valid email address.',
            ]);
        expect($user->fresh()->email)->toBe('original@example.com');
    });

    it('ignores unexpected fields such as password when updating profile', function (): void {
        $user = User::factory()->create([
            'name' => 'originaluser',
            'email' => 'original@example.com',
        ]);

        $response = $this->actingAs($user)->patch(route('user.profile.update'), [
            'name' => 'updateduser',
            'email' => 'original@example.com',
            'password' => 'hacked-password',
        ]);

        $response->assertRedirect(route('user.profile'));
        $user->refresh();
        expect($user->name)->toBe('updateduser');
        expect(Hash::check('password', $user->password))->toBeTrue();
        expect(Hash::check('hacked-password', $user->password))->toBeFalse();
    });
});
