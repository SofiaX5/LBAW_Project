<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Event;

use Illuminate\Database\Eloquent\Relations\HasMany;


class Comment extends Model
{
    use HasFactory;

    // Laravel default table name is the plural of the class name
    protected $table = 'comment';

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'author_id',
        'event_id',
        'content',
        'date_time'
    ];
        
    protected $casts = [
        'date_time' => 'datetime',
    ];

    public function author() {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function event() {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function votes() {
        return $this->belongsToMany(User::class, 'vote', 'comment_id', 'voter_id');
    }

    public function vote($user_id) {
        $this->votes()->attach($user_id);
    }

    public function unvote($user_id) {
        $this->votes()->detach($user_id);
    }

    public function replies() {
        return $this->belongsToMany(Comment::class, 'reply', 'comment_id', 'reply_id');
    }

    public function parent() {
        return $this->belongsToMany(Comment::class, 'reply', 'reply_id', 'comment_id');
    }

    public function addReply($reply_id) {
        $this->replies()->attach($reply_id);
    }

    public function deleteReply($reply_id) {
        $this->replies()->detach($reply_id);
    }

    public function image() {
        return $this->hasOne(Image::class, 'comment_id');
    }
}
