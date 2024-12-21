<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    // Laravel default table name is the plural of the class name
    protected $table = 'tag';

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    protected $fillable = ['name'];

    public function events(){
        return $this->belongsToMany(Event::class, 'tagged_event', 'tag_id', 'event_id');
    }

}
