<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'first_name','middle_name','last_name','country','guest_count','phone','email','payment_slip','booking_status','payment_status','admin_notes'
    ];

    public function guests() {
        return $this->hasMany(BookingGuest::class);
    }
}
