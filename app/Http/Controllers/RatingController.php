<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class RatingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ratable_type' => 'required|string|in:App\Models\Route,App\Models\Event,App\Models\Location',
            'ratable_id' => 'required|integer',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Rating::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'ratable_type' => $validated['ratable_type'],
                'ratable_id' => $validated['ratable_id'],
            ],
            ['rating' => $validated['rating']]
        );

        return back()->with('success', 'Оценка сохранена');
    }
}
