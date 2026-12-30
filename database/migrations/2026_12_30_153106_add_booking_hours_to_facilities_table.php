<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hours students can book a facility, as whole hours (8 = 8:00 AM, 18 = 6:00 PM),
     * and whether 1:00 – 2:00 PM is kept free for lunch.
     * Existing facilities keep today's hours: 8:00 AM – 6:00 PM with a lunch break.
     */
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->unsignedTinyInteger('booking_opens_hour')->default(8)->after('closed_weekdays');
            $table->unsignedTinyInteger('booking_closes_hour')->default(18)->after('booking_opens_hour');
            $table->boolean('has_lunch_break')->default(true)->after('booking_closes_hour');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn(['booking_opens_hour', 'booking_closes_hour', 'has_lunch_break']);
        });
    }
};
