<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Video;

class Distribution_type extends Model
{
    protected $fillable = ['name']; // Fillable attributes for mass assignment

    public function videos()
    {
        return $this->hasMany(Video::class); // A distribution type can have many videos
    }

}
