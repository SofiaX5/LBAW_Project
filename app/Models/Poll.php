<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poll extends Model
{
    use HasFactory;
    
    // Laravel default table name is the plural of the class name
    protected $table = "poll";

    // Don't add create and update timestamps in database.
    public $timestamps = false;

    protected $fillable = [
        'event_id',
        'question'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function options()
    {
        return $this->hasMany(Option::class);
    }

    public function results()
    {
        return $this->options()->withCount('answers');
    }

    public function answered(int $user_id)
    {
        return $this->options->contains(function ($option) use ($user_id) {
            return $option->answers->contains('id', $user_id);
        });
    }
}
