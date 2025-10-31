const urlParams = new URLSearchParams(window.location.search);
var page = setPageValue();
var lastPage = $('#last-page').val();
var perPage = setPerPageValue();
var pagesButtonNumber = 5;

$(document).ready(function () {
    initPagination();
})

function setPageValue() {
    let page = Number(urlParams.get('page'));
    if (page === 0) {
        page = 1;
    }
    if (isNaN(page)) {
        location.replace(replaceUrlParam(window.location.search, 'page', 1));
        return 1;
    }
    if (page > lastPage) {
        console.log('more');
        location.replace(replaceUrlParam(window.location.search, 'page', Number(lastPage)));
    }

    return page;
}

function setPerPageValue() {
    let perPage = Number(urlParams.get('per_page'));
    if (perPage === 0) {
        perPage = 10;
    }
    if (isNaN(perPage)) {
        location.replace(replaceUrlParam(window.location.search, 'per_page', 1));
        return 1;
    }

    return perPage;
}

function initPagination() {
    let pages = [];
    let half = Math.floor(pagesButtonNumber / 2);

    if (page == lastPage) {
        $('#page-next').prop('disabled', true);
    }
    if (page == 1) {
        $('#page-prev').prop('disabled', true);
    }

    if (lastPage < pagesButtonNumber) pagesButtonNumber = lastPage;

    if (pagesButtonNumber == 1) {
        pages = [1];
    } else if (page < half) {
        for (let i = 1; i < pagesButtonNumber + 1; i++) {
            pages.push(i);
        }
    } else if (lastPage < page + pagesButtonNumber - half) {
        for (let i = lastPage - pagesButtonNumber + 1; i <= lastPage; i++) {
            pages.push(i);
        }
    } else {
        let start = page - half;
        if (start < 1) start = 1;
        for (let i = start; i < start + pagesButtonNumber; i++) {
            pages.push(i);
        }
    }

    $('#pages').empty();
    pages.forEach((item) => {
        if (item === page) {
            $('#pages').append(
                `<button `
                + `class="relative h-10 max-h-[40px] w-10 max-w-[40px] select-none rounded-lg bg-blue-700 text-center `
                + `align-middle font-sans text-xs font-medium uppercase text-white shadow-md shadow-gray-900/10 transition-all `
                + `hover:shadow-lg hover:shadow-gray-900/20 focus:opacity-[0.85] focus:shadow-none active:opacity-[0.85] `
                + `active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none" type="button">`
                + `<span class="absolute transform -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2">` + item + `</span>`
                + `</button>`
            );
        } else {
            $('#pages').append(
                `<button `
                + `class="relative h-10 max-h-[40px] w-10 max-w-[40px] select-none rounded-lg text-center `
                + `align-middle font-sans ext-xs font-bold text-center text-gray-900 uppercase`
                + `align-middle transition-all rounded-lg select-none hover:bg-blue-700/10 active:bg-blue-700/20`
                + `disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none change-page" type="button">`
                + `<span class="absolute transform -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2">` + item + `</span>`
                + `</button>`
            );
        }
    });

    $('.change-page').on('click', function () {
        let pageValue = $(this).children('span').first().html();
        page = Number(pageValue);
        apply();
    });
}

$('#page-next').on('click', function () {
    nextPage();
});

$('#page-prev').on('click', function () {
    previousPage();
});

function nextPage() {
    if (page + 1 < lastPage) {
        location.replace(replaceUrlParam(window.location.search, 'page', ++page));
    }
}

function previousPage() {
    if (page - 1 > 1) {
        location.replace(replaceUrlParam(window.location.search, 'page', --page));
    }
}

function applyPage() {
    return '&page=' + page;
}

// if (urlParams.has('page')) {
//     location.replace(replaceUrlParam(window.location.search, 'page', value));
// } else {
//     location.replace(url + '&page=' + value);
// }

function replaceUrlParam(url, paramName, paramValue) {
    if (paramValue == null) {
        paramValue = '';
    }
    var pattern = new RegExp('\\b(' + paramName + '=).*?(&|#|$)');
    if (url.search(pattern) >= 0) {
        return url.replace(pattern, '$1' + paramValue + '$2');
    }
    url = url.replace(/[?#]$/, '');
    return url + (url.indexOf('?') > 0 ? '&' : '?') + paramName + '=' + paramValue;
}
