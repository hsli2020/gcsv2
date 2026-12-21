<?php

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;

describe('login', function (): void {
    it('renders the login screen for guests', function (): void {
        $response = $this->get(route('login'));

        $response
            ->assertOk()
            ->assertSee('Log in to your account')
            ->assertSee('Username')
            ->assertSee('favicon.svg')
            ->assertSee(route('login.store'));
    });

    it('redirects authenticated users away from the login screen', function (): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('login'));

        $response->assertRedirect(route('dashboard'));
    });

    it('authenticates a user with a valid username and password and regenerates the session', function (): void {
        $user = User::factory()->create([
            'name' => 'jdoe',
        ]);
        $this->startSession();
        $previousSessionId = session()->getId();

        $response = $this->post(route('login.store'), [
            'name' => 'jdoe',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
        expect(session()->getId())->not->toBe($previousSessionId);
    });

    it('remembers a user when remember me is selected', function (): void {
        $user = User::factory()->create([
            'name' => 'jdoe',
            'remember_token' => null,
        ]);

        $response = $this->post(route('login.store'), [
            'name' => 'jdoe',
            'password' => 'password',
            'remember' => '1',
        ]);

        $response
            ->assertRedirect(route('dashboard', absolute: false))
            ->assertCookie(Auth::getRecallerName());
        $this->assertAuthenticatedAs($user);
        expect($user->fresh()->getRememberToken())->not->toBeNull();
    });

    it('redirects a user to the intended url after logging in', function (): void {
        $user = User::factory()->create([
            'name' => 'jdoe',
        ]);
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        $response = $this->post(route('login.store'), [
            'name' => 'jdoe',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    });

    it('rejects authentication when the account is inactive', function (): void {
        $user = User::factory()->inactive()->create([
            'name' => 'jdoe',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'name' => $user->name,
            'password' => 'password',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'name' => trans('auth.failed'),
            ]);
        $this->assertGuest();
    });

    it('rejects authentication when the password is invalid', function (): void {
        $user = User::factory()->create([
            'name' => 'jdoe',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'name' => $user->name,
            'password' => 'wrong-password',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'name' => trans('auth.failed'),
            ]);
        $this->assertGuest();
    });

    it('does not authenticate when an email address is provided instead of the username', function (): void {
        $user = User::factory()->create([
            'name' => 'jdoe',
            'email' => 'jdoe@example.com',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'name' => $user->email,
            'password' => 'password',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'name' => trans('auth.failed'),
            ]);
        $this->assertGuest();
    });

    it('requires username and password', function (): void {
        $response = $this->from(route('login'))->post(route('login.store'), []);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'name' => 'The username field is required.',
                'password' => 'The password field is required.',
            ]);
        $this->assertGuest();
    });

    it('rate limits authentication after five failed attempts', function (): void {
        Event::fake([Lockout::class]);
        $user = User::factory()->create([
            'name' => 'jdoe',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'name' => $user->name,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('name');
        }

        $response = $this->from(route('login'))->post(route('login.store'), [
            'name' => $user->name,
            'password' => 'password',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('name');
        $this->assertGuest();
        Event::assertDispatched(Lockout::class);
    });
});

describe('dashboard', function (): void {
    it('redirects guests to the login screen', function (): void {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    });

    it('renders the dashboard for authenticated users and escapes user names', function (): void {
        $user = User::factory()->create([
            'name' => "O'Reilly <script>alert('xss')</script>",
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee("<script>alert('xss')</script>", false);
    });
});

describe('logout', function (): void {
    it('logs out an authenticated user and invalidates the session', function (): void {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->startSession();
        $previousSessionId = session()->getId();
        $previousToken = session()->token();

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
        expect(session()->getId())->not->toBe($previousSessionId);
        expect(session()->token())->not->toBe($previousToken);
    });

    it('redirects guests attempting to log out to the login screen', function (): void {
        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
    });
});
