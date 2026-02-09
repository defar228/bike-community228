<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteCompletion extends Model
{
    use HasFactory;

    protected $fillable = ['route_id', 'user_id', 'completed_at', 'notes'];

    protected $casts = ['completed_at' => 'date'];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
