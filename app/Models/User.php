<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Socialite\Facades\Socialite;

use App\Interfaces\UserInterface;

class User extends Authenticatable implements UserInterface
{
    use HasApiTokens, HasFactory, Notifiable;

    // Don't add create and update timestamps in database.
    public $timestamps  = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'google_id',
        'access_token',
        'refresh_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    
    public function hostEvents()
    {
        return $this->hasMany(Event::class, 'host_id');
    }

    public function events()
    {
        return $this->belongsToMany(Event::class, 'attendee', 'attendee_id', 'event_id');
    }

    public function futureEvents() 
    {
        return $this->events()->where('date_time', '>', now()->format('Y-m-d H:i:s'));
    }

    public function pastEvents() 
    {
        return $this->events()->where('date_time', '<', now()->format('Y-m-d H:i:s'));
    }

    public function image() {
        return $this->hasOne(Image::class, 'user_id');
    }

    public function isAdmin() : bool {
        return false;
    }

    public function hasEventWithMoreThan1000Attendees(){
        return $this->hostEvents()
            ->whereHas('attendees', function ($query) {
                $query->select('event_id')
                    ->where('date_time', '<', now())
                    ->groupBy('event_id')
                    ->havingRaw('COUNT(attendee_id) > ?', [1000]);
            })->exists();
    }

    public function getAccessToken() {
        return $this->access_token;
    }
    
    public function refresh_token() {
        $driver = Socialite::driver('google')->refreshToken($this->refresh_token);
        $this->update([
            'access_token' => $driver->token,
            'refresh_token' => $driver->refreshToken,
        ]);
        $this->save();
    }
}
