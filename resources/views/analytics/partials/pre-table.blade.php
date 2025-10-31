<div id="save-template-result" class="fixed z-10 top-0 right-0">
    <div class="bg-white p-12 m-3">
    </div>
</div>

<div id="fields-list-modal" class="fixed z-10 top-1/2 left-1/2 -translate-y-1/2 -translate-x-1/2">
    <div class="bg-white grid grid-cols-2 gap-4 p-12 border-solid border-2 border-blue-600 m-3">
        @php
            $half = intdiv(count($fields), 2) + 1;
            $fieldsDuplicate = $fields;
            $arrayParts = array_chunk($fieldsDuplicate->toArray(), $half);
        @endphp
        @foreach($arrayParts as $arrayPart)
            <div>
                @foreach($arrayPart as $field)
                    @if($field['type'] !== 'id' && $field['type'] !== 'foreign' && $field['type'] !== 'system')
                        <input type="checkbox" class="field-checkbox" name="{{$field['id']}}">
                        {{$field['title']}}
                        <br>
                    @endif
                @endforeach
            </div>
        @endforeach
        <button id="save-fields-btn" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded">
            Применить
        </button>
        <button id="reset-fields-btn" class="bg-red-400 hover:bg-red-500 text-white py-2 px-4 rounded">
            Отмена
        </button>
    </div>
</div>

<div id="columns-modal" class="fixed z-10 top-1/2 left-1/2 -translate-y-1/2 -translate-x-1/2">
    <div class="bg-white grid grid-cols-2 gap-4 p-12 border-solid border-2 border-blue-600 m-3">
        @php
            $half = intdiv(count($allFields), 2) + 1;
            $fieldsDuplicate = $allFields;
            $arrayParts = array_chunk($fieldsDuplicate->toArray(), $half);
        @endphp
        @foreach($arrayParts as $arrayPart)
            <div>
                @foreach($arrayPart as $field)
                    @if($field['type'] !== 'id' && $field['type'] !== 'foreign')
                        <input type="checkbox" class="column-checkbox" name="{{$field['id']}}">
                        {{$field['title']}}
                        <br>
                    @endif
                @endforeach
            </div>
        @endforeach
        <button id="save-columns-btn" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded">
            Применить
        </button>
        <button id="reset-columns-btn" class="bg-red-400 hover:bg-red-500 text-white py-2 px-4 rounded">
            Отмена
        </button>
    </div>
</div>

<div class="flex justify-end p-2 static header-btns">
    <button id="open-template-btn" class="px-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
             stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
        </svg>
    </button>

    <button id="save-template-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
             stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
            <polyline points="17 21 17 13 7 13 7 21"></polyline>
            <polyline points="7 3 7 8 15 8"></polyline>
        </svg>
    </button>
</div>

<div class="right-0 z-10 absolute">
    @include('analytics.partials.modals.open-template')
</div>

@include('analytics.partials.modals.save-template')

<div class="relative">
    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
        </svg>
    </div>
    <input type="search" id="search"
           class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50
                       focus:ring-blue-500 focus:border-blue-500"/>
    <button type="button" id="submit-btn"
            class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800
                        focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg text-sm px-4 py-2 font-bold">
        Поиск
    </button>
</div>

<div>
    <select id="currency-select">
        @foreach(\App\Models\Currency::all() as $currency)
            <option name="{{$currency->cur_id}}">{{$currency->abbreviation}}</option>
        @endforeach
    </select>
</div>

<div class="flex justify-end p-2 static">
    <button id="columns-btn"
            class="bg-blue-700 hover:bg-blue-800 text-white font-medium py-2 px-4 rounded">
        Настройка столбцов
    </button>
</div>

<div class="flex justify-end p-2 static">
    <button id="filters-btn"
            class="bg-blue-700 hover:bg-blue-800 text-white font-medium py-2 px-4 rounded">
        Фильтры
    </button>

    <div id="filters-modal" class="z-5 absolute">
        <div class="bg-white rounded-lg shadow-lg p-8 flex flex-col">
            <div class="active-filters">

            </div>

            <button id="fields-list-btn" class="text-blue-700 hover:text-white border border-blue-500
                            hover:bg-blue-600 text-xs px-5 py-2.5 text-center">
                Добавить поле
            </button>

            <button id="apply-filters-btn" class="text-green-700 hover:text-white border border-green-500
                                                    hover:bg-green-600 text-xs px-5 py-2.5 text-center">
                Применить
            </button>
        </div>
    </div>
</div>
