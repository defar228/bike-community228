<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-gray-500 mb-4">
                <a href="{{ route('locations.index') }}" class="hover:text-emerald-600">Локации</a> / {{ $location->name }}
            </nav>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-6 md:p-8">
                    <div class="flex flex-col md:flex-row md:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $location->name }}</h1>
                            <p class="text-gray-600 mt-2">{{ $location->description }}</p>
                            <div class="mt-4 space-y-1 text-sm text-gray-600">
                                @if($location->address)<p>📍 {{ $location->address }}</p>@endif
                                @if($location->working_hours)<p>🕐 {{ $location->working_hours }}</p>@endif
                                @if($location->contacts)<p>📞 {{ $location->contacts }}</p>@endif
                            </div>
                        </div>
                        @auth
                        @if($location->user_id === auth()->id())
                        <div>
                            <a href="{{ route('locations.edit', $location) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Редактировать</a>
                            <form action="{{ route('locations.destroy', $location) }}" method="POST" class="inline ml-2" onsubmit="return confirm('Удалить?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-100 text-red-700 rounded-lg">Удалить</button>
                            </form>
                        </div>
                        @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
