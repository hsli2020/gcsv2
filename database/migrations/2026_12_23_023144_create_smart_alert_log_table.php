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
        if (! Schema::hasTable('smart_alert_log')) {
            Schema::create('smart_alert_log', function (Blueprint $table): void {
                $table->increments('id');
                $table->timestamp('time')->useCurrent();
                $table->integer('project_id')->default(0);
                $table->string('project_name', 40)->default('');
                $table->string('devtype', 20)->default('');
                $table->string('devcode', 20)->default('');
                $table->string('alert', 20)->default('');
                $table->string('message', 80)->default('');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('smart_alert_log');
    }
};
