<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUsersAndChartTest extends TestCase
{
    use RefreshDatabase;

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
            'booking_date' => now()->addDays(3)->toDateString(),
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

    public function test_admin_navigation_has_facilities_and_one_statistics_and_users_link(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.bookings'))
            ->assertSee(route('admin.facilities.index'))
            ->assertSee('href="'.route('admin.statistics').'">Statistics &amp; Users</a>', false)
            ->assertDontSee('>Users</a>', false);
    }

    public function test_statistics_and_users_share_one_page_with_two_tabs(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['email' => 'aina@siswa.upsi.edu.my']);

        $this->actingAs($admin)
            ->get(route('admin.statistics'))
            ->assertOk()
            ->assertSee('role="tablist"', false)
            ->assertSee('href="'.route('admin.users.index').'"', false)
            ->assertSee('aria-selected="true"', false)
            ->assertSee('id="panel-statistics" aria-labelledby="tab-statistics" >', false)
            ->assertSee('id="panel-users" aria-labelledby="tab-users"  hidden', false)
            ->assertSee('aina@siswa.upsi.edu.my');

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('id="panel-statistics" aria-labelledby="tab-statistics"  hidden', false)
            ->assertSee('id="panel-users" aria-labelledby="tab-users" >', false)
            ->assertSee('Ranking by number of bookings');
    }
}
