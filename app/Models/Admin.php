<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

use App\Interfaces\UserInterface;


class Admin extends Authenticatable implements UserInterface
{
    use HasFactory;

    // Don't add create and update timestamps in database.
    protected $table = 'admin';
    protected $guard = 'admin';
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
    

    /*public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }*/

    public function isAdmin() : bool {
        return true;
    }
}
