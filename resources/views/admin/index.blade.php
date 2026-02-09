<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Админ-панель</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <a href="{{ route('admin.users') }}" class="block p-6 bg-white rounded-xl shadow hover:shadow-lg">
                    <span class="text-3xl font-bold text-emerald-600">{{ $stats['users'] }}</span>
                    <p class="text-gray-600">Пользователей</p>
                </a>
                <a href="{{ route('admin.routes') }}" class="block p-6 bg-white rounded-xl shadow hover:shadow-lg">
                    <span class="text-3xl font-bold text-emerald-600">{{ $stats['routes'] }}</span>
                    <p class="text-gray-600">Маршрутов</p>
                </a>
                <a href="{{ route('admin.events') }}" class="block p-6 bg-white rounded-xl shadow hover:shadow-lg">
                    <span class="text-3xl font-bold text-emerald-600">{{ $stats['events'] }}</span>
                    <p class="text-gray-600">Мероприятий</p>
                </a>
                <a href="{{ route('admin.locations') }}" class="block p-6 bg-white rounded-xl shadow hover:shadow-lg">
                    <span class="text-3xl font-bold text-emerald-600">{{ $stats['locations'] }}</span>
                    <p class="text-gray-600">Локаций</p>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="font-semibold mb-4">Новые пользователи</h3>
                    <div class="space-y-2">
                        @foreach($recentUsers as $u)
                        <a href="{{ route('users.show', $u) }}" class="block py-2 text-emerald-600 hover:underline">{{ $u->name }}</a>
                        @endforeach
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="font-semibold mb-4">Новые маршруты</h3>
                    <div class="space-y-2">
                        @foreach($recentRoutes as $r)
                        <a href="{{ route('routes.show', $r) }}" class="block py-2 text-emerald-600 hover:underline">{{ $r->title }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
