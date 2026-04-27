<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('task_templates', function (Blueprint $table) {
            $table->string('priority')->default('medium')->after('is_mandatory'); // low, medium, high
            $table->json('checklist_steps')->nullable()->after('priority');       // JSON array of step strings
            $table->string('evidence_required')->nullable()->after('checklist_steps'); // e.g. "Photo, Checklist"
        });

        Schema::table('daily_tasks', function (Blueprint $table) {
            $table->json('checklist_progress')->nullable()->after('photo_proof_path'); // JSON array of booleans
            $table->time('start_time')->nullable()->after('checklist_progress');
            $table->time('end_time')->nullable()->after('start_time');
            $table->text('materials_used')->nullable()->after('end_time');
            $table->text('notes')->nullable()->after('materials_used');
            $table->json('photo_paths')->nullable()->after('notes'); // multiple photos
        });
    }

    public function down(): void
    {
        Schema::table('task_templates', function (Blueprint $table) {
            $table->dropColumn(['priority', 'checklist_steps', 'evidence_required']);
        });

        Schema::table('daily_tasks', function (Blueprint $table) {
            $table->dropColumn(['checklist_progress', 'start_time', 'end_time', 'materials_used', 'notes', 'photo_paths']);
        });
    }
};
