<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $client->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg flex justify-around">
                <div>
                    <h2>
                        ИНН: {{ $client->INN }}
                    </h2>
                    <h2>
                        КПП: {{ $client->KPP }}
                    </h2>
                    <h2>
                        ОГРН: {{ $client->OGRN }}
                    </h2>
                </div>
                <div>
                    <h2>
                        Краткое название: {{ $client->short_name }}
                    </h2>
                    <h2>
                        Адрес: {{ $client->address }}
                    </h2>
                    <h2>
                        Руководитель: {{ $client->director_name }}
                    </h2>
                    <h2>
                        Должность: {{ $client->director_post }}
                    </h2>
                </div>
            </div>
        </div>
    </div>

{{--    <div class="py-6">--}}
{{--        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">--}}
{{--            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">--}}
{{--                @include('analytics.tenders', ['rows' => $rows, 'fields' => $fields])--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    @stack('scripts')--}}
</x-app-layout>
