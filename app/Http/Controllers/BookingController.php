<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingGuest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmed;

class BookingController extends Controller
{
    public function form() {
        return view('booking.form');
    }

    public function store(Request $request) {
        // Debug file upload
        Log::info('Request has file payment_slip: ' . ($request->hasFile('payment_slip') ? 'YES' : 'NO'));
        if ($request->hasFile('payment_slip')) {
            $file = $request->file('payment_slip');
            Log::info('File details: ' . $file->getClientOriginalName() . ', Size: ' . $file->getSize() . ', Type: ' . $file->getMimeType());
        }

        try {
            $data = $request->validate([
                'first_name'        => 'required|string|max:100',
                'middle_name'       => 'nullable|string|max:100',
                'last_name'         => 'required|string|max:100',
                'country'           => 'required|string|max:100',
                'guest_count'       => 'nullable|integer|min:1|max:10',
                'phone'             => 'required|string|max:50',
                'email'             => 'required|email|max:255',
                'payment_slip'      => 'required|file|mimes:jpeg,jpg,png,pdf|max:5120',
                'guest_first_names'  => 'array|max:3',
                'guest_first_names.*' => 'nullable|string|max:100',
                'guest_middle_names' => 'array|max:3',
                'guest_middle_names.*' => 'nullable|string|max:100',
                'guest_last_names'   => 'array|max:3',
                'guest_last_names.*' => 'nullable|string|max:100'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed: ' . json_encode($e->errors()));
            throw $e;
        }

        // Handle payment slip file upload
        $paymentSlipPath = null;
        if ($request->hasFile('payment_slip')) {
            $paymentSlipPath = $request->file('payment_slip')->store('payment_slips', 'public');
        }

        // If guest_count is provided, validate that guest names are provided
        if (!empty($data['guest_count'])) {
            $guestCount = (int)$data['guest_count'];
            $guestFirstNames = array_filter($data['guest_first_names'] ?? [], fn($n) => filled($n));
            $guestLastNames = array_filter($data['guest_last_names'] ?? [], fn($n) => filled($n));
            
            if (count($guestFirstNames) < $guestCount || count($guestLastNames) < $guestCount) {
                return back()->withErrors(['guest_names' => 'Please provide first and last names for all guests.'])->withInput();
            }
        }

        $booking = DB::transaction(function() use ($data, $paymentSlipPath) {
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
                'middle_name' => $data['middle_name'] ?? null,
                'last_name'   => $data['last_name'],
                'country'     => $data['country'],
                'guest_count' => $data['guest_count'] ?? 0,
                'phone'       => $data['phone'],
                'email'       => $data['email'],
                'payment_slip' => $paymentSlipPath
            ]);

            // Create guest records with separate name fields
            $guestFirstNames = $data['guest_first_names'] ?? [];
            $guestMiddleNames = $data['guest_middle_names'] ?? [];
            $guestLastNames = $data['guest_last_names'] ?? [];
            
            for ($i = 0; $i < count($guestFirstNames); $i++) {
                if (filled($guestFirstNames[$i]) && filled($guestLastNames[$i])) {
                    BookingGuest::create([
                        'booking_id' => $booking->id,
                        'first_name' => $guestFirstNames[$i],
                        'middle_name' => $guestMiddleNames[$i] ?? null,
                        'last_name' => $guestLastNames[$i]
                    ]);
                }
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
