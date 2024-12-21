<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    // Laravel default table name is the plural of the class name
    protected $table = 'notification';

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type',
        'content',
        'invite_id',
        'event_id',
        'receiver_id',
    ];

    protected $casts = [
        'date_time' => 'datetime',
    ];

    public function invite() {
        return $this->belongsTo(Invite::class, 'invite_id');
    }
    public function event() {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
