$(function () {
    const has_plate = $('#has_plate');
    const plate = $('.plate');
    const plateFields = plate.find(':input');

    function togglePlateFields(clearValues = false) {
        const hasPlate = has_plate.val() == 0;

        if (hasPlate) {
            plate.stop(true, true).fadeIn();
        } else {
            plate.stop(true, true).fadeOut();

            if (clearValues) {
                plateFields.each(function () {
                    $(this).val('').trigger('change');
                });
            }
        }

        plateFields.prop('required', hasPlate);
    }

    has_plate.on('change', function () {
        togglePlateFields(true);
    });

    togglePlateFields(false);
});