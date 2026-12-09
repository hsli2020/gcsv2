<?php

use App\Models\User;

dataset('authenticated menu routes', [
    'dashboard full view' => ['/dashboard/full', 'Full View'],
    'dashboard compact view' => ['/dashboard/compact', 'Compact View'],
    'dashboard all sites' => ['/dashboard/sites/all', 'All Sites'],
    'dashboard gm sites' => ['/dashboard/sites/gm', 'GM Sites'],
    'dashboard rooftop sites' => ['/dashboard/sites/rooftop', 'Rooftop Sites'],
    'camera gm camera' => ['/project/gmcamera', 'GM Camera'],
    'camera 45 progress' => ['/project/camera/45-progress', '45 Progress'],
    'camera 1485 lasalle' => ['/project/camera/1485-lasalle', '1485 Lasalle'],
    'camera 12035 hwy17' => ['/project/camera/12035-hwy-17', '12035 Hwy17'],
    'report daily' => ['/report/daily', 'Daily Report'],
    'report monthly' => ['/report/monthly', 'Monthly Report'],
    'report monthly budgets' => ['/report/budget', 'Monthly Budgets'],
    'tools data exporting' => ['/project/export', 'Data Exporting'],
    'tools daily data exporting' => ['/project/export-daily', 'Daily Data Exporting'],
    'tools combiner data exporting' => ['/project/export-combiner', 'Combiner Data Exporting'],
    'tools analytic tool' => ['/project/compare', 'Analytic Tool'],
    'tools smart alerts' => ['/project/alert', 'Smart Alerts'],
    'tools sites map' => ['/project/map', 'Sites Map'],
    'tools analysis' => ['/project/analysis', 'Analysis'],
    'others ottawa snow project' => ['/project/ottawasnow', 'Ottawa Snow Project'],
    'profile page' => ['/user/profile', 'Profile'],
    'change password page' => ['/user/change-password', 'Change Password'],
]);

it('redirects guests to login for every menu route', function (string $uri): void {
    $response = $this->get($uri);

    $response->assertRedirect(route('login'));
})->with('authenticated menu routes');

it('renders every menu route with the dropdown navbar for authenticated users', function (string $uri, string $title): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get($uri);

    $response
        ->assertOk()
        ->assertSee($title)
        ->assertSee('data-dropdown', false);
})->with('authenticated menu routes');

it('restricts user management to admin users', function (): void {
    $this->get(route('user.manage'))->assertRedirect(route('login'));

    $regularUser = User::factory()->create();
    $this->actingAs($regularUser)
        ->get(route('user.manage'))
        ->assertForbidden();

    $admin = User::factory()->make()->forceFill(['role' => 1]);
    $this->actingAs($admin)
        ->get(route('user.manage'))
        ->assertOk()
        ->assertSee('User Management')
        ->assertSee('data-dropdown', false);
});

it('displays all dropdown menu items and external camera links on authenticated pages', function (string $uri): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get($uri);

    $response
        ->assertOk()
        ->assertSeeInOrder(['Home', 'Dashboard', 'Camera', 'Report', 'Tools', 'Others', 'Profile'])
        ->assertSee(route('dashboard.full'))
        ->assertSee(route('dashboard.compact'))
        ->assertSee(route('dashboard.sites.all'))
        ->assertSee(route('dashboard.sites.gm'))
        ->assertSee(route('dashboard.sites.rooftop'))
        ->assertSee(route('project.gmcamera'))
        ->assertSee(route('project.camera.45-progress'))
        ->assertSee(route('project.camera.1485-lasalle'))
        ->assertSee(route('project.camera.12035-hwy-17'))
        ->assertSee('http://gcsnorfolk.yunfeng.ca:60006/')
        ->assertSee('http://hwy2s.yunfeng.ca:60006/')
        ->assertSee('http://rutley.yunfeng.ca:60006/')
        ->assertSee('http://bruining.yunfeng.ca:60006/')
        ->assertSee('http://odessa.yunfeng.ca:60006/')
        ->assertSee('http://sandhurst.yunfeng.ca:60006/')
        ->assertSee('http://unity.yunfeng.ca:60006/')
        ->assertSee('http://alfred.yunfeng.ca:60006/')
        ->assertSee('http://newboro1.yunfeng.ca:60006/')
        ->assertSee(route('report.daily'))
        ->assertSee(route('report.monthly'))
        ->assertSee(route('report.budget'))
        ->assertSee(route('project.export'))
        ->assertSee(route('project.export-daily'))
        ->assertSee(route('project.export-combiner'))
        ->assertSee(route('project.compare'))
        ->assertSee(route('project.alert'))
        ->assertSee(route('project.map'))
        ->assertSee(route('project.analysis'))
        ->assertSee(route('project.ottawasnow'))
        ->assertSee(route('user.profile'))
        ->assertSee(route('user.change-password'))
        ->assertSee(route('user.manage'))
        ->assertSee(route('logout'));
})->with([
    'home' => ['/'],
    'dashboard' => ['/dashboard'],
]);

it('does not render the authenticated dropdown navbar for guests', function (string $uri): void {
    $response = $this->get($uri);

    $response
        ->assertOk()
        ->assertDontSee('data-dropdown', false);
})->with([
    'home' => ['/'],
    'login' => ['/login'],
]);
