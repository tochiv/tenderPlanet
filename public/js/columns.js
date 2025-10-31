const openColumnsModalButton = document.getElementById('columns-btn');
const columnsModal = document.getElementById('columns-modal');
const openColumnsModalButtonRect = openColumnsModalButton.getBoundingClientRect();

let isColumnsModalOpen = false;
columnsModal.style.visibility = 'hidden';

var activeColumns = [];
formActiveColumns();

$('#columns-btn').click(function () {
    if (!isColumnsModalOpen) {
        // Calculate the position of the button
        const openColumnsModalButton = saveTemplateButton.getBoundingClientRect();
        const buttonTop = openColumnsModalButton.top + window.pageYOffset;
        const buttonLeft = openColumnsModalButton.left + window.pageXOffset;

        // Set the modal's position relative to the button
        columnsModal.style.top = `${buttonTop + openColumnsModalButton.offsetHeight}px`;
        columnsModal.style.left = `${buttonLeft - columnsModal.offsetWidth + openColumnsModalButton.offsetWidth}px`;

        columnsModal.style.visibility = 'visible';
        isColumnsModalOpen = true;
    } else {
        columnsModal.style.visibility = 'hidden';
        isColumnsModalOpen = false;
    }
});

$('#reset-columns-btn').click(function () {
    columnsModal.style.visibility = 'hidden';
});

$('#save-columns-btn').click(function () {
    activeColumns = [];
    $('.column-checkbox:checked').each(function () {
        let columnID = $(this).attr('name');
        activeColumns[columnID] = columnID;
    });

    $('.column-checkbox:not(:checked)').each(function () {
        let columnID = $(this).attr('name');
        delete activeFields[columnID];
    });

    fieldsListModal.style.visibility = 'hidden';
    apply();
});

function applyColumns() {
    let query = '';
    if(activeColumns.length) query = '&columns=';

    // if (isSequential(activeColumns)) {
    //     let keys = Object.keys(activeColumns);
    //     query += activeColumns[keys[0]] + '-' + activeColumns[keys[activeColumns.length - 1]];
    //
    // } else {
    activeColumns.forEach((column) => {
        query += column + ',';
    });
    // }

    return query.substring(0, query.length - 1);
}

function formActiveColumns() {
    const urlParams = new URLSearchParams(window.location.search);

    let columns = urlParams.get('columns');
    if (columns != null) {
        let columnsList = columns.split(',');

        columnsList.forEach((column) => {
            $(`.column-checkbox[name="${column}"]`).prop('checked', true);
            activeColumns[column] = column;
        });
    }
}

function isSequential(data) {
    return data.every(function (num, index) {
        return index === 0 || num === data[index - 1] + 1;
    });
}
