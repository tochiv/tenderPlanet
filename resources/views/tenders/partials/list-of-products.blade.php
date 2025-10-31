<section>
    <div class="h-[60vh] overflow-y-auto mt-4">
        @if($tender['closed'] == 1)
            <div class="tab-section">
                <div class="flex flex-wrap gap-1">
                    <button class="p-4 rounded-lg text-gray font-bold" data-tab-target="#tab1">Начальная</button>
                    <button class="p-4 rounded-lg text-gray font-bold" data-tab-target="#tab2">Конечная</button>
                </div>
                <div class="mt-4">
                    <div id="tab1" class="tab-content">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Код</th>
                                <th>Наименование</th>
                                <th>Цена</th>
                                <th>Кол-во</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($tender->products as $product)
                                <tr>
                                    <td class="">
                                        <div class="flex mt-2">
                                            @if($product->pivot->company_product_id != null)
                                                <x-green-dot></x-green-dot>
                                            @else
                                                <div>
                                                    <x-red-dot></x-red-dot>
                                                </div>
                                            @endif
                                            <div class="ml-2">{{ $product->code }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <details>
                                            <summary class="cursor-pointer">
                                                {{ $product->name }}<br>
                                                <p class="text-xs text-gray-500">
                                                    @if(isset($product->companyProducts[0]))
                                                        @foreach($product->companyProducts as $cProduct)
                                                            {{ $cProduct->name }} <br>
                                                        @endforeach
                                                    @endif
                                                </p>
                                            </summary>
                                            {{ $product->pivot->feature }}
                                        </details>

                                    </td>
                                    <td>{{ $product->pivot->total_price }}</td>
                                    <td>{{ $product->pivot->quantity }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div id="tab2" class="tab-content hidden">
                        <table class="table">
                            <thead>
                            <tr>
                                <th class="w-5/12">Код</th>
                                <th class="w-4/12">Наименование</th>
                                <th class="w-2/12">Цена</th>
                                <th class="w-3/12">Кол-во</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($tender->closedProducts as $product)
                                <tr>
                                    <td class="">
                                        {{ $product->code }}
                                    </td>
                                    <td>
                                        <details>
                                            <summary class="cursor-pointer">
                                                {{ $product->name }}<br>
                                                <p class="text-xs text-gray-500">
                                                </p>
                                            </summary>
                                            {{ $product->feature }}
                                        </details>

                                    </td>
                                    <td>{{ ($product->total_price == '') ? $product->unit_price : $product->total_price}}</td>
                                    <td>{{ $product->quantity }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        @else

            <table class="table">
                <thead>
                <tr>
                    <th>Код</th>
                    <th>Наименование</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                </tr>
                </thead>
                <tbody>
                @foreach($tender->products as $product)
                    <tr>
                        <td class="">
                            <div class="flex mt-2">
                                @if($product->pivot->company_product_id != null)
                                    <x-green-dot></x-green-dot>
                                @else
                                    <div>
                                        <x-red-dot></x-red-dot>
                                    </div>
                                @endif
                                <div class="ml-2">{{ $product->code }}</div>
                            </div>
                        </td>
                        <td>
                            <details>
                                <summary class="cursor-pointer">
                                    {{ $product->name }}<br>
                                    <p class="text-xs text-gray-500">
                                        @if(isset($product->companyProducts[0]))
                                            @foreach($product->companyProducts as $cProduct)
                                                {{ $cProduct->name }} <br>
                                            @endforeach
                                        @endif
                                    </p>
                                </summary>
                                {{ $product->pivot->feature }}
                            </details>

                        </td>
                        <td>{{ $product->pivot->total_price }}</td>
                        <td>{{ $product->pivot->quantity }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

        @endif



        @if($tender->short_number == 1)
                <? $counter = 1 ?>
            @foreach($tender->features as $feature)
                <tr>
                    {{--                        <td class="">--}}
                    {{--                            <div class="flex mt-2">--}}
                    {{--                                @if($product->pivot->company_product_id != null)--}}
                    {{--                                    <x-green-dot></x-green-dot>--}}
                    {{--                                @else--}}
                    {{--                                    <div>--}}
                    {{--                                        <x-red-dot ></x-red-dot>--}}
                    {{--                                    </div>--}}
                    {{--                                @endif--}}
                    {{--                                <div class="ml-2">{{ $product->code }}</div>--}}
                    {{--                            </div>--}}
                    {{--                        </td>--}}
                    <td>
                        <details>
                            <summary class="cursor-pointer">
                                {{ $counter++ }}<br>
                                <p class="text-xs text-gray-500">
                                </p>
                            </summary>
                            {{ $feature->feature }}
                        </details>

                    </td>
                    <td></td>
                    <td>{{ $feature->quantity ?? '' }}</td>
                    <td>{{ $feature->price ?? '' }}</td>
                </tr>
                @endforeach
                @endif
                </tbody>
                <tbody id="hiddenTable" hidden="">
                </tbody>
                </table>
    </div>


    <script>
        const tabs = document.querySelectorAll('[data-tab-target]');
        const activeClass = 'bg-indigo-200';

        tabs[0].classList.add(activeClass)
        document.querySelector('#tab1').classList.remove('hidden');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const targetContent = document.querySelector(tab.dataset.tabTarget);

                document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));

                targetContent.classList.remove('hidden');

                document.querySelectorAll('.bg-indigo-200').forEach(activeTab => activeTab.classList.remove(activeClass));

                tab.classList.add(activeClass)
            })
        })

    </script>
</section>
