<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Аналитика!') }}
        </h2>
    </x-slot>

    <div class="py-12 flex justify-center ">
            <div class="flex flex-col w-3/4 pt-2 pb-2 border-2 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="text-center border-b-2">
                    <div>ЗА ВЧЕРА</div>
                </div>
                <div class="flex justify-around text-center mt-4 pb-4">
                    <div class="flex justify-center">{{ $daily['count'] }}<br>Аукционов</div>
                    <div class="flex justify-center">{{ str_replace('.', ',', $daily['sum']) }} руб.<br>Сумма закупки</div>
                    <div class="flex justify-center">{{ str_replace('.', ',', $daily['filament_sum']) }} руб.<br>Сумма ХШМ</div>
                    <div class="flex justify-center">{{ $daily['filament_count'] }}<br>Кол-во ХШМ</div>
                </div>
            </div>
        </div>
</x-app-layout>