<?php

use App\Models\User;
use App\Services\DataExport;
use Illuminate\Support\Facades\DB;
use Mockery\MockInterface;

describe('access control', function (): void {
    it('redirects guests to login for all export routes', function (): void {
        $this->get(route('project.export'))->assertRedirect(route('login'));
        $this->post(route('project.export.download'), [])->assertRedirect(route('login'));
        $this->get(route('project.export-daily'))->assertRedirect(route('login'));
        $this->post(route('project.export-daily.download'), [])->assertRedirect(route('login'));
        $this->get(route('project.export-combiner'))->assertRedirect(route('login'));
        $this->post(route('project.export-combiner.download'), [])->assertRedirect(route('login'));
    });
});

describe('export pages', function (): void {
    it('renders all three export views with sorted projects, post forms, and escaped names', function (string $routeName, string $title, string $downloadRouteName): void {
        $user = User::factory()->create();

        DB::table('projects')->insert([
            ['id' => 1, 'name' => 'Zulu Solar'],
            ['id' => 2, 'name' => "Alpha <script>alert('xss')</script>"],
        ]);

        $this->actingAs($user)
            ->get(route($routeName))
            ->assertOk()
            ->assertSee($title)
            ->assertSee(route($downloadRouteName))
            ->assertSee('method="POST"', false)
            ->assertSeeInOrder(['Alpha &lt;script&gt;', 'Zulu Solar'], false)
            ->assertDontSee("<script>alert('xss')</script>", false);
    })->with([
        'telemetry export' => ['project.export', 'Data Exporting', 'project.export.download'],
        'daily export' => ['project.export-daily', 'Daily Data Exporting', 'project.export-daily.download'],
        'combiner export' => ['project.export-combiner', 'Combiner Data Exporting', 'project.export-combiner.download'],
    ]);
});

describe('telemetry export download', function (): void {
    it('passes validated params to DataExport::export and downloads the resulting file', function (): void {
        $user = User::factory()->create();
        DB::table('projects')->insert(['id' => 5, 'name' => 'SunE Norfolk']);

        $tempFile = tempnam(sys_get_temp_dir(), 'gcs_export_').'.xlsx';
        file_put_contents($tempFile, 'mock-xlsx');

        $this->mock(DataExport::class, function (MockInterface $mock) use ($tempFile): void {
            $mock->shouldReceive('export')
                ->once()
                ->with([
                    'project' => 5,
                    'interval' => 15,
                    'start-time' => '2025-09-01',
                    'end-time' => '2025-09-10',
                ])
                ->andReturn($tempFile);
        });

        try {
            $this->actingAs($user)
                ->post(route('project.export.download'), [
                    'project' => 5,
                    'interval' => 15,
                    'start-time' => '2025-09-01',
                    'end-time' => '2025-09-10',
                ])
                ->assertOk()
                ->assertDownload(basename($tempFile))
                ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        } finally {
            @unlink($tempFile);
        }
    });

    it('validates project, interval, and date range for telemetry export', function (): void {
        $user = User::factory()->create();
        DB::table('projects')->insert(['id' => 5, 'name' => 'SunE Norfolk']);

        $this->actingAs($user)
            ->from(route('project.export'))
            ->post(route('project.export.download'), [
                'project' => 999,
                'interval' => 30,
                'start-time' => '2025-09-10',
                'end-time' => '2025-09-01',
            ])
            ->assertRedirect(route('project.export'))
            ->assertSessionHasErrors([
                'project',
                'interval',
                'end-time',
            ]);
    });

    it('redirects back with an error when telemetry export fails to create a file', function (): void {
        $user = User::factory()->create();
        DB::table('projects')->insert(['id' => 5, 'name' => 'SunE Norfolk']);

        $this->mock(DataExport::class, function (MockInterface $mock): void {
            $mock->shouldReceive('export')->once()->andReturn(false);
        });

        $this->actingAs($user)
            ->from(route('project.export'))
            ->post(route('project.export.download'), [
                'project' => 5,
                'interval' => 1,
                'start-time' => '2025-09-01',
                'end-time' => '2025-09-02',
            ])
            ->assertRedirect(route('project.export'))
            ->assertSessionHas('error', 'Unable to generate the export file for the selected parameters.');
    });
});

describe('daily export download', function (): void {
    it('passes validated params to DataExport::exportDaily and downloads the workbook', function (): void {
        $user = User::factory()->create();
        DB::table('projects')->insert(['id' => 3, 'name' => 'SunE Hwy 2 S']);

        $tempFile = tempnam(sys_get_temp_dir(), 'gcs_daily_').'.xlsx';
        file_put_contents($tempFile, 'mock-daily-xlsx');

        $this->mock(DataExport::class, function (MockInterface $mock) use ($tempFile): void {
            $mock->shouldReceive('exportDaily')
                ->once()
                ->with([
                    'project' => 3,
                    'start-time' => '2025-09-01',
                    'end-time' => '2025-09-20',
                ])
                ->andReturn($tempFile);
        });

        try {
            $this->actingAs($user)
                ->post(route('project.export-daily.download'), [
                    'project' => 3,
                    'start-time' => '2025-09-01',
                    'end-time' => '2025-09-20',
                ])
                ->assertOk()
                ->assertDownload(basename($tempFile))
                ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        } finally {
            @unlink($tempFile);
        }
    });

    it('rejects sql injection date payloads on daily export download', function (): void {
        $user = User::factory()->create();
        DB::table('projects')->insert(['id' => 3, 'name' => 'SunE Hwy 2 S']);

        $this->actingAs($user)
            ->from(route('project.export-daily'))
            ->post(route('project.export-daily.download'), [
                'project' => 3,
                'start-time' => "2025-09-01' OR '1'='1",
                'end-time' => '2025-09-20',
            ])
            ->assertRedirect(route('project.export-daily'))
            ->assertSessionHasErrors('start-time');
    });
});

describe('combiner export download', function (): void {
    it('passes validated params to DataExport::exportCombiner and downloads the zip archive', function (): void {
        $user = User::factory()->create();
        DB::table('projects')->insert(['id' => 4, 'name' => 'SunE Newboro 4']);

        $tempFile = tempnam(sys_get_temp_dir(), 'gcs_combiner_').'.zip';
        file_put_contents($tempFile, 'mock-zip');

        $this->mock(DataExport::class, function (MockInterface $mock) use ($tempFile): void {
            $mock->shouldReceive('exportCombiner')
                ->once()
                ->with([
                    'project' => 4,
                    'start-time' => '2025-09-05',
                    'end-time' => '2025-09-06',
                ])
                ->andReturn($tempFile);
        });

        try {
            $this->actingAs($user)
                ->post(route('project.export-combiner.download'), [
                    'project' => 4,
                    'start-time' => '2025-09-05',
                    'end-time' => '2025-09-06',
                ])
                ->assertOk()
                ->assertDownload(basename($tempFile))
                ->assertHeader('Content-Type', 'application/zip');
        } finally {
            @unlink($tempFile);
        }
    });

    it('redirects back with an error when combiner export fails to create a zip archive', function (): void {
        $user = User::factory()->create();
        DB::table('projects')->insert(['id' => 4, 'name' => 'SunE Newboro 4']);

        $this->mock(DataExport::class, function (MockInterface $mock): void {
            $mock->shouldReceive('exportCombiner')->once()->andReturn(false);
        });

        $this->actingAs($user)
            ->from(route('project.export-combiner'))
            ->post(route('project.export-combiner.download'), [
                'project' => 4,
                'start-time' => '2025-09-05',
                'end-time' => '2025-09-06',
            ])
            ->assertRedirect(route('project.export-combiner'))
            ->assertSessionHas('error', 'Unable to generate the combiner export archive for the selected parameters.');
    });
});
