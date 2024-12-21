<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\Comment;
use App\Models\Poll;
use App\Models\Request;


class Event extends Model
{
    use HasFactory;

    // Laravel default table name is the plural of the class name
    protected $table = 'event';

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
        'date_time',
        'location',
        'capacity',
        'private',
        'ticket_price',
    ];

    protected $casts = [
        'date_time' => 'datetime',
    ];
    
    public function host() {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function findHost($host_id) {
        return DB::table('users')->find($host_id);
    }

    public function attendees() {
        return $this->belongsToMany(User::class, 'attendee', 'event_id', 'attendee_id');
    }

    public function images() {
        return $this->hasMany(Image::class);
    }

    public function addAttendee($user_id) {
        $this->attendees()->attach($user_id);
    }

    public function removeAttendee($user_id) {
        $this->attendees()->detach($user_id);
    }

    public function tags(){
        return $this->belongsToMany(Tag::class, 'tagged_event', 'event_id', 'tag_id');
    }

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function polls() {
        return $this->hasMany(Poll::class);
    }

    public function requests() {
        $requests = $this->hasMany(Request::class)
        ->join('users', 'request.requester_id', '=', 'users.id')
        ->where('status', 'Pending')
        ->select('request.id as request_id', 'request.status as status', 'users.name as name', 'users.username as username', 'users.email as email', 'users.id as id')
        ->get();

        // Creating an array with the image url for each user. if the user has no image, the url will be null
        foreach ($requests as $request) {
            $request->image = User::find($request->id)->image;
        }

        return $requests;
    }
    public function hasPassed()
    {
        return $this->date_time < now();
    }

}   
