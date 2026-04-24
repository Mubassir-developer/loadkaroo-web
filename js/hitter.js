$(document).on('ready', function () {
    $('form.auto-hitter').submit(function (e) {
        e.preventDefault();
        let _form = $(this).first();
        const _action = _form.attr("action");
        ajaxRequest(
            _form.attr("action"),
            _form.attr("method") ?? 'GET',
            new FormData(this),
        )
    });
});
function ajaxRequest(url, method = 'GET', data = {}, successCallback = false, errorCallback = false) {
    $('.preloader').removeClass('preloader-deactivate');
    $('.validation-errors').remove();
    if ($('.form-error').length) {
        $('.form-error').html('').hide();
    }
    $('body').addClass('loader');
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        }
    });
    $.ajax({
        url: url,
        type: method,
        data: data,
        dataType: 'json',
        contentType: false,
        processData: false,
        success: function (response) {
            $('.preloader').addClass('preloader-deactivate');
            if (successCallback && typeof successCallback === 'function') {
                successCallback(response);
                return;
            }
            afterSuccessProcess(response);
        },
        error: function (xhr, status, error) {
            $('.preloader').addClass('preloader-deactivate');
            if (errorCallback && typeof errorCallback === 'function') {
                errorCallback(xhr, status, error);
                return;
            } else {
                displayValidationMessages(xhr.responseJSON)
            }
        }
    });
}

function displayValidationMessages(_response) {
    if ($('.form-error').length) {
        $('.form-error').html(`${_response?.error ?? 'Something went wrong!'}`).removeClass('d-none').show();
    }
    if (typeof _response?.validations === 'object' && Object.keys(_response.validations).length) {
        const validationErrors = _response.validations;
        for (const inputName in validationErrors) {
            const errorMessages = validationErrors[inputName];
            const inputField = $(`[name="${inputName}"]`);
            const errorContainer = inputField.closest('div');
            if (errorContainer.length) {
                const errorList = $('<ul class="validation-errors"></ul>');
                errorMessages.forEach(function (message) {
                    errorList.append(`<li>${message}</li>`);
                });
                errorContainer.append(errorList);
            }
        }
    }
}

function afterSuccessProcess(_response) {
    if (typeof _response.message !== undefined) {
        Swal.fire({
            icon: 'success',
            title: 'Great!',
            html: `${_response.message}`,
            timer: 2000
        }).then(function () {
            redirectPage(_response)
        });
    } else {
        redirectPage(_response);
    }
}
function redirectPage(_response) {
    const redirect = $(`[name="redirect"]`).val();
    if (typeof redirect !== 'undefined') {
        location.href = redirect;
    } else if (typeof _response.link !== 'undefined') {
        location.href = _response.link;
    } else {
        location.reload();
    }
}

function deleteResource(url) {
    var swalData = {
        title: "Are you sure?",
        text: `You want to delete this record?`,
        icon: "warning",
        showConfirmButton: true,
        showCancelButton: true,
        dangerMode: true,
    };
    Swal.fire(swalData).then(function (res) {
        if (res.isConfirmed) {
            ajaxRequest(url, 'DELETE');
        }
    })
}
