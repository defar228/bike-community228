<x-app-layout>
    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Добавить локацию</h1>

            <form action="{{ route('locations.store') }}" method="POST" class="bg-white rounded-xl shadow p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Тип *</label>
                    <select name="type" class="w-full rounded-lg border-gray-300" required>
                        <option value="start_point">Точка старта</option>
                        <option value="bike_shop">Веломагазин</option>
                        <option value="repair_shop">Ремонт</option>
                        <option value="cafe">Кафе</option>
                        <option value="attraction">Достопримечательность</option>
                        <option value="other">Другое</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Название *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-lg border-gray-300" required>
                    @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Адрес</label>
                    <input type="text" name="address" value="{{ old('address') }}" class="w-full rounded-lg border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
                    <textarea name="description" rows="3" class="w-full rounded-lg border-gray-300">{{ old('description') }}</textarea>
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Добавить</button>
                    <a href="{{ route('locations.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
