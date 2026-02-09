<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-6 md:p-8">
                    <div class="flex flex-col md:flex-row gap-6">
                        <div>
                            @if($user->avatar)
                                <img src="{{ Storage::url($user->avatar) }}" alt="" class="w-24 h-24 rounded-full object-cover">
                            @else
                                <div class="w-24 h-24 rounded-full bg-emerald-100 flex items-center justify-center text-3xl font-bold text-emerald-700">{{ substr($user->name, 0, 1) }}</div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                            @if($user->city)<p class="text-gray-600">📍 {{ $user->city }}</p>@endif
                            @if($user->about)<p class="mt-2 text-gray-600">{{ $user->about }}</p>@endif
                            <p class="text-sm text-gray-400 mt-2">На сайте с {{ $user->created_at->format('d.m.Y') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                        <div class="p-4 bg-emerald-50 rounded-lg text-center">
                            <span class="text-2xl font-bold text-emerald-600">{{ $stats['routes_count'] }}</span>
                            <p class="text-sm text-gray-600">Маршрутов</p>
                        </div>
                        <div class="p-4 bg-emerald-50 rounded-lg text-center">
                            <span class="text-2xl font-bold text-emerald-600">{{ $stats['completed_count'] }}</span>
                            <p class="text-sm text-gray-600">Пройдено</p>
                        </div>
                        <div class="p-4 bg-emerald-50 rounded-lg text-center">
                            <span class="text-2xl font-bold text-emerald-600">{{ $stats['total_distance'] }}</span>
                            <p class="text-sm text-gray-600">км всего</p>
                        </div>
                        <div class="p-4 bg-emerald-50 rounded-lg text-center">
                            <span class="text-2xl font-bold text-emerald-600">{{ $stats['events_count'] }}</span>
                            <p class="text-sm text-gray-600">Мероприятий</p>
                        </div>
                    </div>

                    @if($recentRoutes->isNotEmpty())
                    <div class="mt-8 pt-6 border-t">
                        <h3 class="font-semibold mb-4">Маршруты</h3>
                        <div class="space-y-2">
                            @foreach($recentRoutes as $r)
                            <a href="{{ route('routes.show', $r) }}" class="block p-3 bg-gray-50 rounded-lg hover:bg-emerald-50">{{ $r->title }}</a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
