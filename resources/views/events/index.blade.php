<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Мероприятия</h1>
                @auth
                <a href="{{ route('events.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">+ Создать мероприятие</a>
                @endauth
            </div>

            <form method="GET" class="bg-white rounded-xl shadow p-4 mb-6 flex flex-wrap gap-4 items-end">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="rounded-lg border-gray-300" placeholder="Название...">
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Тип</label>
                    <select name="type" class="rounded-lg border-gray-300">
                        <option value="">Все</option>
                        <option value="group_ride" {{ request('type') == 'group_ride' ? 'selected' : '' }}>Совместная поездка</option>
                        <option value="competition" {{ request('type') == 'competition' ? 'selected' : '' }}>Соревнование</option>
                        <option value="training" {{ request('type') == 'training' ? 'selected' : '' }}>Тренировка</option>
                        <option value="meetup" {{ request('type') == 'meetup' ? 'selected' : '' }}>Встреча</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Найти</button>
            </form>

            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($events as $event)
                <a href="{{ route('events.show', $event) }}" class="block bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                    <div class="p-4 border-b bg-emerald-50">
                        <span class="text-xs font-medium text-emerald-700 uppercase">{{ [
                            'group_ride' => 'Поездка',
                            'competition' => 'Соревнование',
                            'training' => 'Тренировка',
                            'meetup' => 'Встреча'
                        ][$event->type] ?? $event->type }}</span>
                        <h3 class="font-semibold text-gray-900 mt-1">{{ $event->title }}</h3>
                    </div>
                    <div class="p-4">
                        <p class="text-sm text-gray-600">{{ $event->date_time->format('d.m.Y H:i') }}</p>
                        <p class="text-sm text-gray-500">{{ $event->user->name }}</p>
                        @if($event->max_participants)
                        <p class="text-sm text-gray-500 mt-1">{{ $event->accepted_participants_count }}/{{ $event->max_participants }} участников</p>
                        @endif
                    </div>
                </a>
                @empty
                <p class="col-span-3 text-gray-500 text-center py-12">Мероприятия не найдены</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $events->links() }}</div>
        </div>
    </div>
</x-app-layout>
