<section>
    <header class="flex items-center justify-between">
        <h2 class="text-lg font-lg text-gray-900">
            Список тендеров
        </h2>
        <div>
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
                    <input style="width: 450px;" name="number" type="search" id="tender-search"
                           class="block w-full p-4 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                           placeholder="Поиск тендера по номеру" required>
                </div>
            </form>
            <div class="mt-2">
                <form id="radioForm" name="radioForm" class="flex items-center justify-around">
                    <div class="flex items-center">
                        <input type="radio" id="opened-tenders" value="0" name="radio"
                               class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Открытые</label>
                    </div>
                    <div class="flex items-center">
                        <input type="radio" id="closed-tenders" value="1" name="radio"
                               class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Закрытые</label>
                    </div>
                    <div class="flex items-center">
                        <input type="radio" id="all-tenders" value="2" name="radio"
                               class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Все</label>
                    </div>
                </form>
            </div>
        </div>
        <div class="flex">
            <a href="{{ route('tenders.create') }}">
                <x-primary-button>
                    {{ __('Импортировать тендера') }}
                </x-primary-button>
            </a>
        </div>
    </header>

    <table id="table" class="table mt-6">
        <thead>
        <tr>
            <th>Номер</th>
            <th class="w-[15%]">Сумма закупки</th>
            <th class="w-[10%]">% сумма</th>
            <th>Количество</th>
            <th class="w-[10%]">% кол-во</th>
            <th>Регион</th>
            <th>Контрагент</th>
        </tr>
        </thead>
        <tbody id="tbody">

        @foreach($tenders as $tender)
            <tr>
                <td class="flex">
                    <div class="flex flex-col">
                        <x-green-dot title="{{ $tender->status->name }}"
                                     style="background-color: {{ $tender->status->color }}; {{($tender->status_id == 2 || $tender->status_id == 5)? 'border: 1px solid black' : ''}}"
                                     class="mt-1.5 self-center">
                        </x-green-dot>
                        @if($tender->xml_id != 0)
                            <span title="Передан в 1C" class="text-xs mt-1"
                                  style="cursor: pointer; background-color: #00ff38; padding: 3px">1C</span>
                        @else
                            <span title="Не передан в 1C" class="text-xs mt-1"
                                  style="cursor: pointer; background-color: #ff5349; padding: 3px">1C</span>
                        @endif
                        @if($tender->dealer_flag != 0)
                            <span title="Подготовлен Дилером" class="text-xs mt-1" style="cursor: pointer;">
                                <svg role="img" focusable="false" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 14 14"><path fill="#00ff38"
                                                               d="M1.00000001 7.71134025l3.83505154 3.8041237 8.16494844-8.16494844-.86597938-.86597938L4.83505155 9.7835052 1.86597939 6.81443303z"/></svg>
                            </span>
                        @endif
                    </div>
                    <div class="ml-2">
                        @if($tender->status_id == 1 || $tender->status_id == 3)
                            <div class="flex">
                                <a class="underline decoration-black-500"
                                   href="{{ route('tender.show', $tender->number) }}">
                                    {{ $tender->number }}
                                </a>
                                <a class="self-center ml-1" target="_blank"
                                   href="{{ $tender->source->link . $tender->number }}">
                                    <svg class="opacity-50" style="height: 16px" aria-hidden="true" fill="none"
                                         stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </a>
                            </div>
                        @else
                            <div class="flex">
                                {{ $tender->number }} @if($tender->source)
                                    <a class="self-center ml-1" target="_blank"
                                       href="{{ $tender->source->link . $tender->number }}">
                                        <svg class="opacity-50" style="height: 16px" aria-hidden="true" fill="none"
                                             stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"
                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </a>
                            </div>
                        @endif
                        @endif
                        <span style="font-size: 12px">
                            <p> Размещено: {{  explode(' ', $tender->date_start)[0] . ' ' . ((explode(' ', $tender->date_start)[1]) ?? '00:00') }} <br>
{{--                                Обновлено: {{  explode(' ', $tender->date_start)[0] . ' ' . ((explode(' ', $tender->date_start)[1]) ?? '00:00') }} <br>--}}
                                Закрыто: {{ explode(' ', $tender->date_final)[0] . ' ' . ((explode(' ', $tender->date_final)[1]) ??  '00:00') }} <br>
                                Импортировано: {{ date('d.m.Y H:i', strtotime($tender->created_at)+3600*3) }}
                            </p>
                        </span>
                    </div>
                </td>
                <td>{{ number_format(floatval($tender->price_plan), 2, ',', ' ') }}</td>
                <td>{{ $tender->from_total_price ?? '-' }}</td>
                <td>{{ $tender->count_filament ?? '-' }}</td>
                <td>{{ $tender->from_total_quantity ?? '-' }}</td>
                <td>{{ $tender->region ?? '-' }}</td>
                @foreach($tender->clients as $client)
                    @if($client->pivot->main_client == 1)
                        <td><a class="underline decoration-black-500" href="{{ route('client.show', $client) }}">
                                {{ $client->short_name ?? '-'}}
                            </a>
                            ({{ count($tender->clients) }})

                        </td>
                    @endif
                @endforeach
                <td></td>
            </tr>
        @endforeach
        </tbody>
        <tbody id="hiddenTable" hidden="">

        </tbody>
    </table>

    {{ $tenders->links() }}

    <button style="position: fixed; display: none;" type="button" data-mdb-ripple="true" data-mdb-ripple-color="light"
            class="inline-block p-3 bg-gray-600 text-white font-medium text-xs leading-tight uppercase rounded-full shadow-md hover:bg-red-700 hover:shadow-lg focus:bg-gray-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-gray-800 active:shadow-lg transition duration-150 ease-in-out bottom-5 right-5"
            id="btn-back-to-top">
        <svg aria-hidden="true" focusable="false" data-prefix="fas" class="w-4 h-4" role="img"
             xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
            <path fill="currentColor"
                  d="M34.9 289.5l-22.2-22.2c-9.4-9.4-9.4-24.6 0-33.9L207 39c9.4-9.4 24.6-9.4 33.9 0l194.3 194.3c9.4 9.4 9.4 24.6 0 33.9L413 289.4c-9.5 9.5-25 9.3-34.3-.4L264 168.6V456c0 13.3-10.7 24-24 24h-32c-13.3 0-24-10.7-24-24V168.6L69.2 289.1c-9.3 9.8-24.8 10-34.3.4z"></path>
        </svg>
    </button>

</section>

<script>

    let input = document.getElementById('tender-search');

    input.addEventListener('input', function () {
        if (input.value.length >= 2) {
            if (this.value !== '') {
                document.getElementById('tbody').hidden = true;
                if (document.getElementById('pagination')) {
                    document.getElementById('pagination').style.display = 'none';
                }
                document.getElementById('hiddenTable').hidden = false;
            }

            fetch('/tenders/search?number=' + this.value).then((response) => {
                document.getElementById('hiddenTable').innerHTML = '';
                return response.json();
            }).then((json) => {
                const tr = json.map(function (el) {
                    const element = document.createElement('tr');

                    element.innerHTML = '<td class="flex">' +
                        '<div class="flex flex-col"><div title="' + el.status.name + '" style="height: 12px; align-self: center; width: 12px; border-radius: 50%;display: inline-block; background-color:' + el.status.color + '"class="mt-1.5"></div>' +
                        '<span class="text-xs mt-1" title="' + ((el.xml_id != 0) ? ('Передан в 1С') : ('Не передена в 1С')) + '" style="' + ((el.xml_id != 0) ? ('background-color: #00ff38') : ('background-color: #ff5349')) + '; padding: 3px; cursor:pointer;">1C</span>' +
                        ((el.dealer_flag) ? ('<svg class="mt-1" role="img" focusable="false" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 14 14"><path fill="#00ff38" d="M1.00000001 7.71134025l3.83505154 3.8041237 8.16494844-8.16494844-.86597938-.86597938L4.83505155 9.7835052 1.86597939 6.81443303z"/></svg>') : ('')) + '</div>'
                        + '<div class="ml-2"><div class="flex">'
                        + ((el.status_id === 1 || el.status_id === 4 || el.status_id === 3 || el.status_id === 6) ? ('<a class="underline decoration-black-500" href="tender/' + el.number + '">' + el.number + '</a>') : el.number)
                        + '<a class="self-center ml-1" target="_blank" href="' + el.source.link + el.number + '">' +
                        '<svg class="opacity-50" style="height: 16px" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">' +
                        '<path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" stroke-linecap="round" stroke-linejoin="round"></path>' +
                        '</svg></a></div>' +
                        '<span class="font-light font-thin" style="font-size: 12px">' +
                        '<p> Размещено: ' + ((el.date_start != null) ? el.date_start.split(' ')[0] + " " + (el.date_start.split(' ')[1] ?? "00:00") : '-') + '<br>'
                        + 'Окончание подачи: ' + ((el.date_final != null) ? el.date_final.split(' ')[0] + " " + (el.date_final.split(' ')[1] ?? "00:00") : '-') + '<br>'
                        + 'Импортировано: ' + ((el.updated_at != null) ? new Date(el.created_at).toLocaleDateString(navigator.language, {
                            minute: "numeric",
                            hour: "numeric"
                        }) : '-') +
                        '</p></span>'
                        + '</div></td>' +
                        '<td>' + ((el.price_plan != null) ? el.price_plan.toFixed(2) : '-') + '</td>' +
                        '<td>' + ((el.from_total_price != null) ? el.from_total_price : '-') + '</td>' +
                        '<td>' + ((el.count_filament != null) ? el.count_filament : '-') + '</td>' +
                        '<td>' + ((el.from_total_quantity != null) ? el.from_total_quantity : '-') + '</td>' +
                        '<td>' + ((el.region != null) ? el.region : '-') + '</td>' +
                        '<td><a class="underline decoration-black-500" href="client/' + ((el.clients[0] != null) ? +el.clients[0].id : '-') + '">' + ((el.clients.length !== 0) ? el.clients[0].short_name : '') + '<a> (' + el.clients.length + ')</td>'
                    ;

                    return element;
                })

                tr.map(function (el) {
                    document.getElementById('hiddenTable').innerHTML += el.outerHTML;
                })

            })
        }
        if (input.value == '') {
            document.getElementById('tbody').hidden = false;
            if (document.getElementById('pagination')) {
                document.getElementById('pagination').style.display = 'block';
            }
            document.getElementById('hiddenTable').hidden = true;
        }

        document.getElementById('hiddenTable').innerHTML = '';
    })

    let radioForm = document.getElementById('radioForm');

    document.radioForm.onclick = function () {
        let radioValue = document.radioForm.radio.value;

        fetch('/tenders/sort?status=' + radioValue).then((response) => {
            document.getElementById('hiddenTable').innerHTML = '';
            return response.json();
        }).then((json) => {
            const tr = json.map(function (el) {
                const element = document.createElement('tr');

                element.innerHTML = '<td class="flex">' +
                    '<div class="flex flex-col"><div title="' + el.status.name + '" style="height: 12px; align-self: center; width: 12px; border-radius: 50%;display: inline-block; background-color:' + el.status.color + '"class="mt-1.5"></div>' +
                    '<span class="text-xs mt-1" title="' + ((el.xml_id != 0) ? ('Передан в 1С') : ('Не передена в 1С')) + '" style="' + ((el.xml_id != 0) ? ('background-color: #00ff38') : ('background-color: #ff5349')) + '; padding: 3px; cursor:pointer;">1C</span>' +
                    ((el.dealer_flag) ? ('<svg class="mt-1" role="img" focusable="false" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 14 14"><path fill="#00ff38" d="M1.00000001 7.71134025l3.83505154 3.8041237 8.16494844-8.16494844-.86597938-.86597938L4.83505155 9.7835052 1.86597939 6.81443303z"/></svg>') : ('')) + '</div>'
                    + '<div class="ml-2"><div class="flex">'
                    + ((el.status_id === 1 || el.status_id === 4 || el.status_id === 3 || el.status_id === 6) ? ('<a class="underline decoration-black-500" href="tender/' + el.number + '">' + el.number + '</a>') : el.number)
                    + '<a class="self-center ml-1" target="_blank" href="' + el.source.link + el.number + '">' +
                    '<svg class="opacity-50" style="height: 16px" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">' +
                    '<path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" stroke-linecap="round" stroke-linejoin="round"></path>' +
                    '</svg></a></div>' +
                    '<span class="font-light font-thin" style="font-size: 12px">' +
                    '<p> Размещено: ' + ((el.date_start != null) ? el.date_start.split(' ')[0] + " " + (el.date_start.split(' ')[1] ?? "00:00") : '-') + '<br>'
                    + 'Окончание подачи: ' + ((el.date_final != null) ? el.date_final.split(' ')[0] + " " + (el.date_final.split(' ')[1] ?? "00:00") : '-') + '<br>'
                    + 'Импортировано: ' + ((el.updated_at != null) ? new Date(el.created_at).toLocaleDateString(navigator.language, {
                        minute: "numeric",
                        hour: "numeric"
                    }) : '-') +
                    '</p></span>'
                    + '</div></td>' +
                    '<td>' + ((el.price_plan != null) ? el.price_plan.toFixed(2) : '-') + '</td>' +
                    '<td>' + ((el.from_total_price != null) ? el.from_total_price : '-') + '</td>' +
                    '<td>' + ((el.count_filament != null) ? el.count_filament : '-') + '</td>' +
                    '<td>' + ((el.from_total_quantity != null) ? el.from_total_quantity : '-') + '</td>' +
                    '<td>' + ((el.region != null) ? el.region : '-') + '</td>' +
                    '<td><a class="underline decoration-black-500" href="client/' + ((el.clients[0] != null) ? +el.clients[0].id : '-') + '">' + ((el.clients.length !== 0) ? el.clients[0].short_name : '') + '<a> (' + el.clients.length + ')</td>'
                ;

                return element;
            })

            tr.map(function (el) {
                document.getElementById('hiddenTable').innerHTML += el.outerHTML;
            })

        })


        document.getElementById('tbody').hidden = true;
        document.getElementById('hiddenTable').hidden = false;
        if (document.getElementById('pagination')) {
            document.getElementById('pagination').style.display = 'none';
        }
    }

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
