<x-app-layout>
    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Редактировать маршрут</h1>

            <form action="{{ route('routes.update', $route) }}" method="POST" class="bg-white rounded-xl shadow p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Название *</label>
                    <input type="text" name="title" value="{{ old('title', $route->title) }}" class="w-full rounded-lg border-gray-300" required>
                    @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Описание *</label>
                    <textarea name="description" rows="4" class="w-full rounded-lg border-gray-300" required>{{ old('description', $route->description) }}</textarea>
                    @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Тип</label>
                        <select name="type" class="w-full rounded-lg border-gray-300">
                            <option value="loop" {{ old('type', $route->type) == 'loop' ? 'selected' : '' }}>Кольцевой</option>
                            <option value="linear" {{ old('type', $route->type) == 'linear' ? 'selected' : '' }}>Линейный</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Дистанция (км)</label>
                        <input type="number" name="distance" step="0.1" value="{{ old('distance', $route->distance) }}" class="w-full rounded-lg border-gray-300">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Набор высоты (м)</label>
                        <input type="number" name="elevation_gain" value="{{ old('elevation_gain', $route->elevation_gain) }}" class="w-full rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Сложность</label>
                        <select name="difficulty" class="w-full rounded-lg border-gray-300">
                            <option value="">—</option>
                            <option value="easy" {{ old('difficulty', $route->difficulty) == 'easy' ? 'selected' : '' }}>Лёгкий</option>
                            <option value="medium" {{ old('difficulty', $route->difficulty) == 'medium' ? 'selected' : '' }}>Средний</option>
                            <option value="hard" {{ old('difficulty', $route->difficulty) == 'hard' ? 'selected' : '' }}>Сложный</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Сохранить</button>
                    <a href="{{ route('routes.show', $route) }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
