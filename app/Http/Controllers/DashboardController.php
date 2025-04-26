<?php

namespace App\Http\Controllers;

use App\Models\PackageBooking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function myBookings() {
        return view('dashboard.my_bookings');
    }

    public function bookingDetails(PackageBooking $packageBooking) {
        return view('dashboard.booking_details', compact('packageBooking'));
    }
}
