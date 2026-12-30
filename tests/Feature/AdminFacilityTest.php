<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Notifications\BookingCancelledFacilityRemoved;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFacilityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->admin()->create();
    }

    /**
     * @return array<string, mixed>
     */
    private function form(array $overrides = []): array
    {
        return [
            'name' => 'Bilik Seminar C',
            'category' => 'Seminar Room',
            'location' => 'Kampus Sultan Azlan Shah',
            'campus' => 'KSAS',
            'setting' => 'indoor',
            'requires_booking' => '1',
            'capacity' => 50,
            'description' => 'Bilik seminar baru.',
            'is_available' => '1',
            ...$overrides,
        ];
    }

    private function bookingFor(Facility $facility, string $start = '09:00', string $end = '10:00', string $status = 'pending', int $daysAhead = 2): Booking
    {
        $student = User::factory()->create();

        return Booking::create([
            'user_id' => $student->id,
            'facility_id' => $facility->id,
            'requester_name' => $student->name,
            'requester_email' => $student->email,
            'booking_date' => now()->addDays($daysAhead)->toDateString(),
            'start_time' => $start,
            'end_time' => $end,
            'purpose' => 'Study group',
            'status' => $status,
        ]);
    }

    // ---------- Access ----------

    public function test_students_cannot_manage_facilities(): void
    {
        $student = User::factory()->create();
        $facility = Facility::factory()->create();

        $this->actingAs($student)->get(route('admin.facilities.index'))->assertForbidden();
        $this->actingAs($student)->post(route('admin.facilities.store'), $this->form())->assertForbidden();
        $this->actingAs($student)->delete(route('admin.facilities.destroy', $facility))->assertForbidden();

        $this->assertNotSoftDeleted($facility);
    }

    // ---------- Create / read ----------

    public function test_admin_sees_facility_list(): void
    {
        Facility::factory()->create(['name' => 'Bilik Kuliah B']);

        $this->actingAs($this->admin)
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSee('Bilik Kuliah B')
            ->assertSee('Add facility');
    }

    public function test_admin_can_add_a_facility_with_a_photo(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form(['image' => UploadedFile::fake()->image('room.jpg', 800, 600)]))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $facility = Facility::where('name', 'Bilik Seminar C')->firstOrFail();
        $this->assertTrue($facility->is_available);
        $this->assertSame(50, $facility->capacity);
        $this->assertNotNull($facility->image);
        Storage::disk('public')->assertExists($facility->image);
    }

    public function test_new_facility_and_photo_appear_for_students(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form(['image' => UploadedFile::fake()->image('room.jpg')]));

        $facility = Facility::where('name', 'Bilik Seminar C')->firstOrFail();

        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertSee('Bilik Seminar C')
            ->assertSee($facility->image_url);
    }

    public function test_facility_validation(): void
    {
        Facility::factory()->create(['name' => 'Bilik Seminar C']);

        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form([
                'location' => '',
                'capacity' => 0,
                'image' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors(['name', 'location', 'capacity', 'image']);

        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form([
                'name' => 'Another room',
                'image' => UploadedFile::fake()->image('huge.jpg')->size(3000),
            ]))
            ->assertSessionHasErrors('image');
    }

    // ---------- Update ----------

    public function test_admin_can_edit_a_facility_and_make_it_unavailable(): void
    {
        $facility = Facility::factory()->create(['name' => 'Bilik Lama']);

        $this->actingAs($this->admin)->get(route('admin.facilities.edit', $facility))->assertOk()->assertSee('Bilik Lama');

        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $facility), $this->form(['name' => 'Bilik Baru', 'is_available' => '0']))
            ->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertSame('Bilik Baru', $facility->name);
        $this->assertFalse($facility->is_available);
    }

    public function test_keeping_the_same_name_when_editing_is_allowed(): void
    {
        $facility = Facility::factory()->create(['name' => 'Bilik Seminar C']);

        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $facility), $this->form())
            ->assertSessionHasNoErrors();
    }

    public function test_replacing_and_removing_the_photo_deletes_the_old_file(): void
    {
        $old = UploadedFile::fake()->image('old.jpg')->store('facilities', 'public');
        $facility = Facility::factory()->create(['image' => $old]);

        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $facility), $this->form(['image' => UploadedFile::fake()->image('new.jpg')]));

        Storage::disk('public')->assertMissing($old);
        $new = $facility->fresh()->image;
        Storage::disk('public')->assertExists($new);

        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $facility), $this->form(['remove_image' => '1']));

        Storage::disk('public')->assertMissing($new);
        $this->assertNull($facility->fresh()->image);
    }

    // ---------- Delete ----------

    public function test_facility_without_bookings_can_be_deleted_and_disappears_for_students(): void
    {
        $facility = Facility::factory()->create(['name' => 'Bilik Hilang']);

        $this->actingAs($this->admin)->get(route('admin.facilities.delete', $facility))->assertOk()->assertSee('No upcoming bookings');

        $this->actingAs($this->admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertSoftDeleted($facility);

        // A student has their own session, so the admin's flash message is not carried over
        $this->flushSession();
        $student = User::factory()->create();
        $this->actingAs($student)->get(route('home'))->assertDontSee('Bilik Hilang');
        $this->actingAs($student)->get(route('facilities.show', $facility))->assertNotFound();
    }

    public function test_delete_page_suggests_the_closest_free_room_first(): void
    {
        $facility = Facility::factory()->create(['name' => 'Bilik Dipadam', 'category' => 'Seminar Room', 'capacity' => 40]);
        $booking = $this->bookingFor($facility, '09:00', '11:00');

        Facility::factory()->create(['name' => 'Gelanggang', 'category' => 'Sports Facility', 'capacity' => 40]);
        Facility::factory()->create(['name' => 'Seminar Kecil', 'category' => 'Seminar Room', 'capacity' => 10]);
        $best = Facility::factory()->create(['name' => 'Seminar Setara', 'category' => 'Seminar Room', 'capacity' => 45]);
        $busy = Facility::factory()->create(['name' => 'Seminar Sibuk', 'category' => 'Seminar Room', 'capacity' => 40]);
        Facility::factory()->unavailable()->create(['name' => 'Seminar Tutup', 'category' => 'Seminar Room', 'capacity' => 40]);
        $this->bookingFor($busy, '10:00', '12:00', 'approved');

        $suggestions = $facility->alternativesFor($booking);

        $this->assertSame('Seminar Setara', $suggestions->first()->name);
        $this->assertNotContains('Seminar Sibuk', $suggestions->pluck('name'));
        $this->assertNotContains('Seminar Tutup', $suggestions->pluck('name'));

        $this->actingAs($this->admin)
            ->get(route('admin.facilities.delete', $facility))
            ->assertOk()
            ->assertSee('Rooms we will suggest to the student')
            ->assertSee('Seminar Setara')
            ->assertSee('Cancel bookings, email students &amp; delete', false)
            ->assertDontSee('Seminar Sibuk');
    }

    public function test_deleting_cancels_upcoming_bookings_and_emails_rooms_without_moving_them(): void
    {
        Notification::fake();

        $facility = Facility::factory()->create(['category' => 'Seminar Room']);
        $other = Facility::factory()->create(['name' => 'Seminar Ganti', 'category' => 'Seminar Room']);
        $pending = $this->bookingFor($facility, '09:00', '10:00');
        $approved = $this->bookingFor($facility, '11:00', '12:00', 'approved');
        $past = $this->bookingFor($facility, '09:00', '10:00', 'approved', -3);

        $this->actingAs($this->admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted($facility);

        foreach ([$pending, $approved] as $booking) {
            $booking->refresh();
            $this->assertSame('cancelled', $booking->status);
            $this->assertSame($facility->id, $booking->facility_id, 'The booking is not moved to another room');
            $this->assertTrue($booking->wasCancelledForFacilityRemoval());

            Notification::assertSentTo(
                $booking->user,
                BookingCancelledFacilityRemoved::class,
                fn (BookingCancelledFacilityRemoved $notification) => $notification->suggestions->pluck('id')->all() === [$other->id],
            );
        }

        // Past booking history stays with the deleted facility and still shows its name
        $this->assertSame('approved', $past->fresh()->status);
        $this->assertSame($facility->name, $past->fresh()->facility->name);
        Notification::assertNotSentTo($past->user, BookingCancelledFacilityRemoved::class);
    }

    public function test_the_email_links_to_the_booking_form_with_the_same_date_and_time(): void
    {
        $facility = Facility::factory()->create();
        $other = Facility::factory()->create(['name' => 'Seminar Ganti']);
        $booking = $this->bookingFor($facility, '09:00', '11:00');

        $mail = (new BookingCancelledFacilityRemoved($booking, collect([$other])))->toMail($booking->user);
        $text = implode("\n", $mail->introLines);
        $link = route('bookings.create', ['facility' => $other, 'date' => $booking->booking_date->toDateString(), 'start' => '09:00', 'end' => '11:00']);

        $this->assertSame('Your booking was cancelled: facility no longer available', $mail->subject);
        $this->assertStringContainsString('Seminar Ganti', $text);
        $this->assertStringContainsString($link, $text);

        $this->actingAs($booking->user)
            ->get($link)
            ->assertOk()
            ->assertSee('value="'.$booking->booking_date->toDateString().'"', false)
            ->assertSee('value="09:00"'."\n".'                                    selected', false)
            ->assertSee('value="11:00"'."\n".'                                    selected', false);
    }

    public function test_suggested_rooms_must_be_open_at_that_time(): void
    {
        $facility = Facility::factory()->create();
        $booking = $this->bookingFor($facility, '16:00', '18:00');
        $weekday = $booking->booking_date->isoWeekday();

        Facility::factory()->create(['name' => 'Tutup Awal', 'booking_closes_hour' => 17]);
        Facility::factory()->create(['name' => 'Tutup Hari Itu', 'closed_weekdays' => [$weekday]]);
        $open = Facility::factory()->create(['name' => 'Buka Lewat', 'booking_closes_hour' => 22]);

        $this->assertSame([$open->id], $facility->alternativesFor($booking)->pluck('id')->all());
    }

    public function test_my_bookings_says_the_facility_was_removed(): void
    {
        Notification::fake();

        $facility = Facility::factory()->create();
        $booking = $this->bookingFor($facility);

        $this->actingAs($this->admin)->delete(route('admin.facilities.destroy', $facility));

        $this->actingAs($booking->user)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Cancelled – facility no longer available.')
            ->assertDontSee('Cancelled by you');
    }
}
