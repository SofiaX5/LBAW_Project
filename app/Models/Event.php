<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use User;

class Event extends Model
{
    use HasFactory;

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'host_id',
        'description',
        'location',
        'capacity',
        'private',
    ];

    public function name() : String {
        return $this->$name;
    }
    
    public function host() {
        return $this->hasOne(User::class, 'host_id');
    }
}
