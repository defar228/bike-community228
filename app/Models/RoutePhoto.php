<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoutePhoto extends Model
{
    use HasFactory;

    protected $fillable = ['route_id', 'path', 'caption', 'order'];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }
}
