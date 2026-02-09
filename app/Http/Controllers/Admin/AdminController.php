<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Location;
use App\Models\Route;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'routes' => Route::count(),
            'events' => Event::count(),
            'locations' => Location::count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentRoutes = Route::with('user')->latest()->take(5)->get();

        return view('admin.index', compact('stats', 'recentUsers', 'recentRoutes'));
    }

    public function users(): View
    {
        $users = User::latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function routes(): View
    {
        $routes = Route::with('user')->latest()->paginate(20);
        return view('admin.routes', compact('routes'));
    }

    public function events(): View
    {
        $events = Event::with('user')->latest()->paginate(20);
        return view('admin.events', compact('events'));
    }

    public function locations(): View
    {
        $locations = Location::latest()->paginate(20);
        return view('admin.locations', compact('locations'));
    }

    public function comments(): View
    {
        $comments = Comment::with(['user', 'commentable'])->latest()->paginate(20);
        return view('admin.comments', compact('comments'));
    }
}
