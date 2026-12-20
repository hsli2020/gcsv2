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
        if (! Schema::hasTable('project_locations')) {
            Schema::create('project_locations', function (Blueprint $table): void {
                $table->increments('id');
                $table->string('name', 40)->nullable();
                $table->string('type', 40)->nullable();
                $table->string('address1', 60)->nullable();
                $table->string('address2', 60)->nullable();
                $table->float('lat')->nullable();
                $table->float('lng')->nullable();
                $table->boolean('active')->default(false);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_locations');
    }
};
