<section>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Добавить пользователя') }}
        </h2>
    </x-slot>

    <form method="post" action="{{ route('user.store') }}" class="mt-6 space-y-6">
        @csrf
        <div>
            <x-input-label for="name" :value="__('Имя')"/>
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value=""/>
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')"/>
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" value=""/>
        </div>

        <div>
            <x-input-label for="password" :value="__('Пароль')"/>
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" value=""/>
        </div>
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Сохранить') }}</x-primary-button>
        </div>
    </form>

</section>
