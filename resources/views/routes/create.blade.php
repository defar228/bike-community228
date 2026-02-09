<x-app-layout>
    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Создать маршрут</h1>

            <form action="{{ route('routes.store') }}" method="POST" class="bg-white rounded-xl shadow p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Название *</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-lg border-gray-300" required>
                    @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Описание *</label>
                    <textarea name="description" rows="4" class="w-full rounded-lg border-gray-300" required>{{ old('description') }}</textarea>
                    @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Тип</label>
                        <select name="type" class="w-full rounded-lg border-gray-300">
                            <option value="loop" {{ old('type') == 'loop' ? 'selected' : '' }}>Кольцевой</option>
                            <option value="linear" {{ old('type') == 'linear' ? 'selected' : '' }}>Линейный</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Дистанция (км)</label>
                        <input type="number" name="distance" step="0.1" value="{{ old('distance') }}" class="w-full rounded-lg border-gray-300">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Набор высоты (м)</label>
                        <input type="number" name="elevation_gain" value="{{ old('elevation_gain') }}" class="w-full rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Сложность</label>
                        <select name="difficulty" class="w-full rounded-lg border-gray-300">
                            <option value="">—</option>
                            <option value="easy">Лёгкий</option>
                            <option value="Средняя">Средний</option>
                            <option value="hard">Сложный</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Покрытие</label>
                        <input type="text" name="surface_type" value="{{ old('surface_type') }}" placeholder="асфальт, грунт..." class="w-full rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Город</label>
                        <input type="text" name="city" value="{{ old('city') }}" class="w-full rounded-lg border-gray-300">
                    </div>
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Создать</button>
                    <a href="{{ route('routes.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
