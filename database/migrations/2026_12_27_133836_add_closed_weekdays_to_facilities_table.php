<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Days of the week a facility is closed every week, as ISO numbers (1 = Monday … 7 = Sunday).
     */
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->json('closed_weekdays')->nullable()->after('closes_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn('closed_weekdays');
        });
    }
};
