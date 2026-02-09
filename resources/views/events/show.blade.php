<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded-lg">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">{{ session('error') }}</div>
            @endif

            <nav class="text-sm text-gray-500 mb-4">
                <a href="{{ route('events.index') }}" class="hover:text-emerald-600">Мероприятия</a> / {{ $event->title }}
            </nav>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-6 md:p-8">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                        <div>
                            <span class="text-xs font-medium text-emerald-700 uppercase">{{ [
                                'group_ride' => 'Совместная поездка',
                                'competition' => 'Соревнование',
                                'training' => 'Тренировка',
                                'meetup' => 'Встреча'
                            ][$event->type] ?? $event->type }}</span>
                            <h1 class="text-2xl font-bold text-gray-900 mt-1">{{ $event->title }}</h1>
                            <p class="text-gray-600 mt-2">{{ $event->description }}</p>
                            <div class="mt-4 space-y-1 text-sm text-gray-600">
                                <p>📅 {{ $event->date_time->format('d.m.Y H:i') }}</p>
                                @if($event->duration)<p>⏱ {{ $event->duration }} мин</p>@endif
                                @if($event->location && isset($event->location['address']))<p>📍 {{ $event->location['address'] }}</p>@endif
                                <p>Организатор: <a href="{{ route('users.show', $event->user) }}" class="text-emerald-600 hover:underline">{{ $event->user->name }}</a></p>
                            </div>
                        </div>
                        @auth
                        <div>
                            @if($isParticipant)
                                @if($isParticipant->status === 'pending')
                                    <span class="inline-block px-4 py-2 bg-amber-100 text-amber-800 rounded-lg">Ожидает подтверждения</span>
                                    <form action="{{ route('events.leave', $event) }}" method="POST" class="inline ml-2">
                                        @csrf
                                        <button type="submit" class="text-sm text-red-500 hover:underline">Отменить заявку</button>
                                    </form>
                                @elseif($isParticipant->status === 'accepted')
                                    <span class="inline-block px-4 py-2 bg-emerald-100 text-emerald-800 rounded-lg">Вы участвуете</span>
                                    <form action="{{ route('events.leave', $event) }}" method="POST" class="inline ml-2">
                                        @csrf
                                        <button type="submit" class="text-sm text-red-500 hover:underline">Выйти</button>
                                    </form>
                                @endif
                            @else
                                @if($event->hasAvailablePlaces())
                                <form action="{{ route('events.join', $event) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Записаться</button>
                                </form>
                                @else
                                <span class="inline-block px-4 py-2 bg-gray-200 text-gray-600 rounded-lg">Нет мест</span>
                                @endif
                            @endif

                            @if($event->user_id === auth()->id())
                            <div class="mt-2">
                                <a href="{{ route('events.edit', $event) }}" class="text-emerald-600 hover:underline">Редактировать</a>
                                <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Отменить мероприятие?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline ml-2">Отменить</button>
                                </form>
                            </div>
                            @endif
                        </div>
                        @endauth
                    </div>

                    @if($event->user_id === auth()->id() && $event->participants->isNotEmpty())
                    <div class="mt-8 pt-6 border-t">
                        <h3 class="font-semibold mb-4">Заявки</h3>
                        <div class="space-y-2">
                            @foreach($event->participants as $p)
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <a href="{{ route('users.show', $p->user) }}" class="font-medium text-emerald-600">{{ $p->user->name }}</a>
                                    @if($p->comment)<p class="text-sm text-gray-500">{{ $p->comment }}</p>@endif
                                </div>
                                <div>
                                    <span class="text-sm {{ $p->status === 'accepted' ? 'text-emerald-600' : ($p->status === 'rejected' ? 'text-red-600' : 'text-amber-600') }}">{{ $p->status }}</span>
                                    @if($p->status === 'pending')
                                    <form action="{{ route('events.accept-participant', [$event, $p]) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-emerald-600 text-sm hover:underline ml-1">Принять</button>
                                    </form>
                                    <form action="{{ route('events.reject-participant', [$event, $p]) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-red-500 text-sm hover:underline ml-1">Отклонить</button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
