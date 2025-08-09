<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Festival_Video extends Model
{
    protected $table = 'festival_video';

    protected $fillable = [
        'festival_id',
        'video_id',
    ];

    public function festival()
    {
        return $this->belongsTo(Festival::class, 'festival_id');
    }

    public function video()
    {
        return $this->belongsTo(Video::class, 'video_id');
    }
}
