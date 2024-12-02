<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $table = 'tag';

    protected $fillable = ['name'];

    public $timestamps = false;

    public function events(){
        return $this->belongsToMany(Event::class, 'tagged_event', 'tag_id', 'event_id');
    }

}
