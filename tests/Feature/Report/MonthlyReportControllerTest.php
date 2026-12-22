<?php

use App\Models\User;
use App\Services\MonthlyReport;
use Illuminate\Support\Facades\DB;
use Mockery\MockInterface;

describe('access control', function (): void {
    it('redirects guests to login for monthly report endpoints', function (): void {
        $this->get(route('report.monthly'))->assertRedirect(route('login'));
        $this->post(route('report.monthly.download'), ['month' => '2025-08'])->assertRedirect(route('login'));
    });
});

describe('index', function (): void {
    it('renders the monthly report table, summary totals, and forms for authenticated users', function (): void {
        $user = User::factory()->create();

        DB::table('monthly_reports')->insert([
            'month' => '2025-08',
            'report' => json_encode([
                1 => [
                    'Project_Name' => '125 Bermondsey',
                    'Date' => 'Jul-2025',
                    'Insolation_Actual' => '196.7',
                    'Insolation_Reference' => '198.8',
                    'Energy_Measured' => '106155.0',
                    'Energy_Expected' => '88909.9',
                    'Energy_Budget' => '89846.7',
                    'Actual_Budget' => '118.2%',
                    'Actual_Expected' => '119.4%',
                    'Weather_Performance' => '99%',
                ],
                2 => [
                    'Project_Name' => '1935 Drew',
                    'Date' => 'Jul-2025',
                    'Insolation_Actual' => '189.2',
                    'Insolation_Reference' => '194.8',
                    'Energy_Measured' => '25922.0',
                    'Energy_Expected' => '21370.9',
                    'Energy_Budget' => '22001.7',
                    'Actual_Budget' => '117.8%',
                    'Actual_Expected' => '121.3%',
                    'Weather_Performance' => '97.1%',
                ],
            ]),
        ]);

        $response = $this->actingAs($user)->get(route('report.monthly', ['month' => '2025-08']));

        $response
            ->assertOk()
            ->assertViewIs('report.monthly')
            ->assertViewHas('month', '2025-08')
            ->assertViewHas('summary', [
                'projects' => 2,
                'energy_measured' => '132,077.0',
                'energy_expected' => '110,280.8',
                'energy_budget' => '111,848.4',
            ])
            ->assertSee('125 Bermondsey')
            ->assertSee('1935 Drew')
            ->assertSee('/project/details/1', false)
            ->assertSee('type="month"', false)
            ->assertSee(route('report.monthly.download'))
            ->assertSee('Download Excel');
    });

    it('falls back to previous month when the month query parameter is invalid and shows empty state when no report exists', function (): void {
        $user = User::factory()->create();
        $previousMonth = now()->subMonthNoOverflow()->format('Y-m');

        $response = $this->actingAs($user)->get(route('report.monthly', ['month' => 'invalid-month']));

        $response
            ->assertOk()
            ->assertViewHas('month', $previousMonth)
            ->assertSee("No monthly report data available for {$previousMonth}.");
    });

    it('escapes dangerous html in project names', function (): void {
        $user = User::factory()->create();

        $this->mock(MonthlyReport::class, function (MockInterface $mock): void {
            $mock->shouldReceive('load')
                ->once()
                ->with('2025-08')
                ->andReturn([
                    7 => [
                        'Project_Name' => "Solar <script>alert('xss')</script>",
                        'Date' => 'Jul-2025',
                        'Insolation_Actual' => '100.0',
                        'Insolation_Reference' => '100.0',
                        'Energy_Measured' => '1000.0',
                        'Energy_Expected' => '1000.0',
                        'Energy_Budget' => '1000.0',
                        'Actual_Budget' => '100%',
                        'Actual_Expected' => '100%',
                        'Weather_Performance' => '100%',
                    ],
                ]);
        });

        $response = $this->actingAs($user)->get(route('report.monthly', ['month' => '2025-08']));

        $response
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee("<script>alert('xss')</script>", false);
    });
});

describe('download', function (): void {
    it('loads the report and downloads the generated excel file for a valid month', function (): void {
        $user = User::factory()->create();
        $tempFile = tempnam(sys_get_temp_dir(), 'monthly_report_').'.xlsx';
        file_put_contents($tempFile, 'mock-xlsx-content');

        $sampleReport = [
            1 => [
                'Project_Name' => '125 Bermondsey',
                'Date' => 'Jul-2025',
            ],
        ];

        $this->mock(MonthlyReport::class, function (MockInterface $mock) use ($sampleReport, $tempFile): void {
            $mock->shouldReceive('load')
                ->once()
                ->with('2025-08')
                ->andReturn($sampleReport);

            $mock->shouldReceive('generateXls')
                ->once()
                ->with($sampleReport, '2025-08')
                ->andReturn($tempFile);
        });

        try {
            $response = $this->actingAs($user)->post(route('report.monthly.download'), [
                'month' => '2025-08',
            ]);

            $response
                ->assertOk()
                ->assertDownload(basename($tempFile))
                ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        } finally {
            @unlink($tempFile);
        }
    });

    it('redirects back with an error when no report data exists for the selected month', function (): void {
        $user = User::factory()->create();

        $this->mock(MonthlyReport::class, function (MockInterface $mock): void {
            $mock->shouldReceive('load')
                ->once()
                ->with('2025-08')
                ->andReturn([]);
        });

        $response = $this->actingAs($user)
            ->from(route('report.monthly'))
            ->post(route('report.monthly.download'), [
                'month' => '2025-08',
            ]);

        $response
            ->assertRedirect(route('report.monthly'))
            ->assertSessionHas('error', 'No monthly report data available to download for the selected month.');
    });

    it('redirects back with an error when the generated file does not exist', function (): void {
        $user = User::factory()->create();

        $this->mock(MonthlyReport::class, function (MockInterface $mock): void {
            $mock->shouldReceive('load')
                ->once()
                ->with('2025-08')
                ->andReturn([1 => ['Project_Name' => '125 Bermondsey']]);

            $mock->shouldReceive('generateXls')
                ->once()
                ->andReturn(storage_path('tmp/does-not-exist.xlsx'));
        });

        $response = $this->actingAs($user)
            ->from(route('report.monthly'))
            ->post(route('report.monthly.download'), [
                'month' => '2025-08',
            ]);

        $response
            ->assertRedirect(route('report.monthly'))
            ->assertSessionHas('error', 'Unable to generate the Excel report for the selected month.');
    });

    it('validates the month format when downloading', function (): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('report.monthly'))
            ->post(route('report.monthly.download'), [
                'month' => '2025-08-01',
            ]);

        $response
            ->assertRedirect(route('report.monthly'))
            ->assertSessionHasErrors([
                'month' => 'The month field must match the format Y-m.',
            ]);
    });
});
