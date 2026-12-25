<?php

use App\Models\Project;
use App\Models\ProjectLocation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('redirects guests to login when visiting project details', function (): void {
    $this->get(route('project.details', ['project' => 1]))->assertRedirect(route('login'));
});

it('returns 404 when the requested project does not exist or id is non-numeric', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/project/details/9999')->assertNotFound();
    $this->actingAs($user)->get('/project/details/abc')->assertNotFound();
});

it('renders project specifications, location address, and empty device states', function (): void {
    $user = User::factory()->create();

    DB::table('projects')->insert([
        'id' => 1,
        'name' => '125 Bermondsey',
        'type' => 'rooftop',
        'ac_size' => 450.0,
        'dc_size' => 653.0,
    ]);

    ProjectLocation::factory()->create([
        'name' => '125 Bermondsey',
        'address1' => '125 Bermondsey Road',
        'address2' => 'Toronto, ON M4A 1X3',
        'active' => true,
    ]);

    $response = $this->actingAs($user)->get(route('project.details', ['project' => 1]));

    $response
        ->assertOk()
        ->assertViewIs('project.details')
        ->assertSee('125 Bermondsey')
        ->assertSee('450.0')
        ->assertSee('653.0')
        ->assertSee('125 Bermondsey Road, Toronto, ON M4A 1X3')
        ->assertSee('No meter readings available.')
        ->assertSee('No weather station readings available.')
        ->assertSee('No inverter readings available.')
        ->assertDontSee('w3-text-red', false);
});

it('renders device readings, combiner link, and total inverter power cleanly', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user);

    $project = new Project;
    $project->id = 7;
    $project->name = 'SunE Norfolk';
    $project->type = 'gm';

    $html = view('project.details', [
        'today' => 'Friday, December 25th 2026',
        'now' => '12:00 pm',
        'project' => $project,
        'details' => [
            'ac_size' => '10,000.0',
            'dc_size' => '12,000.0',
            'address' => '48 Cloet Road, Simcoe, ON',
            'inverter_type' => 'SMA',
            'num_of_inverters' => 2,
            'num_of_envkits' => 1,
            'num_of_genmeters' => 1,
            'today' => ['prod' => '12,500', 'inso' => '4.2'],
            'yesterday' => ['prod' => '14,100', 'inso' => '4.8'],
            'month-to-date' => ['prod' => '310,000', 'inso' => '98.5'],
            'genmeters' => [
                'mb-011' => ['kvar' => '420.5', 'vla' => '357', 'vlb' => '358', 'vlc' => '359'],
            ],
            'envkits' => [
                'mb-071' => ['inso' => '812', 'oat' => '14.5'],
            ],
            'inverters' => [
                'mb-031' => [
                    'label' => 'INV-A',
                    'number' => 1,
                    'combiner' => true,
                    'power' => '210.25',
                    'vla' => '360',
                    'vlb' => '361',
                    'vlc' => '362',
                    'status' => 'Running',
                    'ip' => '10.0.0.11',
                ],
                'mb-032' => [
                    'power' => '189.75',
                    'status' => 'Running',
                ],
            ],
        ],
    ])->render();

    expect($html)
        ->toContain('INV-A')
        ->toContain('Inverter 2')
        ->toContain('/project/combiner/7-1')
        ->toContain('rel="noopener noreferrer"')
        ->toContain('400.00')
        ->toContain('10.0.0.11')
        ->toContain('812')
        ->toContain('420.5');
});

it('escapes dangerous html in project names and addresses', function (): void {
    $user = User::factory()->create();

    DB::table('projects')->insert([
        'id' => 2,
        'name' => "Solar <script>alert('p')</script>",
        'type' => 'rooftop',
        'ac_size' => 100.0,
        'dc_size' => 120.0,
    ]);

    ProjectLocation::factory()->create([
        'name' => "Solar <script>alert('p')</script>",
        'address1' => "123 <script>alert('a')</script>",
        'address2' => 'Ottawa, ON',
        'active' => true,
    ]);

    $this->actingAs($user)
        ->get(route('project.details', ['project' => 2]))
        ->assertOk()
        ->assertSee('&lt;script&gt;alert(&#039;p&#039;)&lt;/script&gt;', false)
        ->assertSee('&lt;script&gt;alert(&#039;a&#039;)&lt;/script&gt;', false)
        ->assertDontSee("<script>alert('p')</script>", false)
        ->assertDontSee("<script>alert('a')</script>", false);
});
