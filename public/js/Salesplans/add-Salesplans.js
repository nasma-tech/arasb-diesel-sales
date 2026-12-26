$(function() {
    const productItem = $('.productItem');
    const available_quantity = $('#available_quantity');
    const expire_date = $('#expire_date');
    const quantity = $('.quantity');
    const date = $('.date');

    available_quantity.numberInput()
    expire_date.datePicker()

    $('#expire_type').on('change', function() {
        let value = $(this).val();
        if (value == 1) {
            quantity.show()
            date.show()
        }else if(value == 2) {
            quantity.hide()
            date.show()
            available_quantity.val('')
        }else if(value == 3) {
            quantity.show()
            date.hide()
            expire_date.val('')
        }
    })

    let counter = window.productCounter || 0;

    const ProductDataInputs = () => {
        counter++;

        return `
        <div class="col-md-12 productItem" data-counter="${counter}">
            <div class="row">
            
                <div class="col-md-12 mt-3">
                    <div class="divider">
                        <div class="divider-text">اطلاعات محصول ${counter}</div>
                    </div>
                </div>
                
                <div class="col-md-3 mt-2">
                    <label>گروه محصول</label>
                    <select class="form-control select2 car_group_id"
                            name="products[${counter}][car_group_id]" required>
                        ${carGroupsOptions}
                    </select>
                </div>

                <div class="col-md-3 mt-2">
                    <label>برند محصول</label>
                    <select class="form-control select2 car_brand_id"
                            name="products[${counter}][car_brand_id]" required disabled>
                    </select>
                </div>

                <div class="col-md-3 mt-2">
                    <label>مدل محصول</label>
                    <select class="form-control select2 car_model_id"
                            name="products[${counter}][car_model_id]" required disabled>
                    </select>
                </div>

                <div class="col-md-3 mt-2">
                    <label>تیپ محصول</label>
                    <select class="form-control select2 car_tip_id"
                            name="products[${counter}][car_tip_id]" required disabled>
                    </select>
                </div>

                <div class="col-md-12 mt-2 d-flex justify-content-end">
                    <button type="button" class="btn btn-sm btn-light-danger glow removeProduct">
                        حذف محصول
                    </button>
                </div>
            </div>
        </div>
    `;
    };

    $('.addProduct').on('click', function() {
        const productHtml = $(ProductDataInputs());

        $('.MainDiv').append(productHtml);

        productHtml.find('.select2').select2();
    });

    $('.MainDiv').on('click', '.removeProduct', function() {
        $(this).closest('.productItem').remove();
    });

    $('.MainDiv').on('change', '.car_group_id', function () {
        const product = $(this).closest('.productItem');

        const brand = product.find('.car_brand_id');
        const model = product.find('.car_model_id');
        const tip = product.find('.car_tip_id');

        brand.prop('disabled', true).empty();
        model.prop('disabled', true).empty();
        tip.prop('disabled', true).empty();

        $(this).getOptionsValue({
            urlAddress: '/CarsBrand/getCarBrands',
            callback: result => {
                brand.append(`<option selected disabled>لطفا یک مورد را انتخاب کنید</option>`);

                $.each(result, function (key, item) {
                    brand.append(`<option value="${item.id}">${item.title}</option>`);
                });

                brand.prop('disabled', false).trigger('change.select2');
            }
        });
    });

    $('.MainDiv').on('change', '.car_brand_id', function () {
        const product = $(this).closest('.productItem');

        const model = product.find('.car_model_id');
        const tip = product.find('.car_tip_id');

        model.prop('disabled', true).empty();
        tip.prop('disabled', true).empty();

        $(this).getOptionsValue({
            urlAddress: '/CarsModel/getCarModel',
            callback: result => {
                model.append(`<option selected disabled>لطفا یک مورد را انتخاب کنید</option>`);

                $.each(result, function (key, item) {
                    model.append(`<option value="${item.id}">${item.title}</option>`);
                });

                model.prop('disabled', false).trigger('change.select2');
            },
            requestData: {
                carBrandId: $(this).val()
            }
        });
    });

    $('.MainDiv').on('change', '.car_model_id', function () {
        const product = $(this).closest('.productItem');

        const tip = product.find('.car_tip_id');

        tip.prop('disabled', true).empty();

        $(this).getOptionsValue({
            urlAddress: '/CarsTip/getCarTips',
            callback: result => {
                tip.append(`<option selected disabled>لطفا یک مورد را انتخاب کنید</option>`);

                $.each(result, function (key, item) {
                    tip.append(`<option value="${item.id}">${item.title}</option>`);
                });

                tip.prop('disabled', false).trigger('change.select2');
            },
            requestData: {
                carModelId: $(this).val()
            }
        });
    });

    $('.statusDiv').on('click', '.changeStatus',function () {
        let status = $(`#status`).val();

        if (status === "1") {
            $(`#status`).val(0)
            $(this).replaceWith(`
            <span type="button" class="btn btn-icon rounded-circle btn-light-success changeStatus">
                <i class="bx bx-check"></i>
            </span>
        `)
        } else {
            $(`#status`).val(1)
            $(this).replaceWith(`
            <span type="button" class="btn btn-icon rounded-circle btn-light-danger changeStatus">
                <i class="bx bx-x"></i>
            </span>
        `)
        }
    })



})