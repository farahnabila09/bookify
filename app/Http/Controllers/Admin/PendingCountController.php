<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;

class PendingCountController extends Controller
{
    /**
     * Number of booking requests still waiting for an admin decision.
     * The menu asks for it every few seconds so the red count updates without a refresh.
     */
    public function __invoke(): JsonResponse
    {
        return response()->json(['count' => Booking::pending()->count()]);
    }
}
