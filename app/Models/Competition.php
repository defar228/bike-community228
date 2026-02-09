<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id', 'type', 'distance', 'rules',
        'registration_deadline', 'registration_fee', 'categories',
    ];

    protected $casts = [
        'registration_deadline' => 'datetime',
        'categories' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function results()
    {
        return $this->hasMany(CompetitionResult::class)->orderBy('overall_place');
    }
}
