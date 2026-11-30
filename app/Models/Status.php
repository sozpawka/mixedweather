<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = 'status';

    public $timestamps = false;

    protected $fillable = ['name'];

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
