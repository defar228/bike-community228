<nav x-data="{ open: false }" class="bg-emerald-700 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <a href="{{ route('home') }}" class="flex items-center shrink-0 font-bold text-xl">
                    🚴 Bike Community
                </a>
                <div class="hidden sm:flex sm:items-center sm:ms-10 space-x-4">
                    <a href="{{ route('routes.index') }}" class="px-3 py-2 rounded-md hover:bg-emerald-600 {{ request()->routeIs('routes.*') ? 'bg-emerald-600' : '' }}">Маршруты</a>
                    <a href="{{ route('routes.map') }}" class="px-3 py-2 rounded-md hover:bg-emerald-600">Карта</a>
                    <a href="{{ route('events.index') }}" class="px-3 py-2 rounded-md hover:bg-emerald-600 {{ request()->routeIs('events.*') ? 'bg-emerald-600' : '' }}">Мероприятия</a>
                    <a href="{{ route('events.calendar') }}" class="px-3 py-2 rounded-md hover:bg-emerald-600">Календарь</a>
                    <a href="{{ route('locations.index') }}" class="px-3 py-2 rounded-md hover:bg-emerald-600 {{ request()->routeIs('locations.*') ? 'bg-emerald-600' : '' }}">Локации</a>
                    
                </div>
            </div>

            <div class="flex items-center gap-1">
                <form action="{{ route('search') }}" method="GET" class="hidden md:block">
                    <input type="text" name="q" placeholder="Поиск..." value="{{ request('q') }}"
                        class="rounded-lg px-3 py-1.5 text-gray-800 text-sm w-40 focus:ring-2 focus:ring-emerald-300">
                </form>

                @auth
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md hover:bg-emerald-600 {{ request()->routeIs('dashboard') ? 'bg-emerald-600' : '' }}">Кабинет</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="px-3 py-2 rounded-md hover:bg-emerald-600 {{ request()->routeIs('admin.*') ? 'bg-emerald-600' : '' }}">Админ</a>
                    @endif
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 rounded-md hover:bg-emerald-600">
                                @if(auth()->user()->avatar ?? null)
                                    <img src="{{ Storage::url(auth()->user()->avatar) }}" class="h-8 w-8 rounded-full object-cover mr-2" alt="">
                                @else
                                    <span class="h-8 w-8 rounded-full bg-emerald-500 flex items-center justify-center mr-2 text-sm font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                @endif
                                {{ auth()->user()->name }}
                                <svg class="fill-current h-4 w-4 ml-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('users.show', auth()->user())">Мой профиль</x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')">Настройки</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Выйти</x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-md hover:bg-emerald-600">Вход</a>
                    <a href="{{ route('register') }}" class="px-3 py-2 rounded-md bg-white text-emerald-700 hover:bg-emerald-100 font-medium">Регистрация</a>
                @endauth
            </div>

            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="p-2 rounded-md hover:bg-emerald-600">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-cloak class="sm:hidden border-t border-emerald-600">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('routes.index') }}" class="block px-4 py-2 hover:bg-emerald-600">Маршруты</a>
            <a href="{{ route('events.index') }}" class="block px-4 py-2 hover:bg-emerald-600">Мероприятия</a>
            <a href="{{ route('locations.index') }}" class="block px-4 py-2 hover:bg-emerald-600">Локации</a>
            <a href="{{ route('search') }}" class="block px-4 py-2 hover:bg-emerald-600">Поиск</a>
            @auth
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-emerald-600">Кабинет</a>
            @else
                <a href="{{ route('login') }}" class="block px-4 py-2 hover:bg-emerald-600">Вход</a>
                <a href="{{ route('register') }}" class="block px-4 py-2 hover:bg-emerald-600">Регистрация</a>
            @endauth
        </div>
    </div>
</nav>
