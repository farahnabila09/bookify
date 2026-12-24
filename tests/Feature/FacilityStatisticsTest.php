<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacilityStatisticsTest extends TestCase
{
    use RefreshDatabase;

    private function book(User $student, Facility $facility, string $status, string $start = '09:00'): Booking
    {
        return Booking::create([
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

    public function test_statistics_page_ranks_facilities_by_active_bookings(): void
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
        $this->book($b, $quiet, 'rejected', '14:00'); // rejected requests are not counted

        $old = $this->book($b, $quiet, 'approved', '16:00');
        $old->forceFill(['created_at' => now()->subDays(45)])->save();

        $this->actingAs($admin)
            ->get(route('admin.statistics'))
            ->assertOk()
            ->assertSee('Most Booked Facilities')
            ->assertSee('Most popular')
            ->assertSeeInOrder(['Rank 1', 'Bilik Popular', '3 bookings', 'Rank 2', 'Bilik Sunyi', '2 bookings'], false)
            ->assertSee('2 approved · 1 pending')
            ->assertSee('3 in the last 30 days')
            ->assertSee('1 in the last 30 days')
            ->assertSee('60% of all bookings')
            ->assertDontSee('Bilik Kosong');
    }

    public function test_statistics_page_has_an_empty_state(): void
    {
        Facility::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.statistics'))
            ->assertOk()
            ->assertSee('No bookings yet');
    }

    public function test_dashboard_is_only_for_approvals_and_links_to_statistics(): void
    {
        $student = User::factory()->create();
        $this->book($student, Facility::factory()->create(['name' => 'Bilik Popular']), 'pending');

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.bookings'))
            ->assertOk()
            ->assertSee('Booking Approval Management')
            ->assertSee(route('admin.statistics'))
            ->assertDontSee('Ranking by number of bookings');
    }

    public function test_students_cannot_open_statistics(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.statistics'))
            ->assertForbidden();
    }

    public function test_top_ten_are_shown_first_with_a_show_all_button(): void
    {
        $student = User::factory()->create();

        Facility::factory()->count(12)->create()->each(fn (Facility $facility) => $this->book($student, $facility, 'approved'));

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.statistics'))
            ->assertOk()
            ->assertSee('Show all 12 facilities');

        $this->assertSame(2, substr_count($response->getContent(), 'data-extra hidden'));
    }
}
