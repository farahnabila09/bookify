<?php

namespace App\Console\Commands;

use App\Services\PendingBookingProcessor;
use Illuminate\Console\Command;

class ProcessPendingBookings extends Command
{
    /**
     * @var string
     */
    protected $signature = 'bookings:process-pending';

    /**
     * @var string
     */
    protected $description = 'Expire booking requests past their decision deadline and remind admins about pending ones';

    /**
     * Runs every 5 minutes from the scheduler (routes/console.php).
     */
    public function handle(PendingBookingProcessor $processor): int
    {
        $result = $processor->run();

        $this->info(sprintf(
            'Expired: %d · Reminders sent: %d · Urgent reminders sent: %d',
            $result['expired'],
            $result['reminders'],
            $result['urgent_reminders'],
        ));

        return self::SUCCESS;
    }
}
