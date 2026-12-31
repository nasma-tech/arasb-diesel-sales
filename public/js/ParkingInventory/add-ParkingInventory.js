$(function () {
    const group_id = $('#car_group_id');
    const brand_id = $('#car_brand_id');
    const model_id = $('#car_model_id');
    const tip_id = $('#car_tip_id');
    const has_plate = $('#has_plate');


    $('#car_mileage').numberInputAndDecimal()
    $('#production_year').numberInput(4)
    $('#plate_first_number').numberInput(2)
    $('#plate_second_number').numberInput(3)
    $('#plate_city').numberInput(2)
    $('#price_amount').numberInputAndDecimal()



    const plate = $('.plate');
    const plateFields = plate.find(':input');

    function togglePlateFields() {
        const hasPlate = has_plate.val() == 0;

        if (hasPlate) {
            plate.stop(true, true).fadeIn();
        } else {
            plate.stop(true, true).fadeOut();

            plateFields.each(function () {
                $(this).val('').trigger('change');
            });
        }

        plateFields.prop('required', hasPlate);
    }

    has_plate.on('change', togglePlateFields);

    togglePlateFields();

    group_id.on('change', function () {
        brand_id.removeAttr('disabled');
        model_id.attr('disabled', true).empty();
        tip_id.attr('disabled', true).empty();
        brand_id.empty();

        $(this).getOptionsValue({
            urlAddress: '/CarsBrand/getCarBrands',
            callback: result => {
                brand_id.append(`<option selected disabled>لطفا یک مورد را انتخاب کنید</option>`);

                $.each(result, function (key, item) {
                    brand_id.append(`<option value="${item.id}">${item.title}</option>`);
                });
            }
        });
    });

    brand_id.on('change', function () {
        model_id.removeAttr('disabled');
        model_id.empty();
        tip_id.attr('disabled', true).empty();
        $(this).getOptionsValue({
            urlAddress: '/CarsModel/getCarModel',
            callback: result => {
                model_id.append(`<option selected disabled>لطفا یک مورد را انتخاب کنید</option>`);

                $.each(result, function (key, item) {
                    model_id.append(`<option value="${item.id}">${item.title}</option>`);
                });
            },
            requestData: {
                carBrandId: $(this).val()
            }
        });
    });

    model_id.on('change', function () {
        tip_id.removeAttr('disabled').empty();
        $(this).getOptionsValue({
            urlAddress: '/CarsTip/getCarTips',
            callback: result => {
                tip_id.append(`<option selected disabled>لطفا یک مورد را انتخاب کنید</option>`);

                $.each(result, function (key, item) {
                    tip_id.append(`<option value="${item.id}">${item.title}</option>`);
                });
            },
            requestData: {
                carModelId: $(this).val()
            }
        });
    });

    const imageRead = () => {
        return `
        <div class="row mb-2 pictureItem align-items-end">
            <div class="col-md-5">
                <label>عنوان عکس</label>
                <input type="text" name="pictureTitle[]" class="form-control" placeholder="عنوان عکس">
            </div>
            <div class="col-md-5">
                <label>فایل عکس</label>
                <input type="file" name="pictures[]" class="form-control" accept="image/*">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-light-danger btn-sm glow btn-block removePicture">حذف</button>
            </div>
        </div>
        `
    }
    
    $('.addPicture').on('click', function () {
        $('.pictureDiv').append(imageRead());
    });
    $('.pictureDiv').on('click','.removePicture',function () {
        $(this).closest('.pictureItem').remove();
    });



    $('head').append(`
    <style>
    

.iran-plate-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
    padding: 15px 0;
}

.iran-plate {
    display: flex;
    align-items: stretch;
    width: 100%;
    max-width: 550px;
    height: 115px;
    background: #fff;
    border: 3px solid #252525;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
    box-sizing: border-box;
}

/* بخش IR */
.plate-country {
    width: 75px;
    min-width: 75px;
    height: 100%;
    background: #003399;
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-weight: bold;
    font-size: 17px;
    flex-shrink: 0;
}

.plate-country span:first-child {
    font-size: 30px;
    font-weight: 800;
}

/* ورودی‌های اصلی پلاک */
.iran-plate input,
.iran-plate select {
    height: 100% !important;
    min-width: 0;
    margin: 0 !important;
    border: none !important;
    outline: none !important;
    border-radius: 0 !important;
    background-color: #fff !important;
    color: #222 !important;
    text-align: center !important;
    font-family: inherit;
    font-weight: 800 !important;
    box-shadow: none !important;
    box-sizing: border-box;
    padding: 0 5px !important;
}

.iran-plate input:focus,
.iran-plate select:focus {
    background-color: #f4f8ff !important;
}

/* شماره‌های پلاک */
.plate-number {
    flex: 1;
    width: 0;
    font-size: 36px !important;
    line-height: normal;
}

/* حرف پلاک */
.plate-letter {
    flex: 1;
    width: 0;
    font-size: 27px !important;
    border-left: 1px solid #ddd !important;
    border-right: 1px solid #ddd !important;
}

/* کد شهر */
.plate-city {
    width: 85px;
    min-width: 85px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-left: 2px solid #252525;
    flex-shrink: 0;
}

.plate-city input {
    width: 100%;
    height: 75px !important;
    font-size: 34px !important;
    font-weight: 800 !important;
}

.plate-city small {
    text-align: center;
    font-size: 13px;
    font-weight: 600;
    color: #555;
    margin-top: -5px;
}

/* سایر بخش‌ها */
.pictureItem {
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    background: #fafafa;
}

.pictureItem label {
    font-weight: 600;
}

.pictureItem .removePicture {
    width: 100%;
}

.card.shadow {
    border-radius: 8px;
}

.card-body > .divider {
    margin-bottom: 25px;
}

/* تبلت */
@media (max-width: 767px) {
    .iran-plate {
        max-width: 480px;
        height: 100px;
    }

    .plate-country {
        width: 65px;
        min-width: 65px;
    }

    .plate-number {
        font-size: 31px !important;
    }

    .plate-letter {
        font-size: 24px !important;
    }

    .plate-city {
        width: 75px;
        min-width: 75px;
    }

    .plate-city input {
        height: 65px !important;
        font-size: 29px !important;
    }

    .pictureItem > div {
        margin-bottom: 10px;
    }
}

/* موبایل */
@media (max-width: 400px) {
    .iran-plate {
        max-width: 100%;
        height: 80px;
    }

    .plate-country {
        width: 48px;
        min-width: 48px;
        font-size: 12px;
    }

    .plate-country span:first-child {
        font-size: 21px;
    }

    .plate-number {
        font-size: 23px !important;
    }

    .plate-letter {
        font-size: 19px !important;
    }

    .plate-city {
        width: 60px;
        min-width: 60px;
    }

    .plate-city input {
        height: 50px !important;
        font-size: 23px !important;
    }

    .plate-city small {
        font-size: 10px;
    }
}


    </style>
`);
})