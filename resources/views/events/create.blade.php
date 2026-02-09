<x-app-layout>
    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Создать мероприятие</h1>

            <form action="{{ route('events.store') }}" method="POST" class="bg-white rounded-xl shadow p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Тип *</label>
                    <select name="type" id="eventType" class="w-full rounded-lg border-gray-300">
                        <option value="group_ride">Совместная поездка</option>
                        <option value="competition">Соревнование</option>
                        <option value="training">Тренировка</option>
                        <option value="meetup">Встреча</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Название *</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-lg border-gray-300" required>
                    @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
                    <textarea name="description" rows="4" class="w-full rounded-lg border-gray-300">{{ old('description') }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Дата и время *</label>
                        <input type="datetime-local" name="date_time" value="{{ old('date_time') }}" class="w-full rounded-lg border-gray-300" required>
                        @error('date_time')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Длительность (мин)</label>
                        <input type="number" name="duration" value="{{ old('duration') }}" class="w-full rounded-lg border-gray-300">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Макс. участников</label>
                    <input type="number" name="max_participants" value="{{ old('max_participants') }}" class="w-full rounded-lg border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Маршрут</label>
                    <select name="route_id" class="w-full rounded-lg border-gray-300">
                        <option value="">—</option>
                        @foreach($routes as $r)
                        <option value="{{ $r->id }}" {{ old('route_id') == $r->id ? 'selected' : '' }}>{{ $r->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Создать</button>
                    <a href="{{ route('events.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
