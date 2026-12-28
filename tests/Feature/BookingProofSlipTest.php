<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BookingProofSlipTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    private Facility $facility;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2027-03-01 08:00:00'));

        $this->student = User::factory()->create(['name' => 'Aina Sofea']);
        $this->facility = Facility::create([
            'name' => 'Gelanggang Bola Jaring',
            'category' => 'Sports',
            'location' => 'Kompleks Sukan',
            'capacity' => 20,
            'is_available' => true,
        ]);
    }

    private function bookingFor(User $owner, string $status): Booking
    {
        return Booking::create([
            'user_id' => $owner->id,
            'facility_id' => $this->facility->id,
            'requester_name' => $owner->name,
            'requester_email' => $owner->email,
            'booking_date' => '2027-03-05',
            'start_time' => '14:00',
            'end_time' => '16:00',
            'purpose' => 'Sports practice',
            'status' => $status,
        ]);
    }

    public function test_owner_sees_the_proof_slip_of_an_approved_booking(): void
    {
        $booking = $this->bookingFor($this->student, 'approved');

        $this->actingAs($this->student)
            ->get(route('bookings.proof', $booking))
            ->assertOk()
            ->assertSee($booking->reference())
            ->assertSee('Approved')
            ->assertSee('Gelanggang Bola Jaring')
            ->assertSee('Friday, 5 March 2027')
            ->assertSee('2:00 PM – 4:00 PM')
            ->assertSee('Aina Sofea')
            ->assertSee('Download PDF');
    }

    public function test_reference_number_is_padded_from_the_booking_id(): void
    {
        $booking = $this->bookingFor($this->student, 'approved');

        $this->assertSame('BKF-'.str_pad((string) $booking->id, 6, '0', STR_PAD_LEFT), $booking->reference());
    }

    public function test_bookings_that_are_not_approved_have_no_proof_slip(): void
    {
        foreach (['pending', 'rejected', 'expired', 'cancelled'] as $status) {
            $booking = $this->bookingFor($this->student, $status);

            $this->actingAs($this->student)
                ->get(route('bookings.proof', $booking))
                ->assertNotFound();
        }
    }

    public function test_another_student_cannot_open_the_proof_slip(): void
    {
        $booking = $this->bookingFor($this->student, 'approved');

        $this->actingAs(User::factory()->create())
            ->get(route('bookings.proof', $booking))
            ->assertForbidden();
    }

    public function test_guest_is_sent_to_login(): void
    {
        $booking = $this->bookingFor($this->student, 'approved');

        $this->get(route('bookings.proof', $booking))
            ->assertRedirect(route('login'));
    }

    public function test_my_bookings_shows_the_proof_button_only_for_approved_bookings(): void
    {
        $approved = $this->bookingFor($this->student, 'approved');
        $pending = $this->bookingFor($this->student, 'pending');

        $this->actingAs($this->student)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee(route('bookings.proof', $approved))
            ->assertDontSee(route('bookings.proof', $pending));
    }
}
