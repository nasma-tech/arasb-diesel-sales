$(function () {

// Start Of Payment Step

    let paymentIndex = 0;

    const paymentList = $('.paymentList');
    const submitButton = $('.submitPayment');

    function toggleSubmitPayment() {
        submitButton.toggle($('.new-payment-item').length > 0);
    }

    function getPaymentMethods() {

        let methods = JSON.parse(paymentList.attr('data-payment-methods') || '[]');

        let options = '<option selected disabled value="">لطفا یک مورد را انتخاب کنید</option>';

        methods.forEach(function (method) {
            options += `
                <option value="${method.id}">
                    ${method.method_title}
                </option>
            `;
        });

        return options;
    }

    function createPayment() {

        let payment = `
            <div class="card payment-item new-payment-item border mb-2">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="payment-title">اطلاعات پرداخت</h6>

                        <button type="button" class="btn btn-danger btn-sm removePayment">
                            <i class="bx bx-trash"></i>
                            حذف
                        </button>
                    </div>

                    <div class="row">

                        <div class="col-md-4">
                            <label>مبلغ پرداختی</label>
                            <input type="text"
                                   class="form-control amount"
                                   name="payments[${paymentIndex}][payment_amount]"
                                   placeholder="مبلغ پرداختی">
                        </div>

                        <div class="col-md-4">
                            <label>تاریخ پرداخت</label>
                            <input type="text"
                                   class="form-control date"
                                   name="payments[${paymentIndex}][payment_date]"
                                   placeholder="تاریخ پرداخت">
                        </div>

                        <div class="col-md-4">
                            <label>روش پرداخت</label>
                            <select class="form-control"
                                    name="payments[${paymentIndex}][payment_method_id]">
                                ${getPaymentMethods()}
                            </select>
                        </div>

                        <div class="col-md-4 mt-1">
                            <label>شماره پیگیری</label>
                            <input type="text"
                                   class="form-control"
                                   name="payments[${paymentIndex}][payment_tracking_code]"
                                   placeholder="شماره پیگیری">
                        </div>

                        <div class="col-md-4 mt-1">
                            <label>مستندات</label>
                            <input type="file"
                                   class="form-control"
                                   name="payments[${paymentIndex}][payment_document]">
                        </div>

                        <div class="col-md-12 mt-1">
                            <label>توضیحات</label>
                            <textarea class="form-control"
                                      name="payments[${paymentIndex}][payment_description]"
                                      placeholder="توضیحات پرداخت"
                                      style="resize: none"></textarea>
                        </div>

                    </div>
                </div>
            </div>
        `;

        let newPayment = $(payment);

        paymentList.append(newPayment);

        newPayment.find('.amount').numberInputAndDecimal();
        newPayment.find('.date').datePicker();
        newPayment.find('select').select2();

        paymentIndex++;

        toggleSubmitPayment();
    }

    toggleSubmitPayment();

    $('.addPayment').on('click', function () {
        createPayment();
    });

    $(document).on('click', '.removePayment', function () {

        $(this).closest('.new-payment-item').remove();

        toggleSubmitPayment();
    });

    submitButton.on('click', function () {

        if ($('.new-payment-item').length === 0) {
            return;
        }

        let formData = new FormData($('#mainFormData')[0]);

        $.ajax({
            url: '/SalesContracts/addPayments',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: result => {

                if (result === 'addPaymentsSuccessfully') {

                    Swal.fire({
                        icon: 'success',
                        title: 'ثبت پرداختی با موفقیت انجام شد',
                        confirmButtonText: 'تایید',
                        preConfirm: () => {
                            location.reload();
                        }
                    });

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'ثبت پرداختی با شکست مواجه شد',
                        confirmButtonText: 'تایید'
                    });

                }

            }
        });

    });

    $(document).on('click', '.showDocument', function () {

        let file = $(this).data('file');
        let url = file;

        let extension = file.split('.').pop().toLowerCase();

        if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {

            Swal.fire({
                imageUrl: url,
                width: 1000,
                showCloseButton: true,
                showConfirmButton: false
            });

        } else {

            Swal.fire({
                title: 'مستند پرداخت',
                html: `<iframe src="${url}" width="100%" height="500px"></iframe>`,
                width: 1000,
                showCloseButton: true,
                showConfirmButton: false
            });

        }

    });

    $(document).on('click', '.deleteOldPayments', function () {

        let id = $(this).data('id');

        Swal.fire({
            icon: 'warning',
            title: 'آیا از حذف این پرداختی اطمینان دارید؟',
            showCancelButton: true,
            confirmButtonText: 'بله',
            cancelButtonText: 'خیر'
        }).then((result) => {

            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: '/SalesContracts/deleteOldPayments',
                type: 'POST',
                data: {id},
                success: res => {

                    if (res === 'deleteOldPaymentsSuccessfully') {

                        Swal.fire({
                            icon: 'success',
                            title: 'حذف پرداختی با موفقیت انجام شد',
                            confirmButtonText: 'تایید'
                        }).then(() => {
                            location.reload();
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'حذف پرداختی با شکست مواجه شد',
                            confirmButtonText: 'تایید'
                        });

                    }

                }
            });

        });

    });

// End Of Payment Step



// Start Of Allocation Step

    const allocationList = $('.allocationList');
    const submitAllocationButton = $('.submitAllocation');

    let allocationType = null;
    let selectedAllocation = null;

    function updateAllocationCount(count) {

        $('.allocation-count').text(count + ' محصول');
        $('.allocation-selected-count').text(count + ' محصول');

        submitAllocationButton.toggle(count > 0 && selectedAllocation !== null);

    }

    function showEmptyAllocation() {

        allocationList.html(`
            <div class="allocation-empty text-center py-5">
                <i class="bx bx-package"></i>
                <h6 class="mt-2">هنوز محصولی تخصیص داده نشده است</h6>
                <small class="text-muted">ابتدا نوع تخصیص را انتخاب کنید.</small>
            </div>
        `);

        updateAllocationCount(0);

    }

    function showAllocationSelector() {

        allocationList.html('');

        $('.allocation-type-selector').show();
        $('input[name="allocation_type"]').prop('disabled', false);

        selectedAllocation = null;

        updateAllocationCount(0);

    }

    function showSelectedAllocation() {

        if (!selectedAllocation) {
            return;
        }

        let details = '';

        if (selectedAllocation.allocation_type === '2') {

            details = `
                <div class="allocation-product-details">
                    <span>گروه خودرو: ${selectedAllocation.group || '---'}</span>
                    <span>سال تولید: ${selectedAllocation.year || '---'}</span>
                    <span>کارکرد: ${selectedAllocation.mileage || '---'}</span>
                    <span>وضعیت: ${selectedAllocation.condition || '---'}</span>
                    <span>پارکینگ: ${selectedAllocation.location || '---'}</span>
                </div>
                <strong class="text-primary mt-2 d-block">
                    ${selectedAllocation.price || '---'}
                </strong>
            `;

        } else {

            details = `
                <div class="allocation-product-details">
                    <span>گروه خودرو: ${selectedAllocation.group || '---'}</span>
                </div>
            `;

        }

        allocationList.html(`
            <div class="card allocation-card border mb-2">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <h6 class="font-weight-bold mb-0">
                            <i class="bx bx-check-circle text-success"></i>
                            ${selectedAllocation.title}
                        </h6>

                        <button type="button" class="btn btn-outline-primary btn-sm changeAllocationProduct">
                            <i class="bx bx-edit"></i>
                            تغییر محصول
                        </button>

                    </div>

                    <div class="row align-items-center mt-3">

                        ${selectedAllocation.image ? `
                            <div class="col-md-2">
                                <img src="${selectedAllocation.image}"
                                     class="allocation-product-image"
                                     alt="تصویر محصول">
                            </div>
                        ` : ''}

                        <div class="col-md-10">
                            ${details}
                        </div>

                    </div>

                </div>
            </div>
        `);

        updateAllocationCount(1);

    }

    function showExistingAllocation() {

        let allocationId = allocationList.attr('data-allocation-id');
        let type = String(allocationList.attr('data-allocation-type'));
        let referenceId = String(allocationList.attr('data-allocation-reference-id'));

        if (!allocationId || allocationId === '0') {
            showEmptyAllocation();
            return;
        }

        let product;
        let allocation = {
            id: allocationId,
            allocation_type: type,
            allocation_reference_id: referenceId
        };

        if (type === '2') {

            product = $('.parking-product-item').filter(function () {
                return String($(this).attr('data-id')) === referenceId;
            }).first();

            allocation.title = product.attr('data-title') || 'خودرو';
            allocation.group = product.attr('data-group');
            allocation.year = product.attr('data-year');
            allocation.mileage = product.attr('data-mileage');
            allocation.condition = product.attr('data-condition');
            allocation.location = product.attr('data-location');
            allocation.price = Number(product.attr('data-price') || 0).toLocaleString('en-US') + ' ریال';
            allocation.image = product.find('.parking-images img').first().attr('src') || '/Storage/DefaultImages/truck-default.png';

        } else if (type === '1') {

            product = $('.sales-plan-product-item').filter(function () {
                return String($(this).attr('data-id')) === referenceId;
            }).first();

            allocation.title = product.attr('data-title') || 'محصول مصوبه';
            allocation.group = product.attr('data-group');

        } else {

            showEmptyAllocation();
            return;

        }

        $('.allocation-type-selector').hide();

        $('input[name="allocation_type"]').prop('disabled', true);

        let details = '';

        if (type === '2') {

            details = `
                <div class="allocation-product-details">
                    <span>گروه خودرو: ${allocation.group || '---'}</span>
                    <span>سال تولید: ${allocation.year || '---'}</span>
                    <span>کارکرد: ${allocation.mileage || '---'}</span>
                    <span>وضعیت: ${allocation.condition || '---'}</span>
                    <span>پارکینگ: ${allocation.location || '---'}</span>
                </div>
                <strong class="text-primary mt-2 d-block">${allocation.price}</strong>
            `;

        } else {

            details = `
                <div class="allocation-product-details">
                    <span>گروه خودرو: ${allocation.group || '---'}</span>
                </div>
            `;

        }

        allocationList.html(`
            <div class="card allocation-card border mb-2">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <h6 class="font-weight-bold mb-0">
                            ${allocation.title}
                        </h6>

                        <button type="button"
                                class="btn btn-outline-danger btn-sm deleteOldAllocation"
                                data-id="${allocation.id}">
                            <i class="bx bx-trash"></i>
                            حذف تخصیص
                        </button>

                    </div>

                    <div class="row align-items-center mt-3">

                        ${allocation.image ? `
                            <div class="col-md-2">
                                <img src="${allocation.image}"
                                     class="allocation-product-image"
                                     alt="تصویر محصول">
                            </div>
                        ` : ''}

                        <div class="col-md-10">
                            ${details}
                        </div>

                    </div>

                </div>
            </div>
        `);

        updateAllocationCount(1);

    }

    function createAllocationSelector() {

        let selector = '';

        if (allocationType === '2') {

            selector = `
                <div class="form-group mb-3">
                    <label>انتخاب پارکینگ</label>
                    <select class="form-control allocation-parking-select">
                        ${$('.parking-filter-select').html()}
                    </select>
                </div>
                <div class="row allocation-card-products"></div>
            `;

        } else if (allocationType === '1') {

            selector = `
                <div class="form-group mb-3">
                    <label>انتخاب مصوبه</label>
                    <select class="form-control allocation-sales-plan-select">
                        ${$('.sales-plan-filter-select').html()}
                    </select>
                </div>
                <div class="row allocation-card-products"></div>
            `;

        }

        allocationList.html(`
            <div class="card allocation-card border">
                <div class="card-body">
                    ${selector}
                </div>
            </div>
        `);

        allocationList.find('select').select2({
            width: '100%',
            placeholder: 'انتخاب کنید'
        });

    }

    $('input[name="allocation_type"]').on('change', function () {

        allocationType = String($(this).val());

        createAllocationSelector();

        selectedAllocation = null;

        updateAllocationCount(0);

    });

    $(document).on('change', '.allocation-parking-select', function () {

        let parkingId = $(this).val();
        let productsList = allocationList.find('.allocation-card-products');

        productsList.empty();

        if (!parkingId) {
            return;
        }

        $('.parking-product-item').each(function () {

            let product = $(this);

            if (String(product.attr('data-parking-id')) !== String(parkingId)) {
                return;
            }

            let card = product.find('.col-md-4').first().clone();

            card.attr('data-product-id', product.attr('data-id'));
            card.attr('data-title', product.attr('data-title'));
            card.attr('data-group', product.attr('data-group'));
            card.attr('data-year', product.attr('data-year'));
            card.attr('data-mileage', product.attr('data-mileage'));
            card.attr('data-condition', product.attr('data-condition'));
            card.attr('data-location', product.attr('data-location'));
            card.attr('data-price', product.attr('data-price'));

            productsList.append(card);

        });

        if (productsList.children().length === 0) {

            productsList.html(`
                <div class="col-12">
                    <div class="alert alert-light text-center">
                        خودرویی در این پارکینگ وجود ندارد.
                    </div>
                </div>
            `);

        }

    });

    $(document).on('change', '.allocation-sales-plan-select', function () {

        let salesPlanId = $(this).val();
        let productsList = allocationList.find('.allocation-card-products');

        productsList.empty();

        if (!salesPlanId) {
            return;
        }

        $('.sales-plan-product-item').each(function () {

            let product = $(this);

            if (String(product.attr('data-sales-plan-id')) !== String(salesPlanId)) {
                return;
            }

            let card = $(`
                <div class="col-md-4 mb-3 sales-plan-product-card">

                    <div class="card h-100">
                        <div class="card-body">

                            <h6 class="font-weight-bold sales-plan-product-title"></h6>

                            <p class="sales-plan-product-group"></p>

                            <button type="button" class="btn btn-primary btn-sm selectSalesPlanProduct">
                                <i class="bx bx-plus"></i>
                                انتخاب محصول
                            </button>

                        </div>
                    </div>

                </div>
            `);

            card.attr('data-product-id', product.attr('data-id'));
            card.find('.sales-plan-product-title').text(product.attr('data-title'));
            card.find('.sales-plan-product-group').text('گروه خودرو: ' + (product.attr('data-group') || '---'));

            productsList.append(card);

        });

        if (productsList.children().length === 0) {

            productsList.html(`
                <div class="col-12">
                    <div class="alert alert-light text-center">
                        محصولی در این مصوبه وجود ندارد.
                    </div>
                </div>
            `);

        }

    });

    $(document).on('click', '.selectParking', function () {

        let card = $(this).closest('.col-md-4');

        selectedAllocation = {
            allocation_type: '2',
            allocation_reference_id: String(card.attr('data-product-id')),
            title: card.attr('data-title'),
            group: card.attr('data-group'),
            year: card.attr('data-year'),
            mileage: card.attr('data-mileage'),
            condition: card.attr('data-condition'),
            location: card.attr('data-location'),
            price: Number(card.attr('data-price') || 0).toLocaleString('en-US') + ' ریال',
            image: card.find('.parking-images img').first().attr('src') || '/Storage/DefaultImages/truck-default.png'
        };

        showSelectedAllocation();

    });

    $(document).on('click', '.selectSalesPlanProduct', function () {

        let card = $(this).closest('.sales-plan-product-card');

        let productId = card.attr('data-product-id');

        let product = $('.sales-plan-product-item').filter(function () {
            return String($(this).attr('data-id')) === String(productId);
        }).first();

        selectedAllocation = {
            allocation_type: '1',
            allocation_reference_id: String(productId),
            title: product.attr('data-title') || 'محصول مصوبه',
            group: product.attr('data-group')
        };

        showSelectedAllocation();

    });

    $(document).on('click', '.changeAllocationProduct', function () {

        selectedAllocation = null;

        createAllocationSelector();

        updateAllocationCount(0);

        if (allocationType === '2') {
            allocationList.find('.allocation-parking-select').trigger('change');
        }

    });

    submitAllocationButton.on('click', function () {

        if (!selectedAllocation) {
            return;
        }

        let contractId = $('#mainFormData [name="sale_contract_id"]').val()
            || $('#mainFormData [name="id"]').val();

        $.ajax({
            url: '/SalesContracts/addAllocation',
            type: 'POST',
            data: {
                sale_contract_id: contractId,
                allocation_type: selectedAllocation.allocation_type,
                allocation_reference_id: selectedAllocation.allocation_reference_id
            },
            success: function (result) {

                if (result === 'addAllocationSuccessfully') {

                    Swal.fire({
                        icon: 'success',
                        title: 'تخصیص با موفقیت ثبت شد',
                        confirmButtonText: 'تایید'
                    }).then(() => {
                        location.reload();
                    });

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'ثبت تخصیص با شکست مواجه شد',
                        confirmButtonText: 'تایید'
                    });

                }

            }
        });

    });

    $(document).on('click', '.deleteOldAllocation', function () {

        let id = $(this).data('id');

        Swal.fire({
            icon: 'warning',
            title: 'آیا از حذف تخصیص اطمینان دارید؟',
            showCancelButton: true,
            confirmButtonText: 'بله',
            cancelButtonText: 'خیر'
        }).then((result) => {

            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: '/SalesContracts/deleteOldAllocation',
                type: 'POST',
                data: {id},
                success: function (res) {

                    if (res === 'deleteOldAllocationSuccessfully') {

                        Swal.fire({
                            icon: 'success',
                            title: 'حذف تخصیص با موفقیت انجام شد',
                            confirmButtonText: 'تایید'
                        }).then(() => {
                            location.reload();
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'حذف تخصیص با شکست مواجه شد',
                            confirmButtonText: 'تایید'
                        });

                    }

                }
            });

        });

    });

    $(document).on('click', '.parking-next', function () {

        let slider = $(this).siblings('.parking-images');
        let width = slider.find('.parking-image-item').first().outerWidth();

        slider.stop().animate({
            scrollLeft: slider.scrollLeft() + width
        }, 450);

    });

    $(document).on('click', '.parking-prev', function () {

        let slider = $(this).siblings('.parking-images');
        let width = slider.find('.parking-image-item').first().outerWidth();

        slider.stop().animate({
            scrollLeft: slider.scrollLeft() - width
        }, 450);

    });

    // Initial State

    showExistingAllocation();

// End Of Allocation Step

// Start Of Exit Step



    $('#customerType').on('change', function () {

        const type = $(this).val();

        $('#individualCustomer').toggleClass('d-none', type !== '1');
        $('#legalCustomer').toggleClass('d-none', type !== '2');

    });

    $('#parkingVehicleInfo').toggleClass(
        'd-none',
        Number(allocationType) !== 2
    );

// End Of Exit Step

});