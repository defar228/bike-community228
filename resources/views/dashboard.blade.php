<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Личный кабинет</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if(session('success'))
                <div class="p-4 bg-emerald-100 text-emerald-800 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <a href="{{ route('users.show', auth()->user()) }}" class="block p-4 bg-white rounded-xl shadow hover:shadow-lg">
                    <span class="text-2xl font-bold text-emerald-600">{{ auth()->user()->routes()->count() }}</span>
                    <p class="text-gray-600">Мои маршруты</p>
                </a>
                <div class="p-4 bg-white rounded-xl shadow">
                    <span class="text-2xl font-bold text-emerald-600">{{ auth()->user()->completedRoutesCount() }}</span>
                    <p class="text-gray-600">Пройдено</p>
                </div>
                <div class="p-4 bg-white rounded-xl shadow">
                    <span class="text-2xl font-bold text-emerald-600">{{ round(auth()->user()->totalDistance(), 0) }}</span>
                    <p class="text-gray-600">км всего</p>
                </div>
                <div class="p-4 bg-white rounded-xl shadow">
                    <span class="text-2xl font-bold text-emerald-600">{{ auth()->user()->eventsCount() }}</span>
                    <p class="text-gray-600">Мероприятий</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-4 border-b flex gap-2">
                    <a href="{{ route('dashboard') }}?filter=all" class="px-3 py-1 rounded {{ request('filter', 'all') == 'all' ? 'bg-emerald-100 text-emerald-700' : '' }}">Все</a>
                    <a href="{{ route('dashboard') }}?filter=pending" class="px-3 py-1 rounded {{ request('filter') == 'pending' ? 'bg-emerald-100 text-emerald-700' : '' }}">Ожидают</a>
                    <a href="{{ route('dashboard') }}?filter=accepted" class="px-3 py-1 rounded {{ request('filter') == 'accepted' ? 'bg-emerald-100 text-emerald-700' : '' }}">Приняты</a>
                </div>
                <div class="p-6">
                    <h3 class="font-semibold mb-4">Мои заявки</h3>
                    @forelse($myApplications as $app)
                    <div class="flex justify-between items-center py-3 border-b last:border-0">
                        <div>
                            <a href="{{ route('events.show', $app->event) }}" class="font-medium text-emerald-600">{{ $app->event->title }}</a>
                            <p class="text-sm text-gray-500">{{ $app->event->date_time->format('d.m.Y H:i') }}</p>
                        </div>
                        <span class="px-2 py-1 text-sm rounded {{ $app->status === 'accepted' ? 'bg-emerald-100 text-emerald-700' : ($app->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                            {{ $app->status }}
                        </span>
                    </div>
                    @empty
                    <p class="text-gray-500">Нет заявок</p>
                    @endforelse
                    {{ $myApplications->links() }}
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="font-semibold mb-4">Мои маршруты</h3>
                    @forelse($myRoutes as $r)
                    <a href="{{ route('routes.show', $r) }}" class="block py-2 text-emerald-600 hover:underline">{{ $r->title }}</a>
                    @empty
                    <p class="text-gray-500">Нет маршрутов</p>
                    @endforelse
                    <a href="{{ route('routes.create') }}" class="inline-block mt-4 text-sm text-emerald-600 hover:underline">+ Создать маршрут</a>
                </div>
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="font-semibold mb-4">Избранные маршруты</h3>
                    @forelse($favoriteRoutes as $r)
                    <a href="{{ route('routes.show', $r) }}" class="block py-2 text-emerald-600 hover:underline">{{ $r->title }}</a>
                    @empty
                    <p class="text-gray-500">Нет избранных</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
