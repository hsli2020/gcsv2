<?php

use App\Models\Budget;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('redirects guests to login when visiting monthly budgets', function (): void {
    $this->get(route('report.budget'))->assertRedirect(route('login'));
});

it('renders cleanly when no projects exist', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('report.budget'))
        ->assertOk()
        ->assertViewIs('report.budget')
        ->assertSee('Monthly Budgets')
        ->assertSee('No project budget data available.');
});

it('displays monthly budgets for the selected project and filters by year', function (): void {
    $user = User::factory()->create();

    DB::table('projects')->insert([
        ['id' => 1, 'name' => '125 Bermondsey'],
        ['id' => 2, 'name' => '1935 Drew'],
    ]);

    DB::table('monthly_budget')->insert([
        ['project_id' => 1, 'year' => 2024, 'month' => 2, 'budget' => 36628.72, 'insolation' => 80.50],
        ['project_id' => 1, 'year' => 2024, 'month' => 1, 'budget' => 25730.24, 'insolation' => 58.40],
        ['project_id' => 1, 'year' => 2025, 'month' => 1, 'budget' => 28000.00, 'insolation' => 62.10],
        ['project_id' => 2, 'year' => 2025, 'month' => 1, 'budget' => 15000.00, 'insolation' => 55.00],
    ]);

    $this->actingAs($user)
        ->get(route('report.budget', ['id' => 1]))
        ->assertOk()
        ->assertViewHas('id', 1)
        ->assertViewHas('summary', [
            'records' => 3,
            'years' => 2,
            'total_budget' => '90,358.96',
            'total_insolation' => '201.00',
        ])
        ->assertSeeInOrder(['2025', 'January', '28,000.00', '2024', 'January', '25,730.24', 'February', '36,628.72'])
        ->assertDontSee('15,000.00');

    $this->actingAs($user)
        ->get(route('report.budget', ['id' => 1, 'year' => 2024]))
        ->assertOk()
        ->assertViewHas('selectedYear', 2024)
        ->assertViewHas('summary', [
            'records' => 2,
            'years' => 1,
            'total_budget' => '62,358.96',
            'total_insolation' => '138.90',
        ])
        ->assertSee('36,628.72')
        ->assertDontSee('28,000.00');
});

it('falls back to the first project when the requested project id does not exist', function (): void {
    $user = User::factory()->create();

    DB::table('projects')->insert([
        ['id' => 5, 'name' => 'Alpha Solar'],
    ]);

    DB::table('monthly_budget')->insert([
        ['project_id' => 5, 'year' => 2025, 'month' => 3, 'budget' => 12345.67, 'insolation' => 98.76],
    ]);

    $this->actingAs($user)
        ->get(route('report.budget', ['id' => 9999]))
        ->assertOk()
        ->assertViewHas('id', 5)
        ->assertSee('Alpha Solar')
        ->assertSee('12,345.67');
});

it('supports the budget of local scope for project, year, and month lookups', function (): void {
    DB::table('monthly_budget')->insert([
        ['project_id' => 1, 'year' => 2025, 'month' => 6, 'budget' => 50000.00, 'insolation' => 170.50],
        ['project_id' => 1, 'year' => 2025, 'month' => 7, 'budget' => 55000.00, 'insolation' => 180.00],
    ]);

    $budget = Budget::of(1, 2025, 6)->first();

    expect($budget)->not->toBeNull();
    expect($budget->budget)->toBe(50000.0);
    expect($budget->insolation)->toBe(170.5);
});

it('escapes dangerous html in project names', function (): void {
    $user = User::factory()->create();

    DB::table('projects')->insert([
        ['id' => 1, 'name' => "Solar <script>alert('xss')</script>"],
    ]);

    DB::table('monthly_budget')->insert([
        ['project_id' => 1, 'year' => 2025, 'month' => 1, 'budget' => 1000.00, 'insolation' => 50.00],
    ]);

    $this->actingAs($user)
        ->get(route('report.budget', ['id' => 1]))
        ->assertOk()
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee("<script>alert('xss')</script>", false);
});
