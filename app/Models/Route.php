<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Route extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'title', 'description', 'type',
        'start_point', 'end_point', 'waypoints',
        'distance', 'elevation_gain', 'surface_type', 'difficulty',
        'bike_type', 'scenery_rating', 'traffic_level', 'gpx_file',
        'city', 'region',
    ];

    protected $casts = [
        'start_point' => 'array',
        'end_point' => 'array',
        'waypoints' => 'array',
        'distance' => 'decimal:2',
        'scenery_rating' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photos()
    {
        return $this->hasMany(RoutePhoto::class)->orderBy('order');
    }

    public function pois()
    {
        return $this->hasMany(RoutePoi::class)->orderBy('order');
    }

    public function warnings()
    {
        return $this->hasMany(RouteWarning::class)->orderBy('order');
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function ratings()
    {
        return $this->morphMany(Rating::class, 'ratable');
    }

    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favoritable');
    }

    public function completions()
    {
        return $this->hasMany(RouteCompletion::class);
    }

    public function avgRating(): float
    {
        return round($this->ratings()->avg('rating') ?? 0, 1);
    }
}
