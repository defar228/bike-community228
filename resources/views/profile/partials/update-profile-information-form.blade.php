<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Профиль</h2>
        <p class="mt-1 text-sm text-gray-600">Обновите данные профиля</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="avatar" :value="__('Аватар')" />
            @if($user->avatar)
                <img src="{{ Storage::url($user->avatar) }}" class="h-16 w-16 rounded-full object-cover mt-2">
            @endif
            <input id="avatar" name="avatar" type="file" accept="image/*" class="mt-2 block w-full text-sm">
        </div>

        <div>
            <x-input-label for="name" :value="__('Имя')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="city" :value="__('Город')" />
            <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city', $user->city)" />
        </div>

        <div>
            <x-input-label for="birth_date" :value="__('Дата рождения')" />
            <x-text-input id="birth_date" name="birth_date" type="date" class="mt-1 block w-full" :value="old('birth_date', $user->birth_date?->format('Y-m-d'))" />
        </div>

        <div>
            <x-input-label for="about" :value="__('О себе')" />
            <textarea id="about" name="about" rows="3" class="mt-1 block w-full rounded-lg border-gray-300">{{ old('about', $user->about) }}</textarea>
        </div>

        <div>
            <x-input-label :value="__('Тип велосипеда')" />
            <div class="mt-2 flex flex-wrap gap-2">
                @foreach(['road' => 'Шоссейный', 'mountain' => 'МТБ', 'gravel' => 'Гравийный', 'city' => 'Городской', 'touring' => 'Туристический', 'bmx' => 'BMX', 'other' => 'Другое'] as $k => $v)
                <label class="inline-flex items-center">
                    <input type="checkbox" name="bike_types[]" value="{{ $k }}" {{ in_array($k, old('bike_types', $user->bike_types ?? [])) ? 'checked' : '' }} class="rounded border-gray-300">
                    <span class="ml-2 text-sm">{{ $v }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <div>
            <x-input-label for="skill_level" :value="__('Уровень подготовки')" />
            <select id="skill_level" name="skill_level" class="mt-1 block w-full rounded-lg border-gray-300">
                <option value="">—</option>
                <option value="beginner" {{ old('skill_level', $user->skill_level) == 'beginner' ? 'selected' : '' }}>Новичок</option>
                <option value="amateur" {{ old('skill_level', $user->skill_level) == 'amateur' ? 'selected' : '' }}>Любитель</option>
                <option value="advanced" {{ old('skill_level', $user->skill_level) == 'advanced' ? 'selected' : '' }}>Продвинутый</option>
                <option value="professional" {{ old('skill_level', $user->skill_level) == 'professional' ? 'selected' : '' }}>Профессионал</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <x-input-label for="avg_speed" :value="__('Средняя скорость км/ч')" />
                <x-text-input id="avg_speed" name="avg_speed" type="number" class="mt-1 block w-full" :value="old('avg_speed', $user->avg_speed)" />
            </div>
            <div>
                <x-input-label for="preferred_distance" :value="__('Предпочитаемая дистанция км')" />
                <x-text-input id="preferred_distance" name="preferred_distance" type="number" class="mt-1 block w-full" :value="old('preferred_distance', $user->preferred_distance)" />
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Сохранить</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600">Сохранено</p>
            @endif
        </div>
    </form>
</section>
