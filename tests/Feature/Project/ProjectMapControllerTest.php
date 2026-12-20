<?php

use App\Models\ProjectLocation;
use App\Models\User;

it('redirects guests to login when visiting the sites map', function (): void {
    $response = $this->get(route('project.map'));

    $response->assertRedirect(route('login'));
});

it('displays only active project locations with coordinates ordered by name', function (): void {
    $user = User::factory()->create();

    $activeNorfolk = ProjectLocation::factory()->groundMount()->create([
        'name' => 'SunE Norfolk',
        'address1' => '48 Cloet Road',
        'address2' => 'Simcoe, ON N3Y 4K3',
        'lat' => 42.8752098,
        'lng' => -80.3051224,
        'active' => true,
    ]);

    $activeAlfred = ProjectLocation::factory()->roofTop()->create([
        'name' => 'SunE Alfred',
        'address1' => '724 Rang Saint Jean',
        'address2' => 'Alfred, ON K0B 1A0',
        'lat' => 45.5550423,
        'lng' => -74.8489838,
        'active' => true,
    ]);

    ProjectLocation::factory()->inactive()->create([
        'name' => 'SunE Erie Ridge',
        'address1' => '13248 Golf Course Line',
        'address2' => 'Ridgetown, ON N0P 2C0',
    ]);

    ProjectLocation::factory()->create([
        'name' => 'Missing Coordinates Site',
        'lat' => null,
        'lng' => null,
        'active' => true,
    ]);

    $response = $this->actingAs($user)->get(route('project.map'));

    $response
        ->assertOk()
        ->assertViewIs('project.map')
        ->assertViewHas('locations', function ($locations) use ($activeAlfred, $activeNorfolk): bool {
            return $locations->count() === 2
                && $locations[0]['id'] === $activeAlfred->id
                && $locations[0]['address'] === '724 Rang Saint Jean, Alfred, ON K0B 1A0'
                && $locations[1]['id'] === $activeNorfolk->id
                && $locations[1]['address'] === '48 Cloet Road, Simcoe, ON N3Y 4K3';
        })
        ->assertSeeInOrder(['SunE Alfred', 'SunE Norfolk'])
        ->assertSee('724 Rang Saint Jean, Alfred, ON K0B 1A0')
        ->assertSee('48 Cloet Road, Simcoe, ON N3Y 4K3')
        ->assertDontSee('SunE Erie Ridge')
        ->assertDontSee('Missing Coordinates Site');
});

it('escapes dangerous html in site names and addresses', function (): void {
    $user = User::factory()->create();

    ProjectLocation::factory()->create([
        'name' => "Solar <script>alert('name')</script>",
        'address1' => "123 <script>alert('addr')</script>",
        'address2' => 'Toronto, ON',
        'active' => true,
    ]);

    $response = $this->actingAs($user)->get(route('project.map'));

    $response
        ->assertOk()
        ->assertSee('&lt;script&gt;alert(&#039;name&#039;)&lt;/script&gt;', false)
        ->assertDontSee("<script>alert('name')</script>", false)
        ->assertDontSee("<script>alert('addr')</script>", false);
});

it('shows a notice when the google maps api key is not configured', function (): void {
    config()->set('services.google_maps.api_key', null);
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('project.map'));

    $response
        ->assertOk()
        ->assertSee('Google Maps API key is not configured.')
        ->assertSee('GOOGLE_MAPS_API_KEY');
});

it('passes the configured google maps api key without showing the missing key warning', function (): void {
    config()->set('services.google_maps.api_key', 'test-maps-api-key');
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('project.map'));

    $response
        ->assertOk()
        ->assertSee('data-google-maps-key="test-maps-api-key"', false)
        ->assertDontSee('Google Maps API key is not configured.');
});
