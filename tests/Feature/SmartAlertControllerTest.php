<?php

use App\Models\User;
use App\Services\SmartAlert;
use Illuminate\Support\Facades\DB;
use Mockery\MockInterface;

it('redirects guests to login when visiting smart alerts', function (): void {
    $this->get(route('project.alert'))->assertRedirect(route('login'));
    $this->get(route('smart.alert'))->assertRedirect(route('login'));
});

it('displays projects with alerts in the requested date range and omits projects without alerts', function (): void {
    $user = User::factory()->create();

    DB::table('projects')->insert([
        ['id' => 1, 'name' => 'Alpha Solar'],
        ['id' => 2, 'name' => 'Beta Solar'],
        ['id' => 3, 'name' => 'Quiet Site'],
    ]);

    DB::table('smart_alert_log')->insert([
        [
            'time' => '2025-09-20 10:00:00',
            'project_id' => 1,
            'project_name' => 'Alpha Solar',
            'devtype' => 'Inverter',
            'devcode' => 'INV-1',
            'alert' => 'NO-DATA',
            'message' => 'No data received over 30 minutes',
        ],
        [
            'time' => '2025-09-20 11:00:00',
            'project_id' => 2,
            'project_name' => 'Beta Solar',
            'devtype' => 'EnvKit',
            'devcode' => 'ENV-1',
            'alert' => 'LOW-ENERGY',
            'message' => 'Low energy while irradiance is high',
        ],
        [
            'time' => '2025-09-20 12:00:00',
            'project_id' => 2,
            'project_name' => 'Beta Solar',
            'devtype' => 'Combiner',
            'devcode' => 'CB-2',
            'alert' => 'COMBINER-ALERTS',
            'message' => 'Combiner low performance',
        ],
        [
            'time' => '2025-09-10 09:00:00',
            'project_id' => 3,
            'project_name' => 'Quiet Site',
            'devtype' => 'Inverter',
            'devcode' => 'INV-9',
            'alert' => 'NO-DATA',
            'message' => 'Outside date range',
        ],
    ]);

    $response = $this->actingAs($user)->get(route('project.alert', [
        'start' => '2025-09-20',
        'end' => '2025-09-20',
    ]));

    $response
        ->assertOk()
        ->assertViewIs('smartalert.index')
        ->assertSee('Smart Alerts')
        ->assertSeeInOrder(['Beta Solar', 'Alpha Solar'])
        ->assertSee('No data received over 30 minutes')
        ->assertSee('Combiner low performance')
        ->assertSee('data-accordion-toggle="alert-details-2"', false)
        ->assertDontSee('Quiet Site')
        ->assertDontSee('x-data', false)
        ->assertDontSee('fa fa-', false);
});

it('rejects sql injection payloads in date inputs and falls back to today', function (): void {
    $user = User::factory()->create();
    $today = now()->toDateString();

    $this->mock(SmartAlert::class, function (MockInterface $mock) use ($today): void {
        $mock->shouldReceive('loadAlerts')
            ->once()
            ->with($today, $today)
            ->andReturn(collect());
    });

    $response = $this->actingAs($user)->get(route('project.alert', [
        'start' => "2025-09-20' OR '1'='1",
        'end' => '2025-09-20; DROP TABLE smart_alert_log;--',
    ]));

    $response
        ->assertOk()
        ->assertViewHas('startDate', $today)
        ->assertViewHas('endDate', $today)
        ->assertSee("No alerts recorded between {$today} and {$today}.");
});

it('swaps inverted start and end dates before loading alerts', function (): void {
    $user = User::factory()->create();

    $this->mock(SmartAlert::class, function (MockInterface $mock): void {
        $mock->shouldReceive('loadAlerts')
            ->once()
            ->with('2025-09-01', '2025-09-20')
            ->andReturn(collect());
    });

    $this->actingAs($user)
        ->get(route('project.alert', [
            'start' => '2025-09-20',
            'end' => '2025-09-01',
        ]))
        ->assertOk()
        ->assertViewHas('startDate', '2025-09-01')
        ->assertViewHas('endDate', '2025-09-20');
});

it('escapes dangerous html in project names and alert messages', function (): void {
    $user = User::factory()->create();

    DB::table('projects')->insert([
        ['id' => 1, 'name' => "Solar <script>alert('p')</script>"],
    ]);

    DB::table('smart_alert_log')->insert([
        [
            'time' => '2025-09-20 10:00:00',
            'project_id' => 1,
            'project_name' => "Solar <script>alert('p')</script>",
            'devtype' => 'Inverter',
            'devcode' => 'INV-1',
            'alert' => 'NO-DATA',
            'message' => "Fail <script>alert('m')</script>",
        ],
    ]);

    $this->actingAs($user)
        ->get(route('project.alert', [
            'start' => '2025-09-20',
            'end' => '2025-09-20',
        ]))
        ->assertOk()
        ->assertSee('&lt;script&gt;alert(&#039;p&#039;)&lt;/script&gt;', false)
        ->assertSee('&lt;script&gt;alert(&#039;m&#039;)&lt;/script&gt;', false)
        ->assertDontSee("<script>alert('p')</script>", false)
        ->assertDontSee("<script>alert('m')</script>", false);
});
