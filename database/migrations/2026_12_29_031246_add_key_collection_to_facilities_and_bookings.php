<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Where students collect the key: a default per facility, and the note
     * the admin confirms for each approved booking.
     */
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->string('key_collection', 500)->nullable()->after('description');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->string('key_collection', 500)->nullable()->after('rejection_note');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn('key_collection');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('key_collection');
        });
    }
};
