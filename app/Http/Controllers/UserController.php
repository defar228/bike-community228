<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(User $user): View
    {
        $user->loadCount(['routes', 'eventParticipations', 'routeCompletions']);
        $stats = [
            'routes_count' => $user->routes()->count(),
            'completed_count' => $user->completedRoutesCount(),
            'total_distance' => round($user->totalDistance(), 1),
            'events_count' => $user->eventsCount(),
        ];
        $recentRoutes = $user->routes()->latest()->take(5)->get();
        return view('users.show', compact('user', 'stats', 'recentRoutes'));
    }
}
