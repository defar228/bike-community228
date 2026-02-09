<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded-lg">{{ session('success') }}</div>
            @endif

            <nav class="text-sm text-gray-500 mb-4">
                <a href="{{ route('routes.index') }}" class="hover:text-emerald-600">Маршруты</a> / {{ $route->title }}
            </nav>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-6 md:p-8">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $route->title }}</h1>
                            <p class="text-gray-600 mt-2">{{ $route->description }}</p>
                            <div class="flex flex-wrap gap-4 mt-4 text-sm text-gray-500">
                                <span>📍 {{ $route->distance }} км</span>
                                @if($route->elevation_gain)<span>⛰ {{ $route->elevation_gain }} м</span>@endif
                                <span>{{ $route->difficulty ?? '—' }}</span>
                                <span>{{ $route->surface_type ?? '—' }}</span>
                            </div>
                            <p class="mt-2">
                                <a href="{{ route('users.show', $route->user) }}" class="text-emerald-600 hover:underline">{{ $route->user->name }}</a>
                            </p>
                        </div>
                        @auth
                        <div class="flex gap-2">
                            <form action="{{ route('routes.favorite', $route) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 {{ $isFavorite ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-700' }} rounded-lg hover:opacity-80">
                                    {{ $isFavorite ? '★ В избранном' : '☆ В избранное' }}
                                </button>
                            </form>
                            @if($route->user_id === auth()->id())
                            <a href="{{ route('routes.edit', $route) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Редактировать</a>
                            <form action="{{ route('routes.destroy', $route) }}" method="POST" class="inline" onsubmit="return confirm('Удалить маршрут?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200">Удалить</button>
                            </form>
                            @endif
                        </div>
                        @endauth
                    </div>

                    @if($route->photos->isNotEmpty())
                    <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-2">
                        @foreach($route->photos as $photo)
                        <img src="{{ Storage::url($photo->path) }}" alt="" class="rounded-lg h-24 object-cover">
                        @endforeach
                    </div>
                    @endif

                    <div class="mt-8 pt-6 border-t">
                        <h3 class="font-semibold mb-4">Оценка</h3>
                        @auth
                        <form action="{{ route('ratings.store') }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="ratable_type" value="App\Models\Route">
                            <input type="hidden" name="ratable_id" value="{{ $route->id }}">
                            @for($i = 1; $i <= 5; $i++)
                            <button type="submit" name="rating" value="{{ $i }}" class="text-2xl {{ ($userRating ?? $avgRating) >= $i ? 'text-amber-400' : 'text-gray-300' }} hover:text-amber-400">★</button>
                            @endfor
                            <span class="text-sm text-gray-500">({{ $route->ratings_count }} оценок)</span>
                        </form>
                        @else
                        <p class="text-amber-500">★ {{ number_format($avgRating, 1) }} ({{ $route->ratings_count }} оценок)</p>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="mt-6 bg-white rounded-xl shadow p-6">
                <h3 class="font-semibold mb-4">Комментарии</h3>
                @auth
                <form action="{{ route('comments.store') }}" method="POST" class="mb-6">
                    @csrf
                    <input type="hidden" name="commentable_type" value="App\Models\Route">
                    <input type="hidden" name="commentable_id" value="{{ $route->id }}">
                    <textarea name="content" rows="3" class="w-full rounded-lg border-gray-300" placeholder="Ваш комментарий..." required></textarea>
                    <button type="submit" class="mt-2 px-4 py-2 bg-emerald-600 text-white rounded-lg">Отправить</button>
                </form>
                @endauth

                @foreach($route->comments->whereNull('parent_id') as $comment)
                <div class="border-b border-gray-100 py-4">
                    <div class="flex justify-between">
                        <a href="{{ route('users.show', $comment->user) }}" class="font-medium text-emerald-600">{{ $comment->user->name }}</a>
                        <span class="text-sm text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mt-1 text-gray-700">{{ $comment->content }}</p>
                    @auth
                    @if($comment->user_id === auth()->id() || auth()->user()->isModerator())
                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="inline" onsubmit="return confirm('Удалить?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-sm text-red-500 hover:underline">Удалить</button>
                    </form>
                    @endif
                    @endauth
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
