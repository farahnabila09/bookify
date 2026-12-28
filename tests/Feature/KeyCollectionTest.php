<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Notifications\BookingStatusUpdated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class KeyCollectionTest extends TestCase
{
    use RefreshDatabase;

    private const KEY_NOTE = 'Pejabat Pengurusan Kompleks Sukan, front counter. Show your student card.';

    private User $admin;

    private User $student;

    private Facility $facility;

    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();

        $this->admin = User::factory()->admin()->create();
        $this->student = User::factory()->create();
        $this->facility = Facility::factory()->create([
            'name' => 'Gelanggang Badminton A3',
            'key_collection' => self::KEY_NOTE,
        ]);
        $this->booking = Booking::create([
            'user_id' => $this->student->id,
            'facility_id' => $this->facility->id,
            'requester_name' => $this->student->name,
            'requester_email' => $this->student->email,
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'purpose' => 'Practice',
            'status' => 'pending',
        ]);
    }

    public function test_approve_pop_up_is_filled_from_the_facility(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.bookings'))
            ->assertOk()
            ->assertSee('data-key-default="'.e(self::KEY_NOTE).'"', false)
            ->assertSee('Where to collect the key');
    }

    public function test_admin_approves_with_a_key_note(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $this->booking), [
                'status' => 'approved',
                'key_collection' => '  Kaunter Kompleks Sukan, from 8:00 AM  ',
            ])
            ->assertSessionHasNoErrors();

        $booking = $this->booking->fresh();
        $this->assertSame('approved', $booking->status);
        $this->assertSame('Kaunter Kompleks Sukan, from 8:00 AM', $booking->key_collection);

        Notification::assertSentTo($this->student, BookingStatusUpdated::class, function (BookingStatusUpdated $notification): bool {
            $lines = implode("\n", $notification->toMail($this->student)->introLines);

            return str_contains($lines, 'Collect the key: Kaunter Kompleks Sukan, from 8:00 AM');
        });
    }

    public function test_key_note_is_optional_and_never_kept_on_a_rejection(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $this->booking), [
                'status' => 'rejected',
                'rejection_reason' => 'Other',
                'rejection_note' => 'Closed for repairs.',
                'key_collection' => 'Should not be saved',
            ])
            ->assertSessionHasNoErrors();

        $this->assertNull($this->booking->fresh()->key_collection);
    }

    public function test_key_note_may_not_be_too_long(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $this->booking), [
                'status' => 'approved',
                'key_collection' => str_repeat('a', 501),
            ])
            ->assertSessionHasErrors('key_collection');

        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_student_sees_the_key_note_in_my_bookings_and_on_the_proof(): void
    {
        $this->booking->update(['status' => 'approved', 'key_collection' => self::KEY_NOTE]);

        $this->actingAs($this->student)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Collect the key')
            ->assertSee(self::KEY_NOTE);

        $this->actingAs($this->student)
            ->get(route('bookings.proof', $this->booking))
            ->assertOk()
            ->assertSee(self::KEY_NOTE);
    }

    public function test_no_key_box_when_the_admin_left_it_empty(): void
    {
        $this->booking->update(['status' => 'approved', 'key_collection' => null]);

        $this->actingAs($this->student)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertDontSee('class="key-note"', false);
    }

    public function test_admin_saves_the_key_place_on_the_facility(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $this->facility), [
                'name' => 'Gelanggang Badminton A3',
                'category' => 'Sports Facility',
                'location' => 'Kompleks Sukan',
                'campus' => 'KSAS',
                'setting' => 'indoor',
                'requires_booking' => '1',
                'capacity' => 20,
                'description' => 'Badminton court.',
                'key_collection' => 'Pejabat Kompleks Sukan',
                'is_available' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('Pejabat Kompleks Sukan', $this->facility->fresh()->key_collection);
    }
}
