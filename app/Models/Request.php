<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;

    // Laravel default table name is the plural of the class name
    protected $table = 'request';

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    protected $fillable = [
        'requester_id', 
        'event_id', 
        'status'
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
