<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ── Training Record ───────────────────────────────────────────
            $table->string('training_type')->nullable();            // e.g. BLS, Fire Safety
            $table->date('training_completed_at')->nullable();      // Date completed
            $table->date('training_expires_at')->nullable();        // Expiry date

            // ── Professional Registration (DHA / GDC / NMC etc.) ─────────
            $table->string('registration_body')->nullable();        // e.g. DHA, GDC, NMC
            $table->string('registration_number')->nullable();      // Registration number
            $table->date('registration_expires_at')->nullable();    // Expiry date
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'training_type',
                'training_completed_at',
                'training_expires_at',
                'registration_body',
                'registration_number',
                'registration_expires_at',
            ]);
        });
    }
};
