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
        if (! Schema::hasTable('monthly_budget')) {
            Schema::create('monthly_budget', function (Blueprint $table): void {
                $table->integer('project_id');
                $table->integer('year');
                $table->tinyInteger('month');
                $table->double('budget')->default(0);
                $table->double('insolation')->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_budget');
    }
};
