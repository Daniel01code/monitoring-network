<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('network_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_device_id')->constrained('devices')->cascadeOnDelete();
            $table->foreignId('destination_device_id')->constrained('devices')->cascadeOnDelete();
            $table->string('link_type', 50);
            $table->integer('bandwidth_mbps');
            $table->enum('status', ['up', 'down', 'degraded'])->default('up');
            $table->timestamp('last_status_change_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('status');
            $table->unique(['source_device_id', 'destination_device_id'], 'unique_link');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('network_links');
    }
};