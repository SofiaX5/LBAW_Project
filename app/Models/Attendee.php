<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendee extends Model
{
    use HasFactory;

    // Laravel default table name is the plural of the class name
    protected $table = 'attendee';

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    protected $fillable = ['attendee_id', 'event_id'];
}
