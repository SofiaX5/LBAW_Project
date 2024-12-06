<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invite extends Model
{
    use HasFactory;

    // Laravel default table name is the plural of the class name
    protected $table = 'invite';

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    protected $fillable = [
        'inviter_id', 
        'invited_id', 
        'event_id', 
        'status'
    ];

    public function inviter()
    {
        return $this->belongsTo(User::class, 'inviter_id');
    }

    public function invited()
    {
        return $this->belongsTo(User::class, 'invited_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
