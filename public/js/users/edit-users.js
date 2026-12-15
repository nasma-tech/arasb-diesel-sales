$(function () {
    let mobileInput = $('#mobile');
    $(".changeAvatar").on("click", function () {
        $("#avatarInput").click();
    });

    $("#avatarInput").on("change", function () {
        readImage(this, "avatarImage");
    });
    $("#national_code").checkNationalCode({
        onValid: function () {
            $(this).removeClass('is-invalid').addClass('is-valid');
        },
        onInvalid: function () {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    })
    mobileInput.numberInput(11)
    mobileInput.on('input', function () {
        let value = $(this).val();
        if (value.length !== 11) {
            $(this).addClass('is-invalid').removeClass('is-valid')
        } else {
            $(this).removeClass('is-invalid').addClass('is-valid')
        }
    })
})