<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::with(['user', 'route'])
            ->withCount('acceptedParticipants')
            ->where('date_time', '>=', now());

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('bike_type')) {
            $query->where('bike_type', $request->bike_type);
        }
        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $events = $query->orderBy('date_time')->paginate(12)->withQueryString();

        return view('events.index', compact('events'));
    }

    public function show(Event $event): View
    {
        $event->load(['user', 'route', 'participants.user', 'competition']);
        $isParticipant = auth()->user() ? EventParticipant::where('event_id', $event->id)
            ->where('user_id', auth()->id())->first() : null;
        return view('events.show', compact('event', 'isParticipant'));
    }

    public function create(): View
    {
        $routes = Route::all();
        return view('events.create', compact('routes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:group_ride,competition,training,meetup',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_time' => 'required|date',
            'duration' => 'nullable|integer|min:0',
            'location' => 'nullable|array',
            'route_id' => 'nullable|exists:routes,id',
            'bike_type' => 'nullable|string|max:50',
            'difficulty' => 'nullable|string|max:50',
            'max_participants' => 'nullable|integer|min:1',
            'pace' => 'nullable|string|max:50',
            'requirements' => 'nullable|string',
            'contact_info' => 'nullable|string|max:255',
            'conditions' => 'nullable|string',
        ]);
        $validated['user_id'] = auth()->id();
        $event = Event::create($validated);

        if ($request->type === 'competition') {
            $event->competition()->create([
                'type' => $request->get('competition_type', 'other'),
                'distance' => $request->get('competition_distance'),
                'rules' => $request->get('competition_rules'),
                'registration_deadline' => $request->get('registration_deadline'),
                'registration_fee' => $request->get('registration_fee'),
                'categories' => $request->filled('categories') ? json_decode($request->categories) : null,
            ]);
        }

        return redirect()->route('events.show', $event)->with('success', 'Мероприятие создано');
    }

    public function edit(Event $event): View|RedirectResponse
    {
        if ($event->user_id !== auth()->id()) abort(403);
        $routes = Route::all();
        return view('events.edit', compact('event', 'routes'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        if ($event->user_id !== auth()->id()) abort(403);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_time' => 'required|date',
            'duration' => 'nullable|integer|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'pace' => 'nullable|string|max:50',
        ]);
        $event->update($validated);
        return redirect()->route('events.show', $event)->with('success', 'Мероприятие обновлено');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->user_id !== auth()->id()) abort(403);
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Мероприятие отменено');
    }

    public function join(Request $request, Event $event): RedirectResponse
    {
        if (!$event->hasAvailablePlaces()) {
            return back()->with('error', 'Нет свободных мест');
        }
        EventParticipant::updateOrCreate(
            ['event_id' => $event->id, 'user_id' => auth()->id()],
            ['status' => 'pending', 'comment' => $request->comment]
        );
        return back()->with('success', 'Заявка отправлена');
    }

    public function leave(Event $event): RedirectResponse
    {
        EventParticipant::where('event_id', $event->id)->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Вы вышли из мероприятия');
    }

    public function acceptParticipant(Event $event, EventParticipant $participant): RedirectResponse
    {
        if ($event->user_id !== auth()->id()) abort(403);
        $participant->update(['status' => 'accepted']);
        return back()->with('success', 'Участник принят');
    }

    public function rejectParticipant(Event $event, EventParticipant $participant): RedirectResponse
    {
        if ($event->user_id !== auth()->id()) abort(403);
        $participant->update(['status' => 'rejected']);
        return back()->with('success', 'Заявка отклонена');
    }

    public function calendar(): View
    {
        return view('events.calendar');
    }
}
