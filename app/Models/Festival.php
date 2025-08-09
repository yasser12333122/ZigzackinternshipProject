<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Festival_Video;

class Festival extends Model
{
    protected $fillable = [
        'name',
        'date',
        'user_id',
        'start_date',
        'location',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function festivalVideos()
    {
        return $this->hasMany(Festival_Video::class);
    }
}
