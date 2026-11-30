<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryRequest extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['user_id', 'name', 'email', 'image_path', 'status_id'];

    public function scopeApproved($query)
    {
        return $query->whereHas('status', fn ($status) => $status->where('name', 'approved'));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}
