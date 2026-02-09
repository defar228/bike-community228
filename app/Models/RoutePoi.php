<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoutePoi extends Model
{
    use HasFactory;

    protected $fillable = ['route_id', 'type', 'name', 'coordinates', 'description', 'order'];

    protected $casts = ['coordinates' => 'array'];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }
}
