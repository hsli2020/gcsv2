<?php

use App\Models\User;
use App\Services\DailyReport;
use Illuminate\Support\Facades\DB;
use Mockery\MockInterface;

describe('access control', function (): void {
    it('redirects guests to login for daily report endpoints', function (): void {
        $this->get(route('report.daily'))->assertRedirect(route('login'));
        $this->post(route('report.daily.download'), ['date' => '2025-09-21'])->assertRedirect(route('login'));
    });
});

describe('index', function (): void {
    it('renders the daily report table, summary totals, and forms for authenticated users', function (): void {
        $user = User::factory()->create();

        DB::table('daily_reports')->insert([
            'date' => '2025-09-21',
            'report' => json_encode([
                1 => [
                    'Project_Name' => '125 Bermondsey',
                    'Date' => '21/09/2025',
                    'Capacity_AC' => '450.0',
                    'Capacity_DC' => '653.0',
                    'Monthly_Budget' => '80686.0',
                    'IE_Insolation' => '174.3',
                    'Total_Energy' => '56284.0',
                    'Total_Insolation' => '102.5',
                    'Daily_Expected' => '1725.4',
                    'Measured_Production' => '2133.2',
                    'Measured_Insolation' => '3.7',
                    'Actual_Budget' => '127.2%',
                    'Actual_Expected' => '118.6%',
                    'Weather_Performance' => '107.2%',
                ],
                2 => [
                    'Project_Name' => '1935 Drew',
                    'Date' => '21/09/2025',
                    'Capacity_AC' => '150.0',
                    'Capacity_DC' => '162.7',
                    'Monthly_Budget' => '19758.4',
                    'IE_Insolation' => '166.8',
                    'Total_Energy' => '12884.0',
                    'Total_Insolation' => '95.8',
                    'Daily_Expected' => '426.4',
                    'Measured_Production' => '532.0',
                    'Measured_Insolation' => '3.6',
                    'Actual_Budget' => '118.9%',
                    'Actual_Expected' => '113.5%',
                    'Weather_Performance' => '104.7%',
                ],
            ]),
        ]);

        $response = $this->actingAs($user)->get(route('report.daily', ['date' => '2025-09-21']));

        $response
            ->assertOk()
            ->assertViewIs('report.daily')
            ->assertViewHas('date', '2025-09-21')
            ->assertViewHas('summary', [
                'projects' => 2,
                'capacity_ac' => '600.0',
                'measured_production' => '2,665.2',
                'mtd_energy' => '69,168.0',
            ])
            ->assertSee('125 Bermondsey')
            ->assertSee('1935 Drew')
            ->assertSee('/project/details/1', false)
            ->assertSee(route('report.daily.download'))
            ->assertSee('Download Excel');
    });

    it('falls back to yesterday when the date query parameter is invalid and shows empty state when no report exists', function (): void {
        $user = User::factory()->create();
        $yesterday = now()->subDay()->toDateString();

        $response = $this->actingAs($user)->get(route('report.daily', ['date' => 'not-a-date']));

        $response
            ->assertOk()
            ->assertViewHas('date', $yesterday)
            ->assertSee("No daily report data available for {$yesterday}.");
    });

    it('escapes dangerous html in project names', function (): void {
        $user = User::factory()->create();

        $this->mock(DailyReport::class, function (MockInterface $mock): void {
            $mock->shouldReceive('load')
                ->once()
                ->with('2025-09-21')
                ->andReturn([
                    7 => [
                        'Project_Name' => "Solar <script>alert('xss')</script>",
                        'Date' => '21/09/2025',
                        'Capacity_AC' => '100.0',
                        'Capacity_DC' => '120.0',
                        'Monthly_Budget' => '1000.0',
                        'IE_Insolation' => '100.0',
                        'Total_Energy' => '500.0',
                        'Total_Insolation' => '50.0',
                        'Daily_Expected' => '30.0',
                        'Measured_Production' => '35.0',
                        'Measured_Insolation' => '3.5',
                        'Actual_Budget' => '100%',
                        'Actual_Expected' => '100%',
                        'Weather_Performance' => '100%',
                    ],
                ]);
        });

        $response = $this->actingAs($user)->get(route('report.daily', ['date' => '2025-09-21']));

        $response
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee("<script>alert('xss')</script>", false);
    });
});

describe('download', function (): void {
    it('downloads the generated excel file for a valid date', function (): void {
        $user = User::factory()->create();
        $tempFile = tempnam(sys_get_temp_dir(), 'daily_report_').'.xlsx';
        file_put_contents($tempFile, 'mock-xlsx-content');

        $this->mock(DailyReport::class, function (MockInterface $mock) use ($tempFile): void {
            $mock->shouldReceive('generateXls')
                ->once()
                ->with('2025-09-21')
                ->andReturn($tempFile);
        });

        try {
            $response = $this->actingAs($user)->post(route('report.daily.download'), [
                'date' => '2025-09-21',
            ]);

            $response
                ->assertOk()
                ->assertDownload(basename($tempFile))
                ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        } finally {
            @unlink($tempFile);
        }
    });

    it('redirects back with an error when the generated file does not exist', function (): void {
        $user = User::factory()->create();

        $this->mock(DailyReport::class, function (MockInterface $mock): void {
            $mock->shouldReceive('generateXls')
                ->once()
                ->with('2025-09-21')
                ->andReturn(storage_path('tmp/does-not-exist.xlsx'));
        });

        $response = $this->actingAs($user)
            ->from(route('report.daily'))
            ->post(route('report.daily.download'), [
                'date' => '2025-09-21',
            ]);

        $response
            ->assertRedirect(route('report.daily'))
            ->assertSessionHas('error', 'Unable to generate the Excel report for the selected date.');
    });

    it('validates the date format when downloading', function (): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('report.daily'))
            ->post(route('report.daily.download'), [
                'date' => 'invalid-date',
            ]);

        $response
            ->assertRedirect(route('report.daily'))
            ->assertSessionHasErrors([
                'date' => 'The date field must match the format Y-m-d.',
            ]);
    });
});
