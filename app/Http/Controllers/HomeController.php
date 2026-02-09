<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Route;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $popularRoutes = Route::with('user')
            ->withCount('ratings')
            ->orderByDesc('ratings_count')
            ->take(6)
            ->get();

        $upcomingEvents = Event::with(['user', 'route'])
            ->where('date_time', '>=', now())
            ->orderBy('date_time')
            ->take(5)
            ->get();

        $recentRoutes = Route::with('user')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'routes' => Route::count(),
            'events' => Event::where('date_time', '>=', now())->count(),
            'users' => \App\Models\User::count(),
        ];

        return view('home', compact('popularRoutes', 'upcomingEvents', 'recentRoutes', 'stats'));
    }
}
