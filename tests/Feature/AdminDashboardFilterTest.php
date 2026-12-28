<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardFilterTest extends TestCase
{
    use RefreshDatabase;

    private function book(User $student, string $status): Booking
    {
        return Booking::create([
            'user_id' => $student->id,
            'facility_id' => Facility::factory()->create()->id,
            'requester_name' => $student->name,
            'requester_email' => $student->email,
            'booking_date' => now()->addDays(5)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Study group',
            'status' => $status,
        ]);
    }

    public function test_status_boxes_are_buttons_that_filter_the_list(): void
    {
        $student = User::factory()->create();
        $this->book($student, 'approved');
        $this->book($student, 'rejected');

        $html = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.bookings'))
            ->assertOk()
            ->assertSee('aria-label="Filter bookings by status"', false)
            ->assertSee('data-status="approved"', false)
            ->assertSee('data-status="rejected"', false)
            ->assertSee('id="bookingCount" data-total="2"', false)
            ->getContent();

        foreach (['all', 'pending', 'approved', 'rejected', 'expired', 'cancelled'] as $status) {
            $this->assertStringContainsString('data-filter="'.$status.'"', $html);
        }

        $this->assertMatchesRegularExpression('/class="stat-card is-active"\s+data-filter="all"/', $html);
        $this->assertMatchesRegularExpression('/data-filter="all"\s+data-label="Total Bookings"\s+aria-pressed="true"/', $html);
        $this->assertMatchesRegularExpression('/data-filter="approved"\s+data-label="Approved"\s+aria-pressed="false"/', $html);
    }
}
