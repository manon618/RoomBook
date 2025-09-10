<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class BookingAdminController extends Controller
{
    public function index() {
        $bookings = Booking::with('guests')->latest()->paginate(20);
        $inv = DB::table('inventory')->first();
        return view('admin.bookings.index', compact('bookings','inv'));
    }

    public function inventory() {
        return DB::table('inventory')->first();
    }
}
