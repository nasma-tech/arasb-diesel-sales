$(function () {
    $(document).on('click', '.showSalesPlanFile', function () {
        const file = $('#sales_plan_file')[0].files[0];

        let imageUrl = $(this).data('source');

        if (file) {
            imageUrl = URL.createObjectURL(file);
        }

        $('#salesPlanFilePreview').attr('src', imageUrl);
        $('#salesPlanFileModal').modal('show');
    });
})