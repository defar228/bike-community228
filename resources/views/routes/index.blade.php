<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Маршруты</h1>
                @auth
                <a href="{{ route('routes.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">+ Создать маршрут</a>
                @endauth
            </div>

            <form method="GET" class="bg-white rounded-xl shadow p-4 mb-6 flex flex-wrap gap-4 items-end">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="rounded-lg border-gray-300" placeholder="Название...">
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Дистанция (км)</label>
                    <input type="number" name="distance_min" value="{{ request('distance_min') }}" placeholder="от" class="rounded-lg border-gray-300 w-20"> —
                    <input type="number" name="distance_max" value="{{ request('distance_max') }}" placeholder="до" class="rounded-lg border-gray-300 w-20">
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Сложность</label>
                    <select name="difficulty" class="rounded-lg border-gray-300">
                        <option value="">Все</option>
                        <option value="easy" {{ request('difficulty') == 'easy' ? 'selected' : '' }}>Лёгкий</option>
                        <option value="medium" {{ request('difficulty') == 'medium' ? 'selected' : '' }}>Средний</option>
                        <option value="hard" {{ request('difficulty') == 'hard' ? 'selected' : '' }}>Сложный</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Сортировка</label>
                    <select name="sort" class="rounded-lg border-gray-300">
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>По дате</option>
                        <option value="popularity" {{ request('sort') == 'popularity' ? 'selected' : '' }}>По популярности</option>
                        <option value="distance" {{ request('sort') == 'distance' ? 'selected' : '' }}>По дистанции</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Найти</button>
            </form>

            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($routes as $route)
                <a href="{{ route('routes.show', $route) }}" class="block bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                    <div class="h-36 bg-emerald-100 flex items-center justify-center">
                        <span class="text-5xl">🗺️</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900">{{ $route->title }}</h3>
                        <p class="text-sm text-gray-600 line-clamp-2">{{ Str::limit($route->description, 80) }}</p>
                        <div class="flex justify-between mt-2 text-sm text-gray-500">
                            <span>{{ $route->distance }} км</span>
                            <span>{{ $route->user->name }}</span>
                        </div>
                        @if($route->ratings_count)
                        <p class="text-sm text-amber-500 mt-1">★ {{ number_format(round($route->ratings_avg_rating ?? 0, 1), 1) }}</p>
                        @endif
                    </div>
                </a>
                @empty
                <p class="col-span-3 text-gray-500 text-center py-12">Маршруты не найдены</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $routes->links() }}</div>
        </div>
    </div>
</x-app-layout>
