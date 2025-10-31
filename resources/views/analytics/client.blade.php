<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $client->name }}
        </h2>
        @stack('links')
    </x-slot>

    <input id="fields" data-fields="{{json_encode($fields)}}" hidden>
    <input id="all-fields" data-fields="{{json_encode($fields)}}" hidden>
    <input id="token" value="{{csrf_token()}}" hidden>

    @push('links')
        <link href="/vendor/pnotify/pnotify.custom.css" rel="stylesheet" type="text/css"/>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet"/>
    @endpush

    @push('scripts')
        <script src="/js/type.js"></script>
        <script src="/js/filters.js"></script>
        <script src="/js/sort.js"></script>
        <script src="/js/search.js"></script>
        <script src="/js/columns.js"></script>
        <script src="/js/templates.js"></script>
        <script src="/js/pagination.js"></script>
        <script src="/vendor/pnotify/pnotify.custom.js"></script>
    @endpush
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
{{--                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">--}}
{{--                    <input id="fields" data-fields="{{json_encode($fields)}}" hidden>--}}
{{--                    <input id="all-fields" data-fields="{{json_encode($fields)}}" hidden>--}}
{{--                    <input id="token" value="{{csrf_token()}}" hidden>--}}

{{--                    @include('analytics.lists.tenders', ['rows' => $rows, 'fields' => $fields, 'allFields' => $allFields, 'client' => 1])--}}

{{--                    <div class="pagination">--}}
{{--                        @include('analytics.pagination', ['lastPage' => $lastPage])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

    @stack('scripts')
</x-app-layout>
