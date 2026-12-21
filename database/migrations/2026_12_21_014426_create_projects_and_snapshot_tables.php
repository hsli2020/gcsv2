<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table): void {
                $table->increments('id');
                $table->string('name', 80);
                $table->string('slug', 80)->default('');
                $table->string('ftpdir', 200)->default('');
                $table->string('cbdir', 200)->default('');
                $table->integer('interval')->default(60);
                $table->integer('offset')->default(0);
                $table->string('type', 20)->default('rooftop');
                $table->double('dc_size')->default(0);
                $table->double('ac_size')->default(0);
                $table->string('extra', 400)->default('');
                $table->boolean('active')->default(true);
            });
        }

        if (! Schema::hasTable('snapshot')) {
            Schema::create('snapshot', function (Blueprint $table): void {
                $table->integer('project_id')->primary();
                $table->string('project_name', 40);
                $table->string('project_size_ac', 10)->default('0');
                $table->string('project_type', 20)->default('rooftop');
                $table->string('GCPR', 10)->default('0%');
                $table->string('current_power', 10)->default('0');
                $table->string('irradiance', 10)->default('0');
                $table->string('temperature', 10)->default('0');
                $table->string('inverters_generating', 10)->default('0/0');
                $table->string('devices_communicating', 10)->default('0/0');
                $table->timestamp('last_com')->useCurrent();
                $table->boolean('camera')->default(false);
                $table->double('Avg_Irradiance_POA')->default(0);
                $table->double('Avg_Module_Temp')->default(0);
                $table->double('Measured_Energy')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('snapshot');
        Schema::dropIfExists('projects');
    }
};
