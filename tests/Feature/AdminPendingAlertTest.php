<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPendingAlertTest extends TestCase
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

    public function test_admin_menu_shows_the_number_of_pending_requests(): void
    {
        $student = User::factory()->create();
        $this->book($student, 'pending');
        $this->book($student, 'pending');
        $this->book($student, 'approved');

        $html = $this->actingAs(User::factory()->admin()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('2 pending booking requests')
            ->assertSee('<span id="siteNavPendingNumber">2</span>', false)
            ->assertSee('data-pending-url="'.route('admin.pending-count').'"', false)
            ->getContent();

        $this->assertMatchesRegularExpression('/id="siteNavPendingDot" aria-hidden="true"\s*>/', $html);
        $this->assertMatchesRegularExpression('/id="siteNavPendingCount"\s*>/', $html);
        $this->assertMatchesRegularExpression('/class="has-alert" href="'.preg_quote(route('admin.bookings'), '/').'"/', $html);
    }

    public function test_more_than_nine_pending_requests_show_as_nine_plus(): void
    {
        $student = User::factory()->create();

        foreach (range(1, 12) as $ignored) {
            $this->book($student, 'pending');
        }

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('<span id="siteNavPendingNumber">9+</span>', false)
            ->assertSee('12 pending booking requests');
    }

    public function test_dot_and_count_are_hidden_when_nothing_is_pending(): void
    {
        $this->book(User::factory()->create(), 'approved');

        $html = $this->actingAs(User::factory()->admin()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('class="has-alert"', false)
            ->getContent();

        $this->assertMatchesRegularExpression('/id="siteNavPendingDot" aria-hidden="true"\s+hidden/', $html);
        $this->assertMatchesRegularExpression('/id="siteNavPendingCount"\s+hidden/', $html);
    }

    public function test_students_never_see_the_pending_alert(): void
    {
        $student = User::factory()->create();
        $this->book($student, 'pending');

        $this->actingAs($student)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('siteNavPendingDot', false)
            ->assertDontSee('siteNavPendingCount', false)
            ->assertDontSee(route('admin.pending-count'));
    }

    public function test_pending_count_endpoint_returns_the_live_number_for_admins(): void
    {
        $student = User::factory()->create();
        $this->book($student, 'pending');
        $this->book($student, 'pending');
        $this->book($student, 'rejected');

        $this->actingAs(User::factory()->admin()->create())
            ->getJson(route('admin.pending-count'))
            ->assertOk()
            ->assertExactJson(['count' => 2]);
    }

    public function test_pending_count_endpoint_is_only_for_admins(): void
    {
        $this->getJson(route('admin.pending-count'))->assertUnauthorized();

        $this->actingAs(User::factory()->create())
            ->getJson(route('admin.pending-count'))
            ->assertForbidden();
    }
}
