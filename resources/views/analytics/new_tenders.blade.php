<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Тендера') }}
        </h2>
    </x-slot>

    <input id="fields" data-fields="{{json_encode($fields)}}" hidden>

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
                        <input type="checkbox" class="field-checkbox" name="{{$field['id']}}">
                        {{$field['title']}}
                        <br>
                    @endforeach
                </div>
            @endforeach
            <button id="save-fields-btn" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded">
                Применить
            </button>
            <button id="reset-fields-btn" class="bg-red-400 hover:bg-red-500 text-white py-2 px-4 rounded">Отмена
            </button>
        </div>
    </div>

    <div class="py-6">
        <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="flex justify-end p-10 static">
                    <button id="filters-btn"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Фильтры
                    </button>

                    <div id="filters-modal" class="z-5 absolute">
                        <div class="bg-white rounded-lg shadow-lg p-8 flex flex-col">
                            <h1>Активные фильтры будут тут</h1>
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
                    <script>
                        const openFiltersModalButton = document.getElementById('filters-btn');
                        const filtersModal = document.getElementById('filters-modal');
                        const fieldsListModal = document.getElementById('fields-list-modal');
                        const openFiltersModalButtonRect = openFiltersModalButton.getBoundingClientRect();

                        filtersModal.style.top = `${openFiltersModalButtonRect.top + openFiltersModalButton.offsetHeight}px`;
                        filtersModal.style.left = `${openFiltersModalButtonRect.left - filtersModal.offsetWidth + openFiltersModalButton.offsetWidth}px`;

                        // hide modals by default
                        let isFilterModalOpen = false;
                        filtersModal.style.visibility = 'hidden';

                        let isFieldsListModalOpen = false;
                        fieldsListModal.style.visibility = 'hidden';

                        var activeFields = [];
                        var availableFields = formAvailableFields();
                        initActiveFields();
                        renderFiltersModal();
                        initActiveFilters();

                        openFiltersModalButton.addEventListener('click', function (e) {
                            if (!isFilterModalOpen) {
                                // Calculate the position of the button
                                const openFiltersModalButtonRect = openFiltersModalButton.getBoundingClientRect();
                                const buttonTop = openFiltersModalButtonRect.top + window.pageYOffset;
                                const buttonLeft = openFiltersModalButtonRect.left + window.pageXOffset;

                                // Set the modal's position relative to the button
                                filtersModal.style.top = `${buttonTop + openFiltersModalButton.offsetHeight}px`;
                                filtersModal.style.left = `${buttonLeft - filtersModal.offsetWidth + openFiltersModalButton.offsetWidth}px`;

                                filtersModal.style.visibility = 'visible';
                                isFilterModalOpen = true;
                            } else {
                                filtersModal.style.visibility = 'hidden';
                                isFilterModalOpen = false;
                            }
                        });

                        $('#fields-list-btn').click(function () {
                            if (!isFieldsListModalOpen) {
                                fieldsListModal.style.visibility = 'visible';
                            }
                        });

                        $('#save-fields-btn').click(function () {
                            $('.field-checkbox:checked').each(function () {
                                let fieldID = $(this).attr('name');
                                activeFields[fieldID] = availableFields[fieldID];
                            });

                            renderFiltersModal();
                            fieldsListModal.style.visibility = 'hidden';
                        });

                        $('#reset-fields-btn').click(function () {
                            fieldsListModal.style.visibility = 'hidden';
                        });

                        $('#apply-filters-btn').click(function () {
                            var query = '';


                            activeFields.forEach((field) => {
                                let value = '';
                                let expression = '';

                                if (field.type === 'date' || field.type === 'number') {
                                    expression = $(`.filter-${field.type}-exp[name="${field.id}"]`).val();

                                    if (expression === 'between') {
                                        console.log($(`.filter-val[name="${field.id}"]`));
                                        $(`.filter-val[name="${field.id}"]`).each((index, elem) => {
                                            value += $(elem).val() + ',';
                                        });

                                        value = value.substring(0, value.length - 1);
                                    } else {
                                        value = $(`.filter-val[name="${field.id}"]`).val();
                                    }

                                } else if (field.type === 'string') {
                                    expression = '=';
                                    value = $(`.filter-val[name="${field.id}"]`).val();
                                }

                                if (query.length > 0) {
                                    query += '&';
                                } else {
                                    query += '?';
                                }

                                if (expression === '=' || expression === 'between') {
                                    query += `filter[${field.alias}]=${value}`;
                                } else {
                                    query += `filter[${field.alias}]=${expression}${value}`;
                                }
                                console.log(query);

                                let url = window.location.href;
                                let urlWithoutGET = url.split('?')[0];
                                location.replace(urlWithoutGET + query);
                            });
                        });

                        function renderFiltersModal() {
                            $('.active-filters').html('');

                            activeFields.forEach((field) => {
                                const newElement = `<div class="active-filter m-1 p-1 bg-blue-200" name="${field.id}">`
                                    + `${getFilterHtml(field)}</div>`;
                                $('.active-filters').append(newElement);
                            });

                            const openFiltersModalButton = document.getElementById('filters-btn');
                            const filtersModal = document.getElementById('filters-modal');
                            const openFiltersModalButtonRect = openFiltersModalButton.getBoundingClientRect();
                            const buttonTop = openFiltersModalButtonRect.top + window.pageYOffset;
                            const buttonLeft = openFiltersModalButtonRect.left + window.pageXOffset;

                            // Set the modal's position relative to the button
                            filtersModal.style.top = `${buttonTop + openFiltersModalButton.offsetHeight}px`;
                            filtersModal.style.left = `${buttonLeft - filtersModal.offsetWidth + openFiltersModalButton.offsetWidth}px`;

                            $(`.filter-date-exp`).on('change', function () {
                                expressionsCallback(this);
                            });
                            $(`.filter-number-exp`).on('change', function () {
                                expressionsCallback(this);
                            });
                        }

                        function expressionsCallback(filter) {
                            let newElement = '';
                            let field = activeFields[$(filter).attr('name')];
                            if ($(filter).val() === 'between') {
                                newElement = `<div class="filter-val-group" name="${field.id}">`
                                    + `<input type="${field.type}" name="${field.id}" class="filter-val">`
                                    + ` - <input type="${field.type}" name="${field.id}" class="filter-val">`
                                    + `</div>`;
                            } else {
                                newElement = `<div class="filter-val-group" name="${field.id}">`
                                    + `<input type="${field.type}" name="${field.id}" class="filter-val">`
                                    + `</div>`;
                            }

                            $(`.filter-val-group[name="${field.id}"]`).remove();
                            $(`.active-filter[name="${field.id}"]`).append(newElement);
                        }

                        function getFilterHtml(field) {
                            let html = '';
                            switch (field.type) {
                                case 'number':
                                case 'date':
                                    html = `${field.title}: `
                                        + `<select name="${field.id}" class="filter-${field.type}-exp w-auto">`
                                        + `<option value="=">Равно</option>`
                                        + `<option value=">">Больше</option>`
                                        + `<option value="<">Меньше</option>`
                                        + `<option value="between">Между</option>`
                                        + `</select>`
                                        + `<div class="filter-val-group" name="${field.id}">`
                                        + `<input type="${field.type}" name="${field.id}" class="filter-val">`
                                        + `</div>`;
                                    break;
                                case 'string':
                                    html = `${field.title}: `
                                        + `<input id="${field.id}" class="filter-str-exp">`;
                                    break;
                            }
                            return html;
                        }

                        function formAvailableFields() {
                            let fields = $('#fields').data('fields');
                            let fieldsResult = [];

                            for (let i = 0; i < fields.length; i++) {
                                fieldsResult[fields[i].id] = fields[i];
                            }

                            return fieldsResult;
                        }

                        function initActiveFields() {
                            url = window.location.href;
                            let urlGET = url.split('?')[1];
                            const urlParams = new URLSearchParams(window.location.search);

                            availableFields.forEach((field) => {
                                if (urlParams.has(`filter[${field.alias}]`)) {
                                    activeFields[field.id] = field;
                                }
                            });
                        }

                        function initActiveFilters() {
                            const urlParams = new URLSearchParams(window.location.search);

                            activeFields.forEach((field) => {
                                if (urlParams.has(`filter[${field.alias}]`)) {
                                    let value = urlParams.get(`filter[${field.alias}]`);

                                    if (value.includes(',') && (field.type === 'date' || field.type === 'number')) {
                                        $(`.filter-${field.type}-exp[name="${field.id}"]`).val('between');

                                        $(`.filter-val[name="${field.id}"]`).remove();

                                        let newElement = `<div class="filter-val-group" name="${field.id}">`
                                            + `<input type="${field.type}" name="${field.id}" class="filter-val">`
                                            + ` - <input type="${field.type}" name="${field.id}" class="filter-val">`
                                            + `</div>`;

                                        $(`.active-filter[name="${field.id}"]`).append(newElement);

                                        $(`.filter-val[name="${field.id}"]`).each((index, elem) => {
                                            $(elem).val(value.split(',')[index]);
                                        });

                                    } else {
                                        $(`.filter-val[name="${field.id}"]`).val(value);
                                    }

                                }
                            });
                        }

                    </script>
                </div>
                <div class="table-overflow-container" style="overflow: scroll;">
                    <table class="table mt-6">
                        <thead>
                        <tr>
                            @php
                                @endphp
                            @foreach($fields as $field)
                                <th>
                                    {{ $field->title }}
                                </th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($tenders as $tender)
                            <tr>
                                @foreach($fields as $field)
                                    @php
                                        $fieldName = $field->property;

                                        $column = $tender[$field->id];
                                    @endphp
                                    <td>
                                        {{$column}}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
