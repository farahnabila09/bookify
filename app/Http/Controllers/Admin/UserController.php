<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * List every registered account, newest first, with booking counts.
     */
    public function index(): View
    {
        $users = User::withCount([
            'bookings',
            'bookings as approved_bookings_count' => fn ($query) => $query->where('status', 'approved'),
        ])->latest()->get();

        return view('admin.users.index', [
            'users' => $users,
            'studentCount' => $users->where('role', 'student')->count(),
            'newThisMonth' => $users->where('created_at', '>=', now()->startOfMonth())->count(),
            'active' => 'users',
        ]);
    }
}
