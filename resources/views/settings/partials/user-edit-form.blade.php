<section>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Изменить пользователя') }}
        </h2>
    </x-slot>

    <form method="post" action="{{ route('user.update', $user) }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="name" :value="__('Имя')"/>
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ $user->name }}"/>
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')"/>
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" value="{{ $user->email }}"/>
        </div>

        <div>
            <x-input-label for="password" :value="__('Пароль')"/>
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" value=""/>
        </div>

        <div class="flex items-center">
            <input {{$user->is_active == 1 ? 'checked' : ''}} name="checkbox" id="checkbox" type="checkbox" value="{{$user->is_active == 1 ? 1 : 0}}" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
            <label for="checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Активировать</label>
        </div>

        <div class="flex items-center gap-4 mt-2">
            <x-primary-button>{{ __('Обновить') }}</x-primary-button>

            @if (session('status') === 'user-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 5000)"
                    class="text-sm text-gray-600"
                >{{ __('Обновлено.') }}</p>
            @endif
        </div>
    </form>

</section>
