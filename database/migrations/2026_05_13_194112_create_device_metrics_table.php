<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->timestamp('measured_at');
            $table->decimal('cpu_percent', 5, 2)->nullable();
            $table->decimal('memory_percent', 5, 2)->nullable();
            $table->decimal('disk_percent', 5, 2)->nullable();
            $table->decimal('latency_ms', 10, 2)->nullable();
            $table->decimal('traffic_in_mbps', 15, 2)->nullable();
            $table->decimal('traffic_out_mbps', 15, 2)->nullable();
            $table->decimal('packet_loss_percent', 5, 2)->nullable();
            $table->bigInteger('uptime_seconds')->nullable();
            $table->decimal('temperature_celsius', 5, 2)->nullable();
            $table->integer('active_sessions')->nullable();
            $table->timestamps();
            
            $table->index('measured_at');
            $table->index(['device_id', 'measured_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_metrics');
    }
};