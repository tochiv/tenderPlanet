<section>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Добавить тендера') }}
        </h2>
    </x-slot>
    <div>
        <form method="post" action="{{ route('tenders.store') }}" class="space-y-3">
            @csrf
            <div>
                <x-input-label for="tenders" :value="__('Тендера')"/>
                <x-text-area id="name" name="tenders" type="text" class="mt-1 block w-[450px]" value="" required/>
            </div>
{{--            <div class="w-[450px]">--}}
{{--                <label for="countries"--}}
{{--                       class="block mb-2 text-sm font-medium text-gray-900">Диллер</label>--}}
{{--                <select name="dealer" id="countries"--}}
{{--                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">--}}
{{--                    <option selected disabled>Выберите Дилера</option>--}}
{{--                    @foreach($dealers as $dealer)--}}
{{--                        <option value="{{ $dealer->id }}">{{ $dealer->name }}</option>--}}
{{--                    @endforeach--}}

{{--                </select>--}}
{{--            </div>--}}
            <div class="w-[450px]">
                <label for="source"
                       class="block mb-2 text-sm font-medium text-gray-900 ">Источник</label>
                <select name="source" required id="source"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    <option value="" selected disabled>Выберите Источник</option>
                    @foreach($sources as $source)
                        <option value="{{ $source->id }}">{{ $source->name }}</option>
                    @endforeach
                </select>
            </div>
{{--            <div class="flex items-center mb-4">--}}
{{--                <input id="default-checkbox" name="checkedDealer" type="checkbox" value="1"--}}
{{--                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">--}}
{{--                <label for="default-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Тендер--}}
{{--                    подготовлен диллером</label>--}}
{{--            </div>--}}
            <div class="flex items-center gap-4">
                <x-primary-button>{{ __('Сохранить') }}</x-primary-button>
            </div>
        </form>
    </div>
</section>

<script>

</script>
