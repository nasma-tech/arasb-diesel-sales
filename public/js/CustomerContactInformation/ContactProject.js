
$(function () {

    const makeProductRow = (counter) => {

        const row = `
            <tr>
                <td class="border">
                    <select class="form-control carsOptionsSelect carGroupId select2"
                            data-count="${counter}"
                            id="car_group_id_${counter}"
                            name="projectRequest[${counter}][car_group_id]">
                        <option selected disabled>گروه خودرو</option>
                    </select>
                </td>

                <td class="border">
                    <select class="form-control carsOptionsSelect carBrandId select2"
                            data-count="${counter}"
                            id="car_brand_id_${counter}"
                            name="projectRequest[${counter}][car_brand_id]"
                            disabled>
                        <option selected disabled>برند خودرو</option>
                    </select>
                </td>

                <td class="border">
                    <select class="form-control carsOptionsSelect carModelId select2"
                            data-count="${counter}"
                            id="car_model_id_${counter}"
                            name="projectRequest[${counter}][car_model_id]"
                            disabled>
                        <option selected disabled>مدل خودرو</option>
                    </select>
                </td>

                <td class="border">
                    <select class="form-control carsOptionsSelect carTipId select2"
                            data-count="${counter}"
                            id="car_tip_id_${counter}"
                            name="projectRequest[${counter}][car_tip_id]"
                            disabled>
                        <option selected disabled>تیپ خودرو</option>
                    </select>
                </td>

                <td class="border" width="150">
                    <input class="form-control requestAmount"
                           dir="ltr"
                           type="text"
                           id="request_amount_${counter}"
                           data-count="${counter}"
                           name="projectRequest[${counter}][request_amount]">
                </td>

                <td class="border">
                    <div class="dropup">
                        <span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer"
                              data-toggle="dropdown"
                              aria-haspopup="true"
                              aria-expanded="false"
                              role="menu">
                        </span>

                        <div class="dropdown-menu" x-placement="bottom-start">
                            <a class="dropdown-item text-danger removeRequestRow"
                               data-count="${counter}">
                                <i class="bx bx-trash text-danger mr-1"></i>
                                حذف
                            </a>
                            
                            <a class="dropdown-item text-primary inquiryRequestRow disabled"
                               data-count="${counter}">
                                <i class="bx bx-search text-primary mr-1"></i>
                                استعلام
                            </a>
                        </div>
                    </div>
                </td>
            </tr>
        `;

        return row;
    };


    const loadOptions = (element, urlAddress, requestData, placeholder) => {

        element.prop('disabled', true);

        element.empty().append(
            `<option selected disabled>${placeholder}</option>`
        );

        element.getOptionsValue({
            urlAddress: urlAddress,
            requestData: requestData,
            callback: result => {

                $.each(result, function (key, item) {
                    element.append(
                        `<option value="${item.id}">${item.title}</option>`
                    );
                });

                element.prop('disabled', false);
            }
        });
    };


    let productCounter = 1;


    $("#productAppend").on('click', function () {

        $("#productRequestTableBody").append(makeProductRow(productCounter));

        const row = $(`#productRequestTableBody tr:last`);

        row.find(".carsOptionsSelect").select2({
            width: '100%'
        });

        row.find(".requestAmount").numberInput(2);

        const group = row.find(".carGroupId");

        loadOptions(
            group,
            '/CarsGroup/getCarGroups',
            {},
            'گروه خودرو'
        );

        productCounter++;
    });


    $("#productRequestTableBody").on('click', '.removeRequestRow', function () {

        $(this).closest('tr').remove();

    });


    $("#productRequestTableBody").on('change', '.carGroupId', function () {

        const rowCount = $(this).data('count');

        const brand = $(`#car_brand_id_${rowCount}`);
        const model = $(`#car_model_id_${rowCount}`);
        const tip = $(`#car_tip_id_${rowCount}`);

        model.prop('disabled', true)
            .empty()
            .append('<option selected disabled>مدل خودرو</option>');

        tip.prop('disabled', true)
            .empty()
            .append('<option selected disabled>تیپ خودرو</option>');

        loadOptions(
            brand,
            '/CarsBrand/getCarBrands',
            {
                carGroupId: $(this).val()
            },
            'برند خودرو'
        );

    });


    $("#productRequestTableBody").on('change', '.carBrandId', function () {

        const rowCount = $(this).data('count');

        const model = $(`#car_model_id_${rowCount}`);
        const tip = $(`#car_tip_id_${rowCount}`);

        tip.prop('disabled', true)
            .empty()
            .append('<option selected disabled>تیپ خودرو</option>');

        loadOptions(
            model,
            '/CarsModel/getCarModel',
            {
                carBrandId: $(this).val()
            },
            'مدل خودرو'
        );

    });


    $("#productRequestTableBody").on('change', '.carModelId', function () {

        const rowCount = $(this).data('count');

        const tip = $(`#car_tip_id_${rowCount}`);

        loadOptions(
            tip,
            '/CarsTip/getCarTips',
            {
                carModelId: $(this).val()
            },
            'تیپ خودرو'
        );

    });

    $("#productRequestTableBody").on('change', '.carGroupId, .carBrandId, .carModelId', function () {

        const rowCount = $(this).data('count');

        $(`.inquiryRequestRow[data-count="${rowCount}"]`)
            .addClass('disabled')
            .css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });

    });

    $("#productRequestTableBody").on('change', '.carTipId', function () {

        const rowCount = $(this).data('count');

        const inquiryButton = $(`.inquiryRequestRow[data-count="${rowCount}"]`);

        if ($(this).val()) {
            inquiryButton.removeClass('disabled').css({
                'pointer-events': 'auto',
                'opacity': '1'
            });
        } else {
            inquiryButton.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

    });


    $("#productRequestTableBody").on('click', '.inquiryRequestRow', function (e) {

        e.preventDefault();

        if ($(this).hasClass('disabled')) {
            return;
        }

        const rowCount = $(this).data('count');

        const row = $(this).closest('tr');

        const carData = {
            car_group_id: row.find('.carGroupId').val(),
            car_brand_id: row.find('.carBrandId').val(),
            car_model_id: row.find('.carModelId').val(),
            car_tip_id: row.find('.carTipId').val()
        };

        if (!carData.car_group_id ||
            !carData.car_brand_id ||
            !carData.car_model_id ||
            !carData.car_tip_id) {
            return;
        }

        const getParkingInventory = () => {

            const container = $('#parkingInventoryResult');

            container.html(`
            <div class="text-center p-3">
                <i class="bx bx-loader-alt bx-spin font-large-2"></i>
                <div class="mt-1">در حال دریافت اطلاعات موجودی پارکینگ...</div>
            </div>
        `);

            $.ajax({
                url: '/ParkingInventory/parkingInventoryInquiry',
                type: 'POST',
                data: carData,
                success: function (response) {
                    container.html(response);
                },
                error: function () {
                    container.html(`
                    <div class="alert alert-danger">
                        دریافت اطلاعات موجودی پارکینگ با خطا مواجه شد.
                    </div>
                `);
                }
            });

        };


        const getActiveSalesPlans = () => {

            const container = $('#activeSalesPlansResult');

            container.html(`
            <div class="text-center p-3">
                <i class="bx bx-loader-alt bx-spin font-large-2"></i>
                <div class="mt-1">در حال دریافت طرح‌های فروش فعال...</div>
            </div>
        `);

            $.ajax({
                url: '/Salesplans/activeSalesplans',
                type: 'POST',
                data: carData,
                success: function (response) {
                    container.html(response);
                },
                error: function () {
                    container.html(`
                    <div class="alert alert-danger">
                        دریافت طرح‌های فروش با خطا مواجه شد.
                    </div>
                `);
                }
            });

        };


        Swal.fire({
            title: 'استعلام خودرو',
            width: '1000px',
            html: `
            <div class="text-left">

                <ul class="nav nav-tabs" role="tablist">

                    <li class="nav-item">
                        <a class="nav-link active"
                           data-toggle="tab"
                           href="#parkingInventoryTab"
                           role="tab">
                            <i class="bx bx-building-house mr-1"></i>
                            موجودی پارکینگ
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           data-toggle="tab"
                           href="#activeSalesPlansTab"
                           role="tab">
                            <i class="bx bx-purchase-tag mr-1"></i>
                            طرح‌های فروش فعال
                        </a>
                    </li>

                </ul>

                <div class="tab-content p-2">

                    <div class="tab-pane fade show active"
                         id="parkingInventoryTab"
                         role="tabpanel">

                        <div id="parkingInventoryResult">
                            <div class="text-center p-3">
                                در حال دریافت اطلاعات...
                            </div>
                        </div>

                    </div>

                    <div class="tab-pane fade"
                         id="activeSalesPlansTab"
                         role="tabpanel">

                        <div id="activeSalesPlansResult">
                            <div class="text-center p-3 text-muted">
                                برای دریافت اطلاعات، وارد این تب شوید.
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        `,
            showConfirmButton: false,
            showCloseButton: true,
            didOpen: function () {

                getParkingInventory();

                $('.swal2-html-container').on('shown.bs.tab', 'a[data-toggle="tab"]', function (e) {

                    if ($(e.target).attr('href') === '#activeSalesPlansTab') {

                        if (!$('#activeSalesPlansResult').data('loaded')) {
                            $('#activeSalesPlansResult').data('loaded', true);
                            getActiveSalesPlans();
                        }

                    }

                });

            }
        });

    });

});
