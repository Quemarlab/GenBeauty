<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('password')->nullable()->change();          // Google-only accounts have no password
            $t->string('phone', 40)->nullable()->after('email');
            $t->string('google_id')->nullable()->unique()->after('phone');
            $t->string('avatar')->nullable()->after('google_id');
            $t->timestamp('consent_at')->nullable();                // accepted Privacy Policy & Terms
        });

        // Proof of consent for every place we collect personal data (privacy law: be able to show when/what).
        foreach (['bookings', 'enquiries', 'subscribers'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->timestamp('consent_at')->nullable();
                $t->string('consent_version', 20)->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['bookings', 'enquiries', 'subscribers'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn(['consent_at', 'consent_version']));
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['phone', 'google_id', 'avatar', 'consent_at']));
    }
};
