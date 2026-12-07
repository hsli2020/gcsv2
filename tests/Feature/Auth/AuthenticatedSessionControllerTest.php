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
            ->assertSee(route('login.store'));
    });

    it('redirects authenticated users away from the login screen', function (): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('login'));

        $response->assertRedirect(route('dashboard'));
    });

    it('authenticates a user with valid credentials and regenerates the session', function (): void {
        $user = User::factory()->create();
        $this->startSession();
        $previousSessionId = session()->getId();

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
        expect(session()->getId())->not->toBe($previousSessionId);
    });

    it('remembers a user when remember me is selected', function (): void {
        $user = User::factory()->create([
            'remember_token' => null,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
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
        $user = User::factory()->create();
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    });

    it('rejects authentication when the password is invalid', function (): void {
        $user = User::factory()->create();

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => trans('auth.failed'),
            ]);
        $this->assertGuest();
    });

    it('requires email and password', function (): void {
        $response = $this->from(route('login'))->post(route('login.store'), []);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'The email field is required.',
                'password' => 'The password field is required.',
            ]);
        $this->assertGuest();
    });

    it('requires a valid email address', function (): void {
        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'not-an-email',
            'password' => 'password',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'The email field must be a valid email address.',
            ]);
        $this->assertGuest();
    });

    it('rate limits authentication after five failed attempts', function (): void {
        Event::fake([Lockout::class]);
        $user = User::factory()->create();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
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
            ->assertDontSee("<script>alert('xss')</script>", false)
            ->assertSee($user->email);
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
