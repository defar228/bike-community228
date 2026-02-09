<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'type', 'title', 'description', 'date_time', 'duration',
        'location', 'route_id', 'bike_type', 'difficulty', 'max_participants',
        'pace', 'requirements', 'contact_info', 'conditions',
    ];

    protected $casts = [
        'date_time' => 'datetime',
        'location' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function participants()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function acceptedParticipants()
    {
        return $this->hasMany(EventParticipant::class)->where('status', 'accepted');
    }

    public function competition()
    {
        return $this->hasOne(Competition::class);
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

    public function hasAvailablePlaces(): bool
    {
        if (!$this->max_participants) return true;
        return $this->acceptedParticipants()->count() < $this->max_participants;
    }
}
