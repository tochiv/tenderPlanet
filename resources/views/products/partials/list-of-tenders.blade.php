<section>
    <header class="flex items-center justify-between">
        <h2 class="text-lg font-lg text-gray-900">
            Список тендеров
        </h2>
    </header>
    <table id="table" class="table mt-6">
        <thead>
        <tr>
            <th>Номер</th>
            <th class="w-[15%]">Сумма закупки</th>
            <th class="w-[10%]">% сумма</th>
            <th class="w-[10%]">% кол-во</th>
            <th>Регион</th>
            <th>Контрагент</th>
            <th>Количество</th>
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
                            <span title="Передан в 1C" class="text-xs mt-1" style="cursor: pointer; background-color: #00ff38; padding: 3px">1C</span>
                        @else
                            <span title="Не передан в 1C" class="text-xs mt-1" style="cursor: pointer; background-color: #ff5349; padding: 3px">1C</span>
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
    </table>

    <button style="position: fixed; display: none;" type="button" data-mdb-ripple="true" data-mdb-ripple-color="light" class="inline-block p-3 bg-gray-600 text-white font-medium text-xs leading-tight uppercase rounded-full shadow-md hover:bg-red-700 hover:shadow-lg focus:bg-gray-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-gray-800 active:shadow-lg transition duration-150 ease-in-out bottom-5 right-5" id="btn-back-to-top">
        <svg aria-hidden="true" focusable="false" data-prefix="fas" class="w-4 h-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M34.9 289.5l-22.2-22.2c-9.4-9.4-9.4-24.6 0-33.9L207 39c9.4-9.4 24.6-9.4 33.9 0l194.3 194.3c9.4 9.4 9.4 24.6 0 33.9L413 289.4c-9.5 9.5-25 9.3-34.3-.4L264 168.6V456c0 13.3-10.7 24-24 24h-32c-13.3 0-24-10.7-24-24V168.6L69.2 289.1c-9.3 9.8-24.8 10-34.3.4z"></path></svg>
    </button>

    {{ $tenders->links() }}
</section>

<script>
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
