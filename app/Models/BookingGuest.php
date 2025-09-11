<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingGuest extends Model
{
    protected $fillable = ['booking_id','first_name','middle_name','last_name'];
}
