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

    $('.field-checkbox:not(:checked)').each(function () {
        let fieldID = $(this).attr('name');
        delete activeFields[fieldID];
    });

    renderFiltersModal();
    fieldsListModal.style.visibility = 'hidden';
});

$('#reset-fields-btn').click(function () {
    fieldsListModal.style.visibility = 'hidden';
});

$('#apply-filters-btn').click(function () {
    apply();
});

function renderFiltersModal() {
    $('.active-filters').html(''); //todo: change it

    activeFields.forEach((field) => {
        const newElement = `<div class="active-filter m-1 p-1 bg-blue-200" name="${field.id}">`
            + `${getFilterHtml(field)}</div>`;
        $('.active-filters').append(newElement);

        $(`.field-checkbox[name="${field.id}"]`).prop('checked', true);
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
    $(`.filter-currency_number-exp`).on('change', function () {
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
        case 'currency_number':
            console.log(field.type);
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
                + `<select name="${field.id}" class="filter-${field.type}-exp w-auto">`
                + `<option value="=">Равно</option>`
                + `<option value="!">Не равно</option>`
                + `<option value="$">Содержит</option>` //% would be replaced in get query so we use $ instead
                + `<option value="!$">Не содержит</option>`
                + `</select>`
                + `<input type="${field.type}" name="${field.id}" class="filter-val">`;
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

            if (value.includes(',') && (field.type === 'date' || field.type === 'number' || field.type === 'currency_number')) {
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
                let expression = '';
                if (!/[^\d|\wа-яА-Я\(\)\.]+/.test(value)) {
                    expression = '=';
                } else {
                    expression = /[^\d|\wа-яА-Я\(\)\.]+/.exec(value)[0];
                    value = value.slice(expression.length)
                }
                console.log(expression);
                $(`.filter-${field.type}-exp[name="${field.id}"]`).val(expression);

                $(`.filter-val[name="${field.id}"]`).val(value);
            }
        }
    });
}


function applyFilters() {
    var query = '';

    activeFields.forEach((field) => {
        let value = '';
        let expression = '';

        if (field.type === 'date' || field.type === 'number' || field.type === 'currency_number' || field.type === 'string') {
            expression = $(`.filter-${field.type}-exp[name="${field.id}"]`).val();

            if (expression === 'between') {
                // console.log($(`.filter-val[name="${field.id}"]`));
                $(`.filter-val[name="${field.id}"]`).each((index, elem) => {
                    value += $(elem).val() + ',';
                });

                value = value.substring(0, value.length - 1);

            } else {
                value = $(`.filter-val[name="${field.id}"]`).val();
            }
        }

        if (expression === '=' || expression === 'between') {
            query += `&filter[${field.alias}]=${value}`;
        } else {
            query += `&filter[${field.alias}]=${expression}${value}`;
        }
    });

    return query;
}
