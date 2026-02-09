<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'avatar', 'city', 'birth_date', 'about',
        'bike_types', 'skill_level', 'avg_speed', 'preferred_distance', 'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'birth_date' => 'date',
        'bike_types' => 'array',
    ];

    public function routes()
    {
        return $this->hasMany(Route::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function eventParticipations()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function routeCompletions()
    {
        return $this->hasMany(RouteCompletion::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isModerator(): bool
    {
        return in_array($this->role, ['admin', 'moderator']);
    }

    public function completedRoutesCount(): int
    {
        return $this->routeCompletions()->distinct('route_id')->count('route_id');
    }

    public function totalDistance(): float
    {
        return $this->routeCompletions()
            ->join('routes', 'route_completions.route_id', '=', 'routes.id')
            ->sum('routes.distance');
    }

    public function eventsCount(): int
    {
        return $this->eventParticipations()->where('status', 'accepted')->count();
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }
}
