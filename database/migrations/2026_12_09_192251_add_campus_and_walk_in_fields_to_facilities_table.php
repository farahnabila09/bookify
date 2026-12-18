<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the UPSI campus, indoor/outdoor, and walk-in (no booking) details to facilities.
     */
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->string('campus', 10)->default('KSAS')->after('location');
            $table->string('setting', 10)->nullable()->after('campus');
            $table->boolean('requires_booking')->default(true)->after('setting');
            $table->time('opens_at')->nullable()->after('requires_booking');
            $table->time('closes_at')->nullable()->after('opens_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn(['campus', 'setting', 'requires_booking', 'opens_at', 'closes_at']);
        });
    }
};
