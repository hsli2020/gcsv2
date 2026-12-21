<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

describe('access control', function (): void {
    it('redirects guests to login for all user management actions', function (): void {
        $target = User::factory()->create();

        $this->get(route('user.manage'))->assertRedirect(route('login'));
        $this->post(route('user.manage.store'), [])->assertRedirect(route('login'));
        $this->patch(route('user.manage.status', $target))->assertRedirect(route('login'));
        $this->patch(route('user.manage.role', $target))->assertRedirect(route('login'));
        $this->delete(route('user.manage.destroy', $target))->assertRedirect(route('login'));
    });

    it('forbids non-admin users from all user management actions', function (): void {
        $regularUser = User::factory()->create();
        $target = User::factory()->create();

        $this->actingAs($regularUser)->get(route('user.manage'))->assertForbidden();
        $this->actingAs($regularUser)->post(route('user.manage.store'), [])->assertForbidden();
        $this->actingAs($regularUser)->patch(route('user.manage.status', $target))->assertForbidden();
        $this->actingAs($regularUser)->patch(route('user.manage.role', $target))->assertForbidden();
        $this->actingAs($regularUser)->delete(route('user.manage.destroy', $target))->assertForbidden();
    });
});

describe('index', function (): void {
    it('renders users, summary counts, and escapes html in usernames', function (): void {
        $admin = User::factory()->admin()->create([
            'name' => 'admin_user',
            'email' => 'admin@example.com',
        ]);

        User::factory()->create([
            'name' => "O'Reilly <script>alert('xss')</script>",
            'email' => 'active@example.com',
        ]);

        User::factory()->inactive()->create([
            'name' => 'disabled_user',
            'email' => 'disabled@example.com',
        ]);

        $response = $this->actingAs($admin)->get(route('user.manage'));

        $response
            ->assertOk()
            ->assertViewIs('user.manage')
            ->assertViewHas('summary', [
                'total' => 3,
                'active' => 2,
                'inactive' => 1,
                'admins' => 1,
            ])
            ->assertSee('admin_user')
            ->assertSee('disabled_user')
            ->assertSee('data-confirm-modal', false)
            ->assertSee('data-confirm-title="Delete User"', false)
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee("<script>alert('xss')</script>", false);
    });

    it('filters users by search query, status, and role', function (): void {
        $admin = User::factory()->admin()->create([
            'name' => 'alpha_admin',
            'email' => 'alpha@example.com',
        ]);

        User::factory()->create([
            'name' => 'beta_operator',
            'email' => 'beta@example.com',
        ]);

        User::factory()->inactive()->create([
            'name' => 'gamma_inactive',
            'email' => 'gamma@example.com',
        ]);

        $this->actingAs($admin)
            ->get(route('user.manage', ['search' => 'beta']))
            ->assertOk()
            ->assertSee('beta_operator')
            ->assertDontSee('gamma_inactive');

        $this->actingAs($admin)
            ->get(route('user.manage', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('gamma_inactive')
            ->assertDontSee('beta_operator');

        $this->actingAs($admin)
            ->get(route('user.manage', ['role' => 'admin']))
            ->assertOk()
            ->assertSee('alpha_admin')
            ->assertDontSee('beta_operator');
    });
});

describe('store', function (): void {
    it('creates a new user with the requested role, active state, and hashed password', function (): void {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('user.manage.store'), [
            'name' => 'new_operator',
            'email' => 'new.operator@example.com',
            'password' => 'secret-pass-123',
            'password_confirmation' => 'secret-pass-123',
            'role' => User::ADMIN,
            'active' => '1',
        ]);

        $response
            ->assertRedirect(route('user.manage'))
            ->assertSessionHas('status', 'User "new_operator" created successfully.')
            ->assertSessionHasNoErrors();

        $created = User::where('name', 'new_operator')->first();
        expect($created)->not->toBeNull();
        expect($created->email)->toBe('new.operator@example.com');
        expect($created->role)->toBe(User::ADMIN);
        expect($created->active)->toBeTrue();
        expect(Hash::check('secret-pass-123', $created->password))->toBeTrue();
    });

    it('creates an inactive user when active checkbox is omitted', function (): void {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('user.manage.store'), [
            'name' => 'paused_user',
            'email' => 'paused@example.com',
            'password' => 'secret-pass-123',
            'password_confirmation' => 'secret-pass-123',
            'role' => 0,
        ]);

        $response->assertRedirect(route('user.manage'));
        $created = User::where('name', 'paused_user')->first();
        expect($created)->not->toBeNull();
        expect($created->active)->toBeFalse();
        expect($created->role)->toBe(0);
    });

    it('requires username, email, password, and role', function (): void {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('user.manage'))
            ->post(route('user.manage.store'), []);

        $response
            ->assertRedirect(route('user.manage'))
            ->assertSessionHasErrors([
                'name' => 'The username field is required.',
                'email' => 'The email field is required.',
                'password' => 'The password field is required.',
                'role' => 'The role field is required.',
            ]);
        expect(User::count())->toBe(1);
    });

    it('rejects a duplicate username and invalid role', function (): void {
        $admin = User::factory()->admin()->create(['name' => 'existing_user']);

        $response = $this->actingAs($admin)
            ->from(route('user.manage'))
            ->post(route('user.manage.store'), [
                'name' => 'existing_user',
                'email' => 'other@example.com',
                'password' => 'secret-pass-123',
                'password_confirmation' => 'secret-pass-123',
                'role' => 99,
            ]);

        $response
            ->assertRedirect(route('user.manage'))
            ->assertSessionHasErrors([
                'name' => 'The username has already been taken.',
                'role' => 'The selected role is invalid.',
            ]);
        expect(User::count())->toBe(1);
    });
});

describe('toggleStatus', function (): void {
    it('deactivates an active user and reactivates an inactive user', function (): void {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create(['name' => 'field_tech', 'active' => true]);

        $this->actingAs($admin)
            ->from(route('user.manage'))
            ->patch(route('user.manage.status', $target))
            ->assertRedirect(route('user.manage'))
            ->assertSessionHas('status', 'User "field_tech" has been deactivated.');
        expect($target->fresh()->active)->toBeFalse();

        $this->actingAs($admin)
            ->from(route('user.manage'))
            ->patch(route('user.manage.status', $target))
            ->assertRedirect(route('user.manage'))
            ->assertSessionHas('status', 'User "field_tech" has been activated.');
        expect($target->fresh()->active)->toBeTrue();
    });

    it('prevents an admin from deactivating their own account', function (): void {
        $admin = User::factory()->admin()->create(['active' => true]);

        $response = $this->actingAs($admin)
            ->from(route('user.manage'))
            ->patch(route('user.manage.status', $admin));

        $response
            ->assertRedirect(route('user.manage'))
            ->assertSessionHas('error', 'You cannot change the active status of your own account.');
        expect($admin->fresh()->active)->toBeTrue();
    });
});

describe('toggleRole', function (): void {
    it('promotes a standard user to admin and demotes an admin to standard user', function (): void {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create(['name' => 'site_lead', 'role' => 0]);

        $this->actingAs($admin)
            ->from(route('user.manage'))
            ->patch(route('user.manage.role', $target))
            ->assertRedirect(route('user.manage'))
            ->assertSessionHas('status', 'User "site_lead" role updated to Administrator.');
        expect($target->fresh()->isAdmin())->toBeTrue();

        $this->actingAs($admin)
            ->from(route('user.manage'))
            ->patch(route('user.manage.role', $target))
            ->assertRedirect(route('user.manage'))
            ->assertSessionHas('status', 'User "site_lead" role updated to Standard User.');
        expect($target->fresh()->isAdmin())->toBeFalse();
    });

    it('prevents an admin from changing their own role', function (): void {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('user.manage'))
            ->patch(route('user.manage.role', $admin));

        $response
            ->assertRedirect(route('user.manage'))
            ->assertSessionHas('error', 'You cannot change your own role.');
        expect($admin->fresh()->isAdmin())->toBeTrue();
    });
});

describe('destroy', function (): void {
    it('deletes another user account', function (): void {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create(['name' => 'former_user']);

        $response = $this->actingAs($admin)
            ->from(route('user.manage'))
            ->delete(route('user.manage.destroy', $target));

        $response
            ->assertRedirect(route('user.manage'))
            ->assertSessionHas('status', 'User "former_user" has been deleted.');
        $this->assertModelMissing($target);
    });

    it('prevents an admin from deleting their own account', function (): void {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('user.manage'))
            ->delete(route('user.manage.destroy', $admin));

        $response
            ->assertRedirect(route('user.manage'))
            ->assertSessionHas('error', 'You cannot delete your own account.');
        $this->assertModelExists($admin);
    });
});
