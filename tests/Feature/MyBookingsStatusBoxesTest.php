<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyBookingsStatusBoxesTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_boxes_are_filter_buttons_and_the_old_chips_are_gone(): void
    {
        $student = User::factory()->create();
        Booking::create([
            'user_id' => $student->id,
            'facility_id' => Facility::factory()->create()->id,
            'requester_name' => $student->name,
            'requester_email' => $student->email,
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Study group',
            'status' => 'pending',
        ]);

        $this->actingAs($student)->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('class="page-hero photo-hero"', false)
            ->assertSee('data-filter="all"', false)
            ->assertSee('data-heading="Pending requests"', false)
            ->assertSee('aria-pressed="true"', false)
            ->assertDontSee('class="chip', false)
            ->assertDontSee('All (1)');
    }

    public function test_boxes_are_disabled_when_there_are_no_bookings(): void
    {
        $this->actingAs(User::factory()->create())->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('No booking requests yet')
            ->assertSee('disabled', false);
    }
}
