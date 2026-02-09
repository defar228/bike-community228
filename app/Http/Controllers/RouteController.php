<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Favorite;
use App\Models\RouteCompletion;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RouteController extends Controller
{
    public function index(Request $request): View
    {
        $query = Route::with('user')->withCount(['ratings', 'comments'])->withAvg('ratings', 'rating');

        if ($request->filled('distance_min')) {
            $query->where('distance', '>=', $request->distance_min);
        }
        if ($request->filled('distance_max')) {
            $query->where('distance', '<=', $request->distance_max);
        }
        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }
        if ($request->filled('surface_type')) {
            $query->where('surface_type', $request->surface_type);
        }
        if ($request->filled('bike_type')) {
            $query->where('bike_type', $request->bike_type);
        }
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $sort = $request->get('sort', 'created_at');
        if ($sort === 'popularity') {
            $query->orderByDesc('ratings_count');
        } elseif ($sort === 'distance') {
            $query->orderBy('distance', 'asc');
        } else {
            $query->orderBy($sort, 'desc');
        }

        $routes = $query->paginate(12)->withQueryString();

        return view('routes.index', compact('routes'));
    }

    public function show(Route $route): View
    {
        $route->load(['user', 'photos', 'pois', 'warnings', 'comments.user', 'comments.replies.user']);
        $route->loadCount('ratings');
        $avgRating = $route->avgRating();
        $isFavorite = auth()->user()?->favorites()
            ->where('favoritable_type', Route::class)
            ->where('favoritable_id', $route->id)
            ->exists();

        $userRating = auth()->user() ? $route->ratings()->where('user_id', auth()->id())->first()?->rating : null;

        return view('routes.show', compact('route', 'avgRating', 'isFavorite', 'userRating'));
    }

    public function create(): View
    {
        return view('routes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:loop,linear',
            'distance' => 'nullable|numeric|min:0',
            'elevation_gain' => 'nullable|integer|min:0',
            'surface_type' => 'nullable|string|max:50',
            'difficulty' => 'nullable|string|max:50',
            'bike_type' => 'nullable|string|max:50',
            'scenery_rating' => 'nullable|integer|min:1|max:5',
            'traffic_level' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'start_point' => 'nullable|array',
            'end_point' => 'nullable|array',
            'waypoints' => 'nullable|array',
        ]);

        $validated['user_id'] = auth()->id();
        $route = Route::create($validated);

        return redirect()->route('routes.show', $route)->with('success', 'Маршрут создан');
    }

    public function edit(Route $route): View|RedirectResponse
    {
        if ($route->user_id !== auth()->id()) {
            abort(403);
        }
        return view('routes.edit', compact('route'));
    }

    public function update(Request $request, Route $route): RedirectResponse
    {
        if ($route->user_id !== auth()->id()) {
            abort(403);
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:loop,linear',
            'distance' => 'nullable|numeric|min:0',
            'elevation_gain' => 'nullable|integer|min:0',
            'surface_type' => 'nullable|string|max:50',
            'difficulty' => 'nullable|string|max:50',
            'bike_type' => 'nullable|string|max:50',
            'scenery_rating' => 'nullable|integer|min:1|max:5',
            'traffic_level' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
        ]);
        $route->update($validated);
        return redirect()->route('routes.show', $route)->with('success', 'Маршрут обновлён');
    }

    public function destroy(Route $route): RedirectResponse
    {
        if ($route->user_id !== auth()->id()) {
            abort(403);
        }
        $route->delete();
        return redirect()->route('routes.index')->with('success', 'Маршрут удалён');
    }

    public function favorite(Route $route): RedirectResponse
    {
        $user = auth()->user();
        $exists = $user->favorites()
            ->where('favoritable_type', Route::class)
            ->where('favoritable_id', $route->id)
            ->exists();
        if ($exists) {
            $user->favorites()->where('favoritable_type', Route::class)->where('favoritable_id', $route->id)->delete();
            $msg = 'Удалено из избранного';
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'favoritable_type' => Route::class,
                'favoritable_id' => $route->id,
            ]);
            $msg = 'Добавлено в избранное';
        }
        return back()->with('success', $msg);
    }

    public function complete(Request $request, Route $route): RedirectResponse
    {
        $validated = $request->validate([
            'completed_at' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);
        RouteCompletion::updateOrCreate(
            ['route_id' => $route->id, 'user_id' => auth()->id(), 'completed_at' => $validated['completed_at']],
            ['notes' => $validated['notes'] ?? null]
        );
        return back()->with('success', 'Маршрут отмечен как пройденный');
    }

    public function map(): View
    {
        $routes = Route::all();
        return view('routes.map', compact('routes'));
    }
}
