var type = 'opened';
initType();

$('#type-closed').on('click', function () {
    changeType('closed');
});

$('#type-opened').on('click', function () {
    changeType('opened');
});

function initType() {
    if (urlParams.has('type')) {
        type = urlParams.get('type');
        console.log(type);

        if (type !== 'opened' && type !== 'closed') {
            type = 'opened';
        }
    }

    if (type === 'opened') {
        $('#type-opened').prop('checked', true);
        $('#type-closed').prop('checked', false);

    } else if (type === 'closed') {
        $('#type-opened').prop('checked', false);
        $('#type-closed').prop('checked', true);
    }
}

function changeType(newType) {
    type = newType;
    apply();
}

function applyType() {
    if (type === 'closed') {
        return 'type=closed';
    } else if (type === 'opened') {
        return 'type=opened';
    }
}
