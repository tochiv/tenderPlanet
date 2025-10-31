<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Тендер') . ' №' . (is_null($tender) ? $tempProducts->number : $tender->number) }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4">
                <div class="flex">
                    <div class="flex flex-col w-4/5 bg-white p-4 sm:rounded-lg shadow">
                        <div class="flex justify-between w-full">
                            <div class="flex flex-col">
                                <span>
                                    Номер тендера: <strong>{{ (is_null($tender) ? $tempProducts->number : $tender->number) }} </strong> <x-green-dot
                                        style="background-color: {{ (is_null($tender) ? $tempProducts->number : $tender->status->color) }}"></x-green-dot>{{($tender->closed == 1 ? '- Закрыт' : '')}}
                                </span>
                                <span style="display: flex">Источник:
                                    <a class="flex underline decoration-black-500 self-center ml-1" target="_blank" href="{{ $tender->source->link . $tender->number }}">
                                    <span>{{ $tender->source->name }}</span>
                                    <svg class="opacity-50 self-center mt-1 ml-1" style="height: 16px" aria-hidden="true" fill="none"
                                         stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"
                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </a>
                                </span>
                                <div class="mt-1">
                                    @if($tender->state_id == 4)
                                        <span
                                            style="background-color: {{ $tender->state->color }}; color: white; font-size: 15px"
                                            class="mr-2 px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">
                                            <strong>{{ $tender->state->state }}</strong>
                                        </span>
                                    @elseif($tender->state_id == 3)
                                        <span
                                            style="background-color: {{ $tender->state->color }}; color: white; font-size: 15px"
                                            class="mr-2 px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">
                                            <strong>{{ $tender->state->state }}</strong>
                                        </span>
                                    @elseif($tender->state_id == 2)
                                        <span
                                            style="background-color: {{ $tender->state->color }}; color: white; font-size: 15px"
                                            class="mr-2 px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">
                                            <strong>{{ $tender->state->state }}</strong>
                                        </span>
                                    @else
                                        <span style="background-color: {{ $tender->state->color }}; color: white; font-size: 15px"
                                              class="mr-2 px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">
                                            <strong>{{ $tender->state->state }}</strong>
                                        </span>
                                    @endif
                                    @if($tender->xml_id == 0)
                                            <span title="Не передан в 1C" style="cursor: pointer; background-color: #ff5349; color: white; font-size: 15px"
                                                  class="mr-2 px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">
                                            <strong>Статус 1С</strong>
                                        </span>
                                        @else
                                            <span title="Передан в 1С" style="cursor: pointer; background-color: #00ff38; color: white; font-size: 15px"
                                                  class="mr-2 px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">
                                            <strong>Статус 1С</strong>
                                        </span>
                                    @endif

                                </div>
                                <hr class="mt-2" style="border-width: 1.5px;">
                                <span>
                                     @if($tender->clients->count() > 1)
                                    <details>
                                        <summary>
                                            Контрагент: <a
                                                class="underline decoration-black-500"
                                                href="{{ route('client.show', $tender->clients[0]->id) }}">{{ $tender->clients[0]->short_name }} </a><br>
                                        </summary>

                                            @foreach($tender->clients as $client)
                                                <a class="underline decoration-black-500"
                                                    href="{{ route('client.show', $client->id) }}">
                                                    {{ $client->short_name }}
                                                </a><br>
                                            @endforeach
                                        </details>
                                    @else
                                        Контрагент: <a
                                            class="underline decoration-black-500"
                                            href="{{ route('client.show', $tender->clients[0]->id) }}">{{ $tender->clients[0]->short_name }} </a><br>
                                    @endif
                                    ИНН: {{ $tender->clients[0]->INN }}<br>
                                    Регион: {{ $tender->region }}<br>
                                </span>
                                @if($tender->status_id != 6)
                                <hr class="mt-2" style="border-width: 1.5px;">
                                    <h1 class="mt-2">Привязка к номенклатуре Footberg</h1>
                                    <div>
                                        <form class="mt-2" method="GET" action="{{ route('tender.filter', $tender->number) }}">
                                            <div class="flex items-center mb-4">
                                                <input id="default-checkbox" name="related" type="checkbox" value="1" @if(isset($related)) checked @endif
                                                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                                <label for="default-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                    Привязана
                                                </label>
                                            </div>
                                            <div class="flex items-center mb-2">
                                                <input id="default-checkbox" name="unrelated" type="checkbox" value="1" @if(isset($unrelated)) checked @endif
                                                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                                <label for="default-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                    Не привязана
                                                </label>
                                            </div>
                                            <div class="flex items-center gap-4">
                                                <x-primary-button>{{ __('Показать') }}</x-primary-button>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            </div>
                            @if($tender->winner)
                                <div>
                                    Наименование победителя: {{$tender->winner->short_name}}<br>
                                    ИНН Победителя: {{$tender->winner->INN }}<br>
                                    Адрес: {{$tender->winner->address }}<br>
                                </div>
                            @endif
                            <div>
                                <span>
                                    Начальная цена: <strong>{{ number_format(floatval($tender->price_plan), 2, ',', ' ') }}</strong><br>
                                    Фактическая цена: <strong>{{($tender->closed == 1 ? $tender->fact_price : '')}}</strong> <br>

                                    Размещено: <strong>{{ explode(' ', $tender->date_start)[0] . ' ' . ((explode(' ', $tender->date_start)[1]) ?? '00:00') }}</strong><br>
{{--                                    Обновлено: <strong>{{ explode(' ', $tender->date_end)[0] . ' ' . ((explode(' ', $tender->date_end)[1]) ??  '00:00') }}</strong><br>--}}
                                    Дата подведения итогов: <strong>{{ explode(' ', $tender->date_final)[0] . ' ' . ((explode(' ', $tender->date_final)[1]) ??  '00:00') }}</strong><br>
                                    Импортировано: <strong>{{ date('d.m.Y H:i', strtotime($tender->updated_at)) }}</strong><br>
                                    @if($tender->closed == 1)
                                        Зыкрыт: <strong>{{ date('d.m.Y H:i', strtotime($tender->updated_at)) }}</strong><br>
                                    @endif
                                </span>
                            </div>
                        </div>
                        @if($tender->status_id == 4)
                            <form class="mt-2" action="{{ route('tempProduct.claim', $tender) }}" method="POST">
                                @csrf
                                <x-primary-button>Подтвердить</x-primary-button>
                            </form>
                        @endif
                        @if($tender->status_id == 1 || $tender->status_id == 3 || $tender->status_id == 6)
                            @include('tenders.partials.list-of-products')
                        @elseif($tender->status_id == 4)
                            @include('tenders.partials.list-of-temp-products')
                        @endif
                    </div>
                    <div class="flex flex-col w-1/5 bg-white p-4 sm:rounded-lg shadow ml-2">
                        <form method="GET">
                            <label for="default-search"
                                   class="mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input name="number" type="search" id="tender-search"
                                       class="block w-full p-4 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                       placeholder="Поиск тендера по номеру" required>
                            </div>
                        </form>
                        <div class="mt-6"></div>
                        <div id="makeHidden" class="h-[80vh] overflow-y-auto">
                            <div id="tendersList" class="tendersList">
                                @foreach($tenders as $tenderItem)
                                    <ul class="max-w-md divide-y divide-gray-200 dark:divide-gray-700">
                                        <li class="pb-3 sm:pb-4">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex">
                                                        <x-green-dot title="{{ $tenderItem->status->name }}"
                                                                     style="background-color: {{ $tenderItem->status->color }}" class="mt-1">
                                                        </x-green-dot>
                                                        <p class="text-sm font-medium text-gray-900 truncate ml-1">
                                                            @if($tenderItem->status_id == 1 || $tenderItem->status_id == 4)
                                                                <a class="underline decoration-black-500"
                                                                   href="{{ route('tender.show', $tenderItem->number) }}">{{ $tenderItem->number }}</a>
                                                            @else
                                                                {{ $tenderItem->number }}
                                                            @endif
                                                        </p>
                                                    </div>
                                                    <p class="text-sm text-gray-500 truncate dark:text-gray-400">
                                                        {{ date('d.m.Y H:m', strtotime($tenderItem->updated_at)) }}
                                                    </p>
                                                </div>
                                                <div
                                                    class="inline-flex items-center text-base font-semibold text-gray-900">
                                                <span
                                                    style="background-color: {{ $tenderItem->state->color }}; color: white; font-size: 15px"
                                                    class="px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300 mr-2">
                                                    <strong>{{ $tenderItem->state->state }}</strong>
                                                </span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                @endforeach
                            </div>
                        </div>
                        <div id="tendersHiddenList" class="h-[80vh] overflow-y-auto" hidden=""></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button style="position: fixed; display: none;" type="button" data-mdb-ripple="true" data-mdb-ripple-color="light" class="inline-block p-3 bg-gray-600 text-white font-medium text-xs leading-tight uppercase rounded-full shadow-md hover:bg-red-700 hover:shadow-lg focus:bg-gray-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-gray-800 active:shadow-lg transition duration-150 ease-in-out bottom-5 right-5" id="btn-back-to-top">
        <svg aria-hidden="true" focusable="false" data-prefix="fas" class="w-4 h-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M34.9 289.5l-22.2-22.2c-9.4-9.4-9.4-24.6 0-33.9L207 39c9.4-9.4 24.6-9.4 33.9 0l194.3 194.3c9.4 9.4 9.4 24.6 0 33.9L413 289.4c-9.5 9.5-25 9.3-34.3-.4L264 168.6V456c0 13.3-10.7 24-24 24h-32c-13.3 0-24-10.7-24-24V168.6L69.2 289.1c-9.3 9.8-24.8 10-34.3.4z"></path></svg>
    </button>

    <script>

        let input = document.getElementById('tender-search');

        input.addEventListener('input', function () {
            if (input.value.length >= 2) {
                if (this.value !== '') {
                    document.getElementById('tendersList').hidden = true;
                    document.getElementById('makeHidden').hidden = true;
                    document.getElementById('tendersHiddenList').hidden = false;
                } else {
                    document.getElementById('tendersList').hidden = false;
                    document.getElementById('makeHidden').hidden = false;
                    document.getElementById('tendersHiddenList').hidden = true;
                }

                fetch('/tenders/search?number=' + this.value).then((response) => {
                    document.getElementById('tendersHiddenList').innerHTML = '';
                    return response.json();
                }).then((json) => {
                    const tr = json.map(function (el) {
                        const element = document.createElement('div');

                        console.log(el);

                        element.innerHTML =
                            '<ul id="tendersList" class="max-w-md divide-y divide-gray-200 dark:divide-gray-700">' +
                            '<li class="pb-3 sm:pb-4">' +
                            '<div class="flex items-center space-x-4">' +
                            '<div class="flex-1 min-w-0">' +
                            '<p class="text-sm font-medium text-gray-900 truncate">' +
                            '<div title="' + el.status.name + '" style="height: 12px;width: 12px;border-radius: 50%;display: inline-block; background-color:' + el.status.color + '"class="mt-1.5"></div>'+
                            ((el.status_id === 1) ? ('<a class="ml-1 underline decoration-black-500" href="/tender/' + el.number + '">' + el.number + '</a>') : '<span class="ml-1">' + el.number + '</span>') +
                            '<p class="text-sm text-gray-500 truncate dark:text-gray-400">' + new Date(el.updated_at).toLocaleDateString() + ' ' + new Date(el.updated_at).toLocaleTimeString(navigator.language, {minute: "numeric", second: "numeric"}) + '</p></div>' +
                            '<div class="inline-flex items-center text-base font-semibold text-gray-900 ">' +
                            '<span style="background-color:' + el.state.color + ';color: white; font-size: 15px" class="px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300 mr-2">' +
                            '<strong>' + el.state.state + '</strong></span></div></div><li></ul>'
                        ;

                        return element;
                    })

                    tr.map(function (el) {
                        document.getElementById('tendersHiddenList').innerHTML += el.outerHTML;
                    })

                })

            }
            if (input.value == '') {
                document.getElementById('tendersList').hidden = false;
                document.getElementById('makeHidden').hidden = false;
                document.getElementById('tendersHiddenList').hidden = true;
            }

            document.getElementById('tendersHiddenList').innerHTML = '';
        })


        // Get the button
        let mybutton = document.getElementById("btn-back-to-top");

        // When the user scrolls down 20px from the top of the document, show the button
        window.onscroll = function () {
            scrollFunction();
        };

        function scrollFunction() {
            if (
                document.body.scrollTop > 20 ||
                document.documentElement.scrollTop > 20
            ) {
                mybutton.style.display = "block";
            } else {
                mybutton.style.display = "none";
            }
        }
        // When the user clicks on the button, scroll to the top of the document
        mybutton.addEventListener("click", backToTop);

        function backToTop() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }
    </script>
    
</x-app-layout>
