<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class OneBookingPerTimeSlotTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        $this->travelTo(Carbon::parse('2027-03-01 08:00:00'));

        $this->student = User::factory()->create();
    }

    private function existingBooking(User $user, Facility $facility, string $status = 'pending'): Booking
    {
        return Booking::create([
            'user_id' => $user->id,
            'facility_id' => $facility->id,
            'requester_name' => $user->name,
            'requester_email' => $user->email,
            'booking_date' => '2027-03-04',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'purpose' => 'Practice',
            'status' => $status,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function bookingRequest(Facility $facility, array $overrides = []): TestResponse
    {
        return $this->actingAs($this->student)->post(route('bookings.store', $facility), [
            'booking_date' => '2027-03-04',
            'start_time' => '10:00',
            'end_time' => '12:00',
            'purpose' => 'Meeting',
            ...$overrides,
        ]);
    }

    public function test_student_cannot_book_another_facility_at_an_overlapping_time(): void
    {
        $squash = Facility::factory()->create(['name' => 'Gelanggang Squash 1']);
        $this->existingBooking($this->student, $squash);

        $this->bookingRequest(Facility::factory()->create())
            ->assertSessionHasErrors('booking_clash')
            ->assertSessionHas('booking_clash', fn (array $clash): bool => $clash['facility'] === 'Gelanggang Squash 1'
                && $clash['time'] === '9:00 AM – 11:00 AM');

        $this->assertSame(1, Booking::count());
    }

    public function test_clash_pop_up_shows_both_bookings_and_the_next_free_time(): void
    {
        $this->existingBooking($this->student, Facility::factory()->create(['name' => 'Gelanggang Squash 1']));
        $seminarRoom = Facility::factory()->create(['name' => 'Bilik Seminar 2']);

        $this->from(route('bookings.create', $seminarRoom))
            ->bookingRequest($seminarRoom)
            ->assertSessionHas('booking_clash', fn (array $clash): bool => $clash['new_time'] === '10:00 AM – 12:00 PM'
                && $clash['free_from'] === '11:00 AM'
                && $clash['overlap'] == ['left' => 40, 'width' => 20]);

        $this->followRedirects($this->from(route('bookings.create', $seminarRoom))->bookingRequest($seminarRoom))
            ->assertOk()
            ->assertSee('id="clashModal"', false)
            ->assertSee('Time clash')
            ->assertSee('Gelanggang Squash 1')
            ->assertSee('Bilik Seminar 2')
            ->assertSee('9:00 AM – 11:00 AM')
            ->assertSee('Change my time')
            ->assertDontSee('Please check your information:');
    }

    public function test_free_time_tip_skips_the_students_next_booking(): void
    {
        $this->existingBooking($this->student, Facility::factory()->create());
        Booking::create([
            'user_id' => $this->student->id,
            'facility_id' => Facility::factory()->create()->id,
            'requester_name' => $this->student->name,
            'requester_email' => $this->student->email,
            'booking_date' => '2027-03-04',
            'start_time' => '11:00',
            'end_time' => '12:00',
            'purpose' => 'Class',
            'status' => 'approved',
        ]);

        $this->bookingRequest(Facility::factory()->create(), ['start_time' => '09:00', 'end_time' => '10:00'])
            ->assertSessionHas('booking_clash', fn (array $clash): bool => $clash['free_from'] === '12:00 PM');
    }

    public function test_an_approved_booking_also_blocks_the_same_time(): void
    {
        $this->existingBooking($this->student, Facility::factory()->create(), 'approved');

        $this->bookingRequest(Facility::factory()->create())->assertSessionHasErrors('booking_clash');

        $this->assertSame(1, Booking::count());
    }

    public function test_student_can_book_back_to_back_or_on_another_day(): void
    {
        $this->existingBooking($this->student, Facility::factory()->create());
        $other = Facility::factory()->create();

        $this->bookingRequest($other, ['start_time' => '11:00', 'end_time' => '12:00'])
            ->assertSessionHasNoErrors();
        $this->bookingRequest($other, ['booking_date' => '2027-03-05'])
            ->assertSessionHasNoErrors();

        $this->assertSame(3, Booking::count());
    }

    public function test_cancelled_or_rejected_bookings_do_not_block_the_time(): void
    {
        $this->existingBooking($this->student, Facility::factory()->create(), 'cancelled');
        $this->existingBooking($this->student, Facility::factory()->create(), 'rejected');

        $this->bookingRequest(Facility::factory()->create())->assertSessionHasNoErrors();

        $this->assertSame(3, Booking::count());
    }

    public function test_another_students_booking_does_not_block_this_student(): void
    {
        $this->existingBooking(User::factory()->create(), Facility::factory()->create());

        $this->bookingRequest(Facility::factory()->create())->assertSessionHasNoErrors();

        $this->assertSame(2, Booking::count());
    }
}
