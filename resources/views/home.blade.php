<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded-lg">{{ session('success') }}</div>
            @endif

            <section class="mb-12">
                <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl p-8 md:p-12 text-white">
                    <h1 class="text-3xl md:text-4xl font-bold mb-4">Веб-сообщество для велосипедистов</h1>
                    <p class="text-lg opacity-90 mb-6">Находите маршруты, участвуйте в совместных поездках и соревнованиях</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('routes.index') }}" class="px-6 py-3 bg-white text-emerald-700 font-semibold rounded-lg hover:bg-emerald-50 transition">Маршруты</a>
                        <a href="{{ route('events.index') }}" class="px-6 py-3 bg-emerald-500 text-white font-semibold rounded-lg hover:bg-emerald-400 transition">Мероприятия</a>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="bg-white rounded-xl shadow p-6 text-center">
                    <span class="text-4xl font-bold text-emerald-600">{{ $stats['routes'] ?? 0 }}</span>
                    <p class="text-gray-600 mt-2">Маршрутов</p>
                </div>
                <div class="bg-white rounded-xl shadow p-6 text-center">
                    <span class="text-4xl font-bold text-emerald-600">{{ $stats['events'] ?? 0 }}</span>
                    <p class="text-gray-600 mt-2">Мероприятий</p>
                </div>
                <div class="bg-white rounded-xl shadow p-6 text-center">
                    <span class="text-4xl font-bold text-emerald-600">{{ $stats['users'] ?? 0 }}</span>
                    <p class="text-gray-600 mt-2">Участников</p>
                </div>
            </section>

            @if($upcomingEvents->isNotEmpty())
            <section class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Ближайшие мероприятия</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($upcomingEvents as $event)
                    <a href="{{ route('events.show', $event) }}" class="block bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                        <div class="p-4 border-b bg-emerald-50">
                            <span class="text-xs font-medium text-emerald-700 uppercase">{{ $event->type }}</span>
                            <h3 class="font-semibold text-gray-900">{{ $event->title }}</h3>
                        </div>
                        <div class="p-4">
                            <p class="text-sm text-gray-600">{{ $event->date_time->format('d.m.Y H:i') }}</p>
                            <p class="text-sm text-gray-500">{{ $event->user->name }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
                <a href="{{ route('events.index') }}" class="inline-block mt-4 text-emerald-600 font-medium hover:underline">Все мероприятия →</a>
            </section>
            @endif

            <section class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Популярные маршруты</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($popularRoutes as $route)
                    <a href="{{ route('routes.show', $route) }}" class="block bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                        <div class="h-32 bg-emerald-100 flex items-center justify-center">
                            <span class="text-4xl">🗺️</span>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900">{{ $route->title }}</h3>
                            <p class="text-sm text-gray-600">{{ $route->distance }} км · {{ $route->difficulty ?? '—' }}</p>
                            <p class="text-sm text-gray-500">{{ $route->user->name }}</p>
                        </div>
                    </a>
                    @empty
                    <p class="text-gray-500 col-span-3">Маршруты пока не добавлены</p>
                    @endforelse
                </div>
                <a href="{{ route('routes.index') }}" class="inline-block mt-4 text-emerald-600 font-medium hover:underline">Все маршруты →</a>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Новые маршруты</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($recentRoutes as $route)
                    <a href="{{ route('routes.show', $route) }}" class="block bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                        <div class="h-24 bg-gray-100 flex items-center justify-center">
                            <span class="text-3xl">🚴</span>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900">{{ $route->title }}</h3>
                            <p class="text-sm text-gray-500">{{ $route->created_at->diffForHumans() }}</p>
                        </div>
                    </a>
                    @empty
                    <p class="text-gray-500 col-span-3">Маршруты пока не добавлены</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
