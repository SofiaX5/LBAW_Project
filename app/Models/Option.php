<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    use HasFactory;
    
    protected $table = 'invite';

    public $timestamps  = false;

    protected $fillable = [
        'name', 
        'poll_id'
    ];

    public function poll()
    {
        return $this->belongsTo(Poll::class);
    }
}
