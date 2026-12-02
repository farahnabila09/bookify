<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUsersAndChartTest extends TestCase
{
    use RefreshDatabase;

    private function book(User $student, Facility $facility, string $status, string $start = '09:00'): void
    {
        Booking::create([
            'user_id' => $student->id,
            'facility_id' => $facility->id,
            'requester_name' => $student->name,
            'requester_email' => $student->email,
            'booking_date' => now()->addDays(rand(1, 60))->toDateString(),
            'start_time' => $start,
            'end_time' => date('H:i', strtotime($start) + 3600),
            'purpose' => 'Study group',
            'status' => $status,
        ]);
    }

    // ---------- Admin cannot book ----------

    public function test_admin_cannot_open_or_submit_the_booking_form(): void
    {
        $admin = User::factory()->admin()->create();
        $facility = Facility::factory()->create();

        $this->actingAs($admin)
            ->get(route('bookings.create', $facility))
            ->assertRedirect(route('admin.bookings'))
            ->assertSessionHasErrors('booking');

        $this->actingAs($admin)->post(route('bookings.store', $facility), [
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Study group',
        ])->assertRedirect(route('admin.bookings'));

        $this->actingAs($admin)->get(route('bookings.index'))->assertRedirect(route('admin.bookings'));

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_admin_sees_edit_button_instead_of_book_button(): void
    {
        $facility = Facility::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('facilities.show', $facility))
            ->assertOk()
            ->assertSee('Edit this facility')
            ->assertDontSee('Request a Booking');

        $this->actingAs(User::factory()->create())
            ->get(route('facilities.show', $facility))
            ->assertSee('Request a Booking')
            ->assertDontSee('Edit this facility');
    }

    // ---------- Users list ----------

    public function test_admin_sees_every_registered_email(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@bookify.com']);
        User::factory()->create(['email' => 'aina@siswa.upsi.edu.my']);
        User::factory()->create(['email' => 'badrul@siswa.upsi.edu.my']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('aina@siswa.upsi.edu.my')
            ->assertSee('badrul@siswa.upsi.edu.my')
            ->assertSee('admin@bookify.com')
            ->assertSee('Registered Users');
    }

    public function test_students_cannot_see_the_users_list(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_navigation_has_facilities_and_users(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.bookings'))
            ->assertSee(route('admin.facilities.index'))
            ->assertSee(route('admin.users.index'));
    }

    // ---------- Most booked chart ----------

    public function test_dashboard_chart_ranks_facilities_by_active_bookings(): void
    {
        $admin = User::factory()->admin()->create();
        $popular = Facility::factory()->create(['name' => 'Bilik Popular']);
        $quiet = Facility::factory()->create(['name' => 'Bilik Sunyi']);
        Facility::factory()->create(['name' => 'Bilik Kosong']);
        [$a, $b] = User::factory()->count(2)->create();

        $this->book($a, $popular, 'approved', '08:00');
        $this->book($b, $popular, 'pending', '10:00');
        $this->book($a, $popular, 'approved', '12:00');
        $this->book($a, $quiet, 'approved');
        $this->book($b, $quiet, 'rejected', '14:00'); // rejected bookings are not counted

        $response = $this->actingAs($admin)->get(route('admin.bookings'))->assertOk();

        $response->assertSee('Most booked facilities')
            ->assertSee('Most popular')
            ->assertSeeInOrder(['Bilik Popular', 'Bilik Sunyi', 'Bilik Kosong'])
            ->assertSee('Bilik Popular: 3 bookings (2 approved, 1 pending) by 2 students', false)
            ->assertSee('Bilik Sunyi: 1 bookings (1 approved, 0 pending) by 1 student', false);
    }

    public function test_dashboard_chart_has_an_empty_state(): void
    {
        Facility::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.bookings'))
            ->assertSee('No bookings yet');
    }
}
