<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Локации</h1>
                @auth
                <a href="{{ route('locations.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">+ Добавить локацию</a>
                @endauth
            </div>

            <form method="GET" class="bg-white rounded-xl shadow p-4 mb-6 flex flex-wrap gap-4 items-end">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="rounded-lg border-gray-300" placeholder="Название или адрес...">
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Тип</label>
                    <select name="type" class="rounded-lg border-gray-300">
                        <option value="">Все</option>
                        <option value="bike_shop">Веломагазин</option>
                        <option value="repair_shop">Ремонт</option>
                        <option value="cafe">Кафе</option>
                        <option value="start_point">Точка старта</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Найти</button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($locations as $location)
                <a href="{{ route('locations.show', $location) }}" class="block bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                    <div class="h-24 bg-emerald-100 flex items-center justify-center">
                        <span class="text-4xl">📍</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900">{{ $location->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $location->type }}</p>
                        @if($location->address)<p class="text-sm text-gray-600 truncate">{{ $location->address }}</p>@endif
                    </div>
                </a>
                @empty
                <p class="col-span-3 text-gray-500 text-center py-12">Локации не найдены</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $locations->links() }}</div>
        </div>
    </div>
</x-app-layout>
