<x-app-layout>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet"/>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $title }}
        </h2>
    </x-slot>

    <input id="fields" data-fields="{{json_encode($fields)}}" hidden>
    <input id="all-fields" data-fields="{{json_encode($allFields)}}" hidden>
    <input id="token" value="{{csrf_token()}}" hidden>

    <input id="currencies" data-currencies="{{json_encode(\App\Models\Currency::all())}}" hidden>

    @include('analytics.lists.' . $page_id, ['rows' => $rows, 'fields' => $fields, 'allFields' => $allFields])

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
        <script src="/js/pagination.js"></script>
        <script src="/js/filters.js"></script>
        <script src="/js/sort.js"></script>
        <script src="/js/search.js"></script>
        <script src="/js/columns.js"></script>
        <script src="/js/templates.js"></script>
        <script src="/js/type.js"></script>
        <script src="/js/currencies.js"></script>
        <script src="/vendor/pnotify/pnotify.custom.js"></script>
    @endpush

    <div class="pagination">
        @include('analytics.pagination', ['lastPage' => $lastPage])
    </div>

    @stack('scripts')
</x-app-layout>

