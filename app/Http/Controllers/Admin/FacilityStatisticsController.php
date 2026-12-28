<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class FacilityStatisticsController extends Controller
{
    /**
     * Days counted as "recent" for the booking frequency column.
     */
    public const RECENT_DAYS = 30;

    /**
     * Statistics & Users page, opened on the Most Booked Facilities tab.
     * Kept apart from the Admin Dashboard, which is for approving and rejecting requests.
     */
    public function statistics(): View
    {
        return $this->page('statistics');
    }

    /**
     * Statistics & Users page, opened on the Users tab.
     */
    public function users(): View
    {
        return $this->page('users');
    }

    /**
     * One page with two tabs: most booked facilities and registered users.
     */
    private function page(string $tab): View
    {
        $ranking = $this->ranking();

        $users = User::withCount([
            'bookings',
            'bookings as approved_bookings_count' => fn ($query) => $query->where('status', 'approved'),
        ])->latest()->get();

        return view('admin.statistics', [
            'tab' => $tab,
            'ranking' => $ranking,
            'totalBookings' => $ranking->sum('total'),
            'recentBookings' => $ranking->sum('recent'),
            'facilitiesBooked' => $ranking->count(),
            'facilityCount' => Facility::bookable()->count(),
            'recentDays' => self::RECENT_DAYS,
            'users' => $users,
            'studentCount' => $users->where('role', 'student')->count(),
            'newThisMonth' => $users->where('created_at', '>=', now()->startOfMonth())->count(),
            'active' => 'statistics',
        ]);
    }

    /**
     * Facilities with at least one pending or approved booking, most booked first.
     * Rejected requests are not counted because the facility was not used.
     *
     * @return Collection<int, array{rank: int, name: string, total: int, approved: int, pending: int, recent: int, students: int, share: float, deleted: bool}>
     */
    private function ranking(): Collection
    {
        $activeStatuses = ['pending', 'approved'];

        $studentsPerFacility = Booking::whereIn('status', $activeStatuses)
            ->groupBy('facility_id')
            ->selectRaw('facility_id, count(distinct user_id) as students')
            ->pluck('students', 'facility_id');

        $rows = Facility::withTrashed()
            ->withCount([
                'bookings as approved_count' => fn ($query) => $query->where('status', 'approved'),
                'bookings as pending_count' => fn ($query) => $query->where('status', 'pending'),
                'bookings as recent_count' => fn ($query) => $query->whereIn('status', $activeStatuses)
                    ->where('created_at', '>=', now()->subDays(self::RECENT_DAYS)),
            ])
            ->get()
            ->map(fn (Facility $facility) => [
                'name' => $facility->name,
                'total' => $facility->approved_count + $facility->pending_count,
                'approved' => $facility->approved_count,
                'pending' => $facility->pending_count,
                'recent' => $facility->recent_count,
                'students' => (int) ($studentsPerFacility[$facility->id] ?? 0),
                'deleted' => $facility->trashed(),
            ])
            ->filter(fn (array $row) => $row['total'] > 0)
            ->sortBy([['total', 'desc'], ['name', 'asc']])
            ->values();

        $grandTotal = max(1, $rows->sum('total'));

        return $rows->map(fn (array $row, int $index) => [
            'rank' => $index + 1,
            ...$row,
            'share' => round($row['total'] / $grandTotal * 100, 1),
        ]);
    }
}
