<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['role_id', 'name', 'email', 'password'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function favoriteCities()
    {
        return $this->belongsToMany(City::class, 'favorite_cities');
    }

    public function news()
    {
        return $this->hasMany(News::class);
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }

    public function galleryRequests()
    {
        return $this->hasMany(GalleryRequest::class);
    }
}
