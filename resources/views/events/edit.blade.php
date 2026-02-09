<x-app-layout>
    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Редактировать мероприятие</h1>

            <form action="{{ route('events.update', $event) }}" method="POST" class="bg-white rounded-xl shadow p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Название *</label>
                    <input type="text" name="title" value="{{ old('title', $event->title) }}" class="w-full rounded-lg border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
                    <textarea name="description" rows="4" class="w-full rounded-lg border-gray-300">{{ old('description', $event->description) }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Дата и время *</label>
                        <input type="datetime-local" name="date_time" value="{{ old('date_time', $event->date_time->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Длительность (мин)</label>
                        <input type="number" name="duration" value="{{ old('duration', $event->duration) }}" class="w-full rounded-lg border-gray-300">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Макс. участников</label>
                    <input type="number" name="max_participants" value="{{ old('max_participants', $event->max_participants) }}" class="w-full rounded-lg border-gray-300">
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Сохранить</button>
                    <a href="{{ route('events.show', $event) }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
