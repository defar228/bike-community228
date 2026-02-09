<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Location::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
            });
        }

        $locations = $query->withCount('ratings')->latest()->paginate(12)->withQueryString();

        return view('locations.index', compact('locations'));
    }

    public function show(Location $location): View
    {
        $location->load('user');
        $location->loadCount('ratings');
        $avgRating = $location->avgRating();
        return view('locations.show', compact('location', 'avgRating'));
    }

    public function create(): View
    {
        return view('locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:start_point,bike_shop,repair_shop,bike_parking,rental,cafe,attraction,danger_zone,other',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'coordinates' => 'nullable|array',
            'description' => 'nullable|string',
            'working_hours' => 'nullable|string|max:255',
            'contacts' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
        ]);
        $validated['user_id'] = auth()->id();
        $location = Location::create($validated);
        return redirect()->route('locations.show', $location)->with('success', 'Локация добавлена');
    }

    public function edit(Location $location): View|RedirectResponse
    {
        if ($location->user_id !== auth()->id()) abort(403);
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        if ($location->user_id !== auth()->id()) abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'working_hours' => 'nullable|string|max:255',
            'contacts' => 'nullable|string|max:255',
        ]);
        $location->update($validated);
        return redirect()->route('locations.show', $location)->with('success', 'Локация обновлена');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->user_id !== auth()->id()) abort(403);
        $location->delete();
        return redirect()->route('locations.index')->with('success', 'Локация удалена');
    }

    public function map(): View
    {
        $locations = Location::all();
        return view('locations.map', compact('locations'));
    }
}
