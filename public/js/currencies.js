var activeCurrency = '';
var currencies = $('#currencies').data('currencies');

var exchangeRates = [];
initCurrencies();

function initCurrencies() {
    let cur_id = 1;
    if (urlParams.has('cur')) {
        cur_id = urlParams.get('cur');
    }

    currencies.forEach((item) => {
        if (item.cur_id == cur_id) {
            activeCurrency = item;
            $('#currency-select').val(item.abbreviation).change();
            currenciesRewrite();
        }
    });

}

$(document).ready(function () {
    $('#currency-select').change(function () {
        changeCurrency();
    });
});

function changeCurrency() {
    currencies.forEach((item) => {
        if (item.abbreviation === $('#currency-select').val()) {
            activeCurrency = item;
        }
    });
    currenciesRewrite();
}

function currenciesRewrite() {
    $('tr').each((i, tr) => {
        let trName = $(tr).attr('name');

        $('tr[name="' + trName + '"] td.currency_number').each((key, td) => {
            let newValue = $(td).data('cur_' + activeCurrency.cur_id);

            $(td).text(newValue);
        });
    });
}

function applyCurrency() {
    return '&cur=' + activeCurrency.cur_id;
}
