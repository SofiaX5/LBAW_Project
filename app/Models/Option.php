<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    use HasFactory;
    
    // Laravel default table name is the plural of the class name
    protected $table = 'option';

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    protected $fillable = [
        'name', 
        'poll_id'
    ];

    public function poll()
    {
        return $this->belongsTo(Poll::class);
    }

    public function answers()
    {
        return $this->belongsToMany(User::class, 'answer', 'option_id', 'pollee_id');
    }

    public function getAnswersCountAttribute()
    {
        return $this->answers()->count();
    }
}
