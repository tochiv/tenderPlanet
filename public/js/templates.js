const saveTemplateButton = document.getElementById('save-template-btn');
const saveTemplateModal = document.getElementById('save-template-modal');
const saveTemplateButtonRect = saveTemplateButton.getBoundingClientRect();
const openTemplateButton = document.getElementById('open-template-btn');
const openTemplateModal = document.getElementById('open-template-modal');
const openTemplateButtonRect = openTemplateButton.getBoundingClientRect();

let isSaveTemplateModalOpen = false;
saveTemplateModal.style.display = 'none';
let isOpenTemplateModalOpen = false;
openTemplateModal.style.display = 'none';
$('#save-template-result').css('visibility', 'hidden');

$('#open-template-btn').on('click', function () {
    if (!isOpenTemplateModalOpen) {
        isOpenTemplateModalOpen = true;
        openTemplateModal.style.display = 'block';
        openTemplateModal.style.top = `${saveTemplateButtonRect.top + saveTemplateButton.offsetHeight}px`;
        openTemplateModal.style.left = `${saveTemplateButtonRect.left - saveTemplateModal.offsetWidth + saveTemplateButton.offsetWidth}px`;
    } else {
        isOpenTemplateModalOpen = false;
        openTemplateModal.style.display = 'none';
    }
});

$('#save-template-btn').on('click', function () {
    if (isSaveTemplateModalOpen) {
        isSaveTemplateModalOpen = false;
        saveTemplateModal.style.display = 'none';
    } else {
        isSaveTemplateModalOpen = true;
        saveTemplateModal.style.display = 'block';
        saveTemplateModal.style.top = `${saveTemplateButtonRect.top + saveTemplateButton.offsetHeight}px`;
        saveTemplateModal.style.left = `${saveTemplateButtonRect.left - saveTemplateModal.offsetWidth + saveTemplateButton.offsetWidth}px`;
    }
});

$('#save-template-unique').on('change', function () {
    if ($(this).prop('checked')) {
        $('#save-template-global').prop('checked', false);
    }
});

$('#save-template-global').on('change', function () {
    if ($(this).prop('checked')) {
        $('#save-template-unique').prop('checked', false);
    }
});

$('#save-template-save-btn').on('click', function () {
    saveTemplate();
});

$('.apply-template-btn').on('click', function () {
    let id = $(this).attr('name');

    applyTemplate(id);
});

$('.delete-template-btn').on('click', function () {
    deleteTemplate($(this).attr('name'));
});

function getPageID() {
    let urlWithoutGET = url.split('?')[0];
    return urlWithoutGET.split('/').reverse()[0];
}

function saveTemplate() {
    let forAll = 0;
    if ($('#save-template-global').prop('checked')) {
        forAll = 1;
    }

    $.ajax({
        url: '/templates/create',
        type: 'post',
        data: {
            name: $('#save-template-name').val(),
            page_id: getPageID(),
            forAll: forAll,
            url: getTemplate(),
            _token: $('#token').val(),
        }
    }).done(function (data) {
        setTimeout(function () {
            $('#save-template-result').css('visibility', 'hidden');

            location.reload();
        }, 3000);

        let color = 'green';
        if (data.type !== 'success') color = 'red';

        $('#save-template-result').css('visibility', 'visible');
        $('#save-template-result').html(
            `<div class="p-10" style="opacity: 0.75; border-radius: 25px; background-color: ${color}">`
            + `<h4 class="text-white">${data.title}</h4>`
            + `<p class="text-white">${data.text}</p>`
            + `</div>`
        );

    }).fail(function (error) {
        console.log(error);
    });
}

function applyTemplate(id) {
    $.ajax({
        url: '/templates/get/' + id,
        type: 'post',
        data: {
            _token: $('#token').val()
        }
    }).done(function (data) {
        let url = window.url.split('?')[0];
        location.replace(url + data);
    }).fail(function (error) {
        console.log(error);
    });
}

function deleteTemplate(id) {
    $.ajax({
        url: `/templates/delete/${id}`,
        type: 'post',
        data: {
            _token: $('#token').val(),
        }
    }).done(function (data) {
        setTimeout(function () {
            $('#save-template-result').css('visibility', 'hidden');
        }, 3000);

        let color = 'red';
        if (data.type === 'success') {
            $(`.template-row[name="${id}"]`).remove();
            color = 'green';
        }

        $('#save-template-result').css('visibility', 'visible');
        $('#save-template-result').html(
            `<div class="p-10" style="opacity: 0.75; border-radius: 25px; background-color: ${color}">`
            + `<h4 class="text-white">${data.title}</h4>`
            + `<p class="text-white">${data.text}</p>`
            + `</div>`
        );
    }).fail(function (error) {
        console.log(error);
    });
}
