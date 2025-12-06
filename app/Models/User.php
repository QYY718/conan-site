<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Favorite;
use App\Models\Character;
use App\Models\Movie;
use App\Models\CaseFile;
use App\Models\Gadget;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];


    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteCharacters()
    {
        return $this->favorites()->where('target_type', Character::class);
    }

    public function favoriteMovies()
    {
        return $this->favorites()->where('target_type', Movie::class);
    }

    public function favoriteCases()
    {
        return $this->favorites()->where('target_type', CaseFile::class);
    }

    public function favoriteGadgets()
    {
        return $this->favorites()->where('target_type', Gadget::class);
    }
}
