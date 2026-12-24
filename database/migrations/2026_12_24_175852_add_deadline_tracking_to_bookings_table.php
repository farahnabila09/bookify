<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Track admin reminders, expiry and cancellation of booking requests.
     *
     * Pending requests that are already past their decision deadline when this runs
     * (the earlier of 24 hours after submission or the booking start time) are marked
     * as expired quietly: no email is sent and the record is kept.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('reminder_sent_at')->nullable()->after('status');
            $table->timestamp('urgent_reminder_sent_at')->nullable()->after('reminder_sent_at');
            $table->timestamp('expired_at')->nullable()->after('urgent_reminder_sent_at');
            $table->timestamp('cancelled_at')->nullable()->after('expired_at');
        });

        $now = now();

        DB::table('bookings')
            ->where('status', 'pending')
            ->orderBy('id')
            ->get(['id', 'booking_date', 'start_time', 'created_at'])
            ->each(function (object $booking) use ($now) {
                $startsAt = Carbon::parse(substr((string) $booking->booking_date, 0, 10).' '.$booking->start_time);
                $deadline = Carbon::parse($booking->created_at)->addHours(24)->min($startsAt);

                if ($deadline->lte($now)) {
                    DB::table('bookings')->where('id', $booking->id)->update([
                        'status' => 'expired',
                        'expired_at' => $deadline,
                    ]);
                }
            });
    }

    /**
     * Reverse the migrations. Expired and cancelled requests go back to the statuses
     * the old system knew: expired ones become pending again, cancelled ones stay cancelled.
     */
    public function down(): void
    {
        DB::table('bookings')->where('status', 'expired')->update(['status' => 'pending']);

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['reminder_sent_at', 'urgent_reminder_sent_at', 'expired_at', 'cancelled_at']);
        });
    }
};
