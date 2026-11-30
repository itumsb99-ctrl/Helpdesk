<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();

            $table->string('device_name', 150);
            $table->string('operating_system', 100)->nullable();
            $table->string('category', 100)->nullable();
            $table->string('department', 150)->nullable();
            $table->string('floor', 50)->nullable();
            $table->string('location', 255)->nullable();
            $table->string('brand', 100)->nullable();
            $table->string('processor', 150)->nullable();
            $table->string('ram', 50)->nullable();
            $table->string('storage', 100)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('asset_condition', 50)->nullable();
            $table->text('notes')->nullable();
            $table->text('recommendation')->nullable();
            $table->string('replacement_plan', 50)->nullable();
            $table->decimal('estimated_cost', 15, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
