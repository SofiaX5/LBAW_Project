<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    // Laravel default table name is the plural of the class name
    protected $table = 'image';

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'url',
        'event_id',
        'user_id',
        'comment_id',
    ];

    public function event() : BelongsTo {
        return $this->belongsTo(Event::class);
    }

    public function user() : BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    // public function comment() : BelongsTo {
    //     return $this->belongsTo(Comment::class);
    // }
}
