$('#submit-btn').on('click', function () {
    activeSearch = $('#search').val();
    console.log(activeSearch);
    apply();
});

var activeSearch = '';
formActiveSearch();

function formActiveSearch() {
    const urlParams = new URLSearchParams(window.location.search);
    activeSearch = urlParams.get('search');
    $('#search').val(activeSearch);
}

function apply() {
    let url = window.location.href;
    let urlWithoutGET = url.split('?')[0];

    location.replace(urlWithoutGET + getTemplate());
}

function getTemplate() {
    return `?` + applyFilters() + applySearch() + applySort() + applyColumns() + applyPage() + applyCurrency();
}

function applySearch() {
    if (activeSearch === '' || activeSearch === null) return '';

    return `&search=${activeSearch}`;
}
