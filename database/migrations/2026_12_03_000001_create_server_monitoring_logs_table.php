<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('server_monitoring_logs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('ip', 45);
            $table->string('service', 150);
            $table->string('status', 20);
            $table->unsignedInteger('latency_ms')->default(0);
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->string('detail', 255)->nullable();
            $table->timestamp('checked_at')->index();
            $table->timestamps();

            $table->index(['name', 'checked_at']);
            $table->index(['status', 'checked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('server_monitoring_logs');
    }
};
