<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('type', 50);
            $table->string('ip_address', 45)->unique();
            $table->string('location', 200)->nullable();
            $table->string('vendor', 100)->nullable();
            $table->string('firmware_version', 50)->nullable();
            $table->string('snmp_community', 100)->nullable();
            $table->string('snmp_version', 5)->default('2c');
            $table->integer('snmp_port')->default(161);
            $table->enum('status', ['online', 'offline', 'warning', 'maintenance'])->default('offline');
            $table->boolean('is_critical')->default(false);
            $table->date('installation_date')->nullable();
            $table->timestamp('last_maintenance_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('status');
            $table->index('type');
            $table->index('ip_address');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};