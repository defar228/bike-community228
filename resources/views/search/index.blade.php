<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Поиск</h1>

            <form action="{{ route('search') }}" method="GET" class="mb-8">
                <div class="flex gap-2">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Маршруты, мероприятия, пользователи..."
                        class="flex-1 rounded-lg border-gray-300">
                    <select name="type" class="rounded-lg border-gray-300">
                        <option value="all" {{ $type == 'all' ? 'selected' : '' }}>Всё</option>
                        <option value="routes" {{ $type == 'routes' ? 'selected' : '' }}>Маршруты</option>
                        <option value="events" {{ $type == 'events' ? 'selected' : '' }}>Мероприятия</option>
                        <option value="locations" {{ $type == 'locations' ? 'selected' : '' }}>Локации</option>
                        <option value="users" {{ $type == 'users' ? 'selected' : '' }}>Пользователи</option>
                    </select>
                    <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg">Найти</button>
                </div>
            </form>

            @if($q)
            <div class="space-y-6">
                @if($routes->isNotEmpty())
                <section>
                    <h2 class="font-semibold text-lg mb-3">Маршруты</h2>
                    <div class="space-y-2">
                        @foreach($routes as $r)
                        <a href="{{ route('routes.show', $r) }}" class="block p-3 bg-white rounded-lg shadow hover:shadow-md">{{ $r->title }}</a>
                        @endforeach
                    </div>
                </section>
                @endif
                @if($events->isNotEmpty())
                <section>
                    <h2 class="font-semibold text-lg mb-3">Мероприятия</h2>
                    <div class="space-y-2">
                        @foreach($events as $e)
                        <a href="{{ route('events.show', $e) }}" class="block p-3 bg-white rounded-lg shadow hover:shadow-md">{{ $e->title }}</a>
                        @endforeach
                    </div>
                </section>
                @endif
                @if($locations->isNotEmpty())
                <section>
                    <h2 class="font-semibold text-lg mb-3">Локации</h2>
                    <div class="space-y-2">
                        @foreach($locations as $l)
                        <a href="{{ route('locations.show', $l) }}" class="block p-3 bg-white rounded-lg shadow hover:shadow-md">{{ $l->name }}</a>
                        @endforeach
                    </div>
                </section>
                @endif
                @if($users->isNotEmpty())
                <section>
                    <h2 class="font-semibold text-lg mb-3">Пользователи</h2>
                    <div class="space-y-2">
                        @foreach($users as $u)
                        <a href="{{ route('users.show', $u) }}" class="block p-3 bg-white rounded-lg shadow hover:shadow-md">{{ $u->name }}</a>
                        @endforeach
                    </div>
                </section>
                @endif
                @if($routes->isEmpty() && $events->isEmpty() && $locations->isEmpty() && $users->isEmpty())
                <p class="text-gray-500">Ничего не найдено</p>
                @endif
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
