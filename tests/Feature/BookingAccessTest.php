<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAccessTest extends TestCase
{
    use RefreshDatabase;

    private function makeFacility(): Facility
    {
        return Facility::create([
            'name' => 'Bilik Seminar A',
            'category' => 'Seminar Room',
            'location' => 'Kampus UPSI',
            'capacity' => 40,
            'is_available' => true,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function bookingForm(): array
    {
        return [
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Study group',
        ];
    }

    public function test_guest_is_redirected_to_login_for_student_pages(): void
    {
        $facility = $this->makeFacility();

        $this->get(route('bookings.index'))->assertRedirect(route('login'));
        $this->get(route('bookings.create', $facility))->assertRedirect(route('login'));
        $this->post(route('bookings.store', $facility), $this->bookingForm())->assertRedirect(route('login'));

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_is_linked_to_the_logged_in_student(): void
    {
        $student = User::factory()->create();
        $facility = $this->makeFacility();

        $this->actingAs($student)
            ->post(route('bookings.store', $facility), $this->bookingForm())
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('bookings', [
            'user_id' => $student->id,
            'requester_name' => $student->name,
            'requester_email' => $student->email,
            'status' => 'pending',
        ]);
    }

    public function test_student_only_sees_their_own_bookings(): void
    {
        $facility = $this->makeFacility();
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        $alice->bookings()->create([...$this->bookingForm(), 'facility_id' => $facility->id, 'requester_name' => $alice->name, 'requester_email' => $alice->email, 'purpose' => 'Alice purpose']);
        $bob->bookings()->create([...$this->bookingForm(), 'facility_id' => $facility->id, 'requester_name' => $bob->name, 'requester_email' => $bob->email, 'purpose' => 'Bob purpose']);

        $this->actingAs($alice)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Alice purpose')
            ->assertDontSee('Bob purpose');
    }

    public function test_student_cannot_access_admin_pages(): void
    {
        $student = User::factory()->create();
        $facility = $this->makeFacility();
        $booking = $student->bookings()->create([...$this->bookingForm(), 'facility_id' => $facility->id, 'requester_name' => 'x', 'requester_email' => 'x@example.com']);

        $this->actingAs($student)->get(route('admin.bookings'))->assertForbidden();
        $this->actingAs($student)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved'])
            ->assertForbidden();

        $this->assertSame('pending', $booking->fresh()->status);
    }

    public function test_guest_is_redirected_to_login_for_admin_pages(): void
    {
        $this->get(route('admin.bookings'))->assertRedirect(route('login'));
    }

    public function test_admin_can_view_and_approve_bookings(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create();
        $facility = $this->makeFacility();
        $booking = $student->bookings()->create([...$this->bookingForm(), 'facility_id' => $facility->id, 'requester_name' => 'x', 'requester_email' => 'x@example.com']);

        $this->actingAs($admin)->get(route('admin.bookings'))->assertOk();
        $this->actingAs($admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved'])
            ->assertRedirect(route('admin.bookings'));

        $this->assertSame('approved', $booking->fresh()->status);
    }
}
