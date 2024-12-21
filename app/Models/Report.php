<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    // Laravel default table name is the plural of the class name
    protected $table = 'report';

    // Don't add create and update timestamps in database.
    public $timestamps = false;
    protected $fillable = [
        'reporter_id',
        'reported_id',
        'event_id',
        'admin_id',
        'message',
        'type',
        'status',
    ];

    protected $casts = [
        'date_time' => 'datetime',
    ];
    
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reported()
    {
        return $this->belongsTo(User::class, 'reported_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}
