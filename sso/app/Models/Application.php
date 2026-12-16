<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = ['name', 'description', 'icon', 'image_icon', 'callback_url', 'is_public'];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
