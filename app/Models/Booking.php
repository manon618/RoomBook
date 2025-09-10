<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'first_name','last_name','country','guest_count','phone','email'
    ];

    public function guests() {
        return $this->hasMany(BookingGuest::class);
    }
}
