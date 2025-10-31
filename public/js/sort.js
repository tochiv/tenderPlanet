var availableSorts = availableFields;
var activeSorts = [];
var sortsToApply = [];

initActiveSorts();

$('.column-wrapper').on('click', function () {
    let id = $(this).attr('name');
    toggleSortButton($(`.sort-btn[name="${id}"]`));
});

$('.sort-btn').on('click', function () {
    toggleSortButton(this);
});

function initActiveSorts() {
    if (urlParams.has(`sort`)) {
        let sortParams = urlParams.get('sort');
        let sorts = [];
        if (sortParams.includes(',')) {
            sorts = sortParams.split(',');
        } else {
            sorts = [sortParams];
        }

        sorts.forEach((urlSort) => {
            availableSorts.forEach((sort) => {
                if (urlSort === sort.alias || urlSort === '-' + sort.alias) {
                    let sortValue = 'asc';
                    if (urlSort.startsWith('-')) {
                        sortValue = 'desc';
                    }
                    let sortButton = $(`.sort-btn[name="${sort.id}"]`);

                    activeSorts.push({
                        id: sort.id,
                        alias: sort.alias,
                        value: sortValue
                    });

                    $(sortButton).val(sortValue);
                    showSortButton(sortButton);
                }
            });
        });
    }
}

function toggleSortButton(button) {
    let curValue = $(button).val();
    let sortID = $(button).attr('name');

    if (curValue === '') {
        $(button).val('asc');
    } else if (curValue === 'asc') {
        $(button).val('desc');
    } else if (curValue === 'desc') {
        $(button).val('');
    }

    addActiveSort(button);
    showSortButton(button);
}

function addActiveSort(button) {
    let curValue = $(button).val();
    let sortID = $(button).attr('name');

    if (curValue == '') {
        console.log('empty');
        for (let i = 0; i < activeSorts.length; i++) {
            if (activeSorts[i].id == sortID) {
                activeSorts.splice(i, 1);
            }
        }
    } else if (curValue === 'desc') {
        for (let i = 0; i < activeSorts.length; i++) {
            if (activeSorts[i].id == sortID) {
                activeSorts[i].value = curValue;
            }
        }
    } else {
        let found = false;
        for (let i = 0; i < activeSorts.length; i++) {
            if (activeSorts[i].id == sortID) {
                activeSorts[i].value = curValue;
                found = true;
                console.log('found! ' + found);
            }
        }

        if (!found) {
            activeSorts.push({
                id: Number(sortID),
                alias: availableSorts[sortID].alias,
                value: curValue
            });
        }
    }
    console.log(activeSorts);
}

function showSortButton(button) {
    let arrowUpHtml = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
                                        <path d="M7 14l5-5 5 5z"/>
                                        <path d="M0 0h24v24H0z" fill="none"/>
                                    </svg>`;
    let arrowDownHtml = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
                                            <path d="M7 10l5 5 5-5z" />
                                            <path d="M0 0h24v24H0z" fill="none" />
                                        </svg>`;

    if ($(button).val() === 'asc') {
        $(button).empty();
        $(button).append(arrowUpHtml);

    } else if ($(button).val() === 'desc') {
        $(button).empty();
        $(button).append(arrowDownHtml);

    } else if ($(button).val() === '') {
        $(button).empty();
    }

    // applySort(); //todo: uncommend if there is no need in search btn
}

function applySort() {
    let formattedSorts = [];

    activeSorts.forEach((sort) => {
        if (sort.value === 'asc') {
            formattedSorts.push(sort.alias);
        } else if (sort.value === 'desc') {
            formattedSorts.push('-' + sort.alias);
        }
    });
    if (formattedSorts.length) {
        return '&sort=' + formattedSorts.join(',');
    }
    return '';
    // let url = window.location.href;
    // let urlWithoutGET = url.split('?')[0];
    // console.log('query');
    // console.log(query);
    // location.replace(urlWithoutGET + '?sort=' + query);
}
