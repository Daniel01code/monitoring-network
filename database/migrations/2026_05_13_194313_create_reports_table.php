<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->enum('type', ['daily', 'weekly', 'monthly', 'custom']);
            $table->timestamp('period_start');
            $table->timestamp('period_end');
            $table->string('file_path', 500);
            $table->enum('format', ['pdf', 'csv']);
            $table->integer('alerts_count')->default(0);
            $table->decimal('global_availability', 5, 2)->nullable();
            $table->foreignId('generated_by')->constrained('users');
            $table->timestamps();            
            $table->index('created_at');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};