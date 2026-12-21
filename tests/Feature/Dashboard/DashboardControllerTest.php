<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

function insertSnapshotRow(array $overrides = []): void
{
    DB::table('snapshot')->insert(array_merge([
        'project_id' => 1,
        'project_name' => '125 Bermondsey',
        'project_size_ac' => '450.00',
        'project_type' => 'rooftop',
        'GCPR' => '102%',
        'current_power' => '190',
        'irradiance' => '355',
        'temperature' => '9',
        'inverters_generating' => '3/3',
        'devices_communicating' => '5/5',
        'last_com' => '2025-04-26 06:40:00',
        'camera' => 0,
        'Avg_Irradiance_POA' => 0,
        'Avg_Module_Temp' => 0,
        'Measured_Energy' => 0,
    ], $overrides));
}

it('renders empty dashboard cleanly without division by zero in both view modes', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.full')
        ->assertSee('No project snapshot data available.')
        ->assertSee('<meta http-equiv="refresh" content="30">', false);

    $this->actingAs($user)
        ->withCookie('mode', 'compact')
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.compact')
        ->assertSee('No project snapshot data available.')
        ->assertSee('<meta http-equiv="refresh" content="30">', false);
});

it('renders snapshot rows, warning levels, and camera visibility accurately in full view', function (): void {
    $user = User::factory()->create();

    insertSnapshotRow([
        'project_id' => 1,
        'project_name' => '125 Bermondsey',
        'project_type' => 'rooftop',
        'GCPR' => '55%',
        'current_power' => '190',
        'inverters_generating' => '2/3',
        'devices_communicating' => '5/5',
        'camera' => 0,
    ]);

    insertSnapshotRow([
        'project_id' => 45,
        'project_name' => 'SunE Newboro 4',
        'project_type' => 'gm',
        'GCPR' => '95%',
        'current_power' => '400',
        'inverters_generating' => '10/10',
        'devices_communicating' => '10/10',
        'camera' => 1,
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response
        ->assertOk()
        ->assertViewIs('dashboard.full')
        ->assertSee('125 Bermondsey')
        ->assertSee('SunE Newboro 4')
        ->assertSee('/project/camera/45', false)
        ->assertSee('/project/newboro4', false)
        ->assertDontSee('/project/camera/1"', false)
        ->assertDontSee('fa fa-', false);

    // Rendering twice in the same process verifies no global function redeclaration error.
    $this->actingAs($user)->get(route('dashboard'))->assertOk();
});

it('hides the newboro 4 camera link for user id 10', function (): void {
    $northwind = User::factory()->create(['id' => 10]);

    insertSnapshotRow([
        'project_id' => 45,
        'project_name' => 'SunE Newboro 4',
        'project_type' => 'gm',
    ]);

    $this->actingAs($northwind)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('SunE Newboro 4')
        ->assertDontSee('/project/newboro4', false);
});

it('filters snapshot rows by site type cookie and switches between full and compact views', function (): void {
    $user = User::factory()->create();

    insertSnapshotRow([
        'project_id' => 1,
        'project_name' => 'Rooftop Alpha',
        'project_type' => 'rooftop',
    ]);

    insertSnapshotRow([
        'project_id' => 2,
        'project_name' => 'GM Beta',
        'project_type' => 'gm',
    ]);

    $this->actingAs($user)
        ->withCookie('sites', 'gm')
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('GM Beta')
        ->assertDontSee('Rooftop Alpha');

    $this->actingAs($user)
        ->withCookie('mode', 'compact')
        ->withCookie('sites', 'rooftop')
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.compact')
        ->assertSee('Rooftop Alpha')
        ->assertDontSee('GM Beta');
});

it('sets cookies and redirects for valid view and site routes and returns 404 for invalid values', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard.view', ['mode' => 'compact']))
        ->assertRedirect(route('dashboard'))
        ->assertCookie('mode', 'compact');

    $this->actingAs($user)
        ->get(route('dashboard.sites', ['type' => 'gm']))
        ->assertRedirect(route('dashboard'))
        ->assertCookie('sites', 'gm');

    $this->actingAs($user)->get('/dashboard/view/invalid')->assertNotFound();
    $this->actingAs($user)->get('/dashboard/sites/invalid')->assertNotFound();
});

it('escapes dangerous html in project names on full and compact dashboard views', function (): void {
    $user = User::factory()->create();

    insertSnapshotRow([
        'project_id' => 99,
        'project_name' => "Solar <script>alert('xss')</script>",
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee("<script>alert('xss')</script>", false);

    $this->actingAs($user)
        ->withCookie('mode', 'compact')
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee("<script>alert('xss')</script>", false);
});
