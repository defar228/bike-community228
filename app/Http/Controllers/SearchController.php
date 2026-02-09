<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Location;
use App\Models\Route;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->get('q', '');
        $type = $request->get('type', 'all');

        $routes = collect();
        $events = collect();
        $locations = collect();
        $users = collect();

        if ($q) {
            if ($type === 'all' || $type === 'routes') {
                $routes = Route::where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->with('user')
                    ->limit(10)
                    ->get();
            }
            if ($type === 'all' || $type === 'events') {
                $events = Event::where('title', 'like', "%{$q}%")
                    ->where('date_time', '>=', now())
                    ->with('user')
                    ->limit(10)
                    ->get();
            }
            if ($type === 'all' || $type === 'locations') {
                $locations = Location::where('name', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%")
                    ->limit(10)
                    ->get();
            }
            if ($type === 'all' || $type === 'users') {
                $users = User::where('name', 'like', "%{$q}%")
                    ->limit(10)
                    ->get();
            }
        }

        return view('search.index', compact('routes', 'events', 'locations', 'users', 'q', 'type'));
    }
}
