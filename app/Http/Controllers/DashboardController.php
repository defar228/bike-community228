<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\Favorite;
use App\Models\Route;
use App\Models\RouteCompletion;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $applicationsQuery = EventParticipant::with(['event.user', 'event.route'])
            ->where('user_id', $user->id);

        $filter = $request->get('filter', 'all');
        if ($filter === 'pending') {
            $applicationsQuery->where('status', 'pending');
        } elseif ($filter === 'accepted') {
            $applicationsQuery->where('status', 'accepted');
        }

        $myApplications = $applicationsQuery->latest()->paginate(10, ['*'], 'applications');

        $myRoutes = Route::where('user_id', $user->id)->latest()->get();
        $completedRoutes = RouteCompletion::where('user_id', $user->id)->with('route')->latest('completed_at')->get();
        $favoriteRoutes = Favorite::where('user_id', $user->id)
            ->where('favoritable_type', Route::class)
            ->with('favoritable')
            ->get()
            ->pluck('favoritable')
            ->filter();

        return view('dashboard', compact(
            'myApplications', 'myRoutes', 'completedRoutes', 'favoriteRoutes'
        ));
    }
}
