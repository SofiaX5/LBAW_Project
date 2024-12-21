<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // Laravel default table name is the plural of the class name
    protected $table = 'ticket';

    // Don't add create and update timestamps in database.
    public $timestamps  = false;
    
    protected $fillable = [
        'buyer_id',
        'event_id',
        'purchase_date',
        'price',
        'status',
    ];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public static function checkIfTicketExists($user_id, $event_id)
    {
        return self::where('buyer_id', $user_id)
                    ->where('event_id', $event_id)
                    ->where('status', 'Active')
                    ->first();
    }
}
