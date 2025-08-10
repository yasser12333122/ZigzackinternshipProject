<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Category;
use App\Models\Distribution_type;
use App\Models\Festival_Video;


class Video extends Model
{
    protected $fillable = [
        'id',
        'title',
        'video_url',
        'description',
        'user_id',
        'category_id',
        'duration',
        'distribution_type_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class); // A video belongs to a user
    }

    public function category()
    {
        return $this->belongsTo(Category::class); // A video belongs to a category
    }

    public function distributionType()
    {
        return $this->belongsTo(Distribution_type::class); // A video has a distribution type
    }
    public function festivalVideos()
    {
        return $this->hasMany(Festival_Video::class); // A video can be associated with many festival videos
    }
    public function payments()
    {
        return $this->hasMany(Payment::class); // A video can have many payments associated with it

    }

    public function reviews()
    {
        return $this->hasMany(Review::class); // A video can have many reviews
    }


};
