<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('title');                                          // Short title
            $table->enum('type', ['incident', 'near_miss', 'issue'])
                  ->default('incident');                                      // Type of report
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])
                  ->default('medium');                                        // Severity level
            $table->text('description');                                      // Full details
            $table->foreignId('surgery_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();                                           // Which surgery
            $table->foreignId('reported_by')
                  ->constrained('users')
                  ->cascadeOnDelete();                                        // Who reported
            $table->enum('status', ['open', 'under_review', 'resolved'])
                  ->default('open');                                          // Current status
            $table->text('manager_notes')->nullable();                        // Manager response
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
