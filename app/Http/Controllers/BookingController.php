<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingGuest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmed;

class BookingController extends Controller
{
    public function form() {
        return view('booking.form');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'first_name'        => 'required|string|max:100',
            'last_name'         => 'required|string|max:100',
            'country'           => 'nullable|string|max:100',
            'guest_count'       => 'required|integer|min:1|max:10',
            'phone'             => 'nullable|string|max:50',
            'email'             => 'nullable|email|max:255',
            'guest_names'       => 'array|max:3',
            'guest_names.*'     => 'nullable|string|max:100'
        ]);

        $booking = DB::transaction(function() use ($data) {
            $row = DB::table('inventory')->lockForUpdate()->first();
            if (!$row || $row->remaining < 1) {
                return back()->withErrors(['stock' => 'Rooms are sold out.'])->withInput();
            }

            DB::table('inventory')->where('id', $row->id)->update([
                'remaining' => $row->remaining - 1,
                'updated_at'=> now()
            ]);

            $booking = Booking::create([
                'first_name'  => $data['first_name'],
                'last_name'   => $data['last_name'],
                'country'     => $data['country'] ?? null,
                'guest_count' => $data['guest_count'],
                'phone'       => $data['phone'] ?? null,
                'email'       => $data['email'] ?? null,
            ]);

            $guests = array_filter($data['guest_names'] ?? [], fn($n) => filled($n));
            foreach ($guests as $gname) {
                BookingGuest::create(['booking_id'=>$booking->id, 'name'=>$gname]);
            }

            return $booking;
        });

        if ($booking instanceof \Illuminate\Http\RedirectResponse) {
            return $booking; // sold out case: redirect back with error
        }

        if (!empty($booking->email)) {
            Mail::to($booking->email)->send(new BookingConfirmed($booking));
        }

        return view('booking.success', ['booking' => $booking]);
    }
}
