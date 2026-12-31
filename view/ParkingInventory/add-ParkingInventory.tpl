{include "sections/header.tpl"}
{include "sections/top-bar.tpl"}
{include "sections/side-menu.tpl"}

<div class="app-content content">
    <div class="content-wrapper">
        {$flashMessageHelper->formCallBack()}

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title" style="float: right">
                            افزودن {$singleName} جدید
                        </h4>
                        {$buttonHelper->refreshAndBackButton()}
                    </div>
                </div>

                <div class="card-content">
                    <div class="card-body">

                        <form action="/ParkingInventory/add" method="post" enctype="multipart/form-data">
                            {$csrf->csrfTokenInput()}

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <div class="card shadow h-100">
                                        <div class="card-content">
                                            <div class="card-body">

                                                <div class="divider">
                                                    <div class="divider-text">اطلاعات شهربانی</div>
                                                </div>
                                                <div class="form-group mt-4">
                                                    <label for="has_plate">
                                                       وضعیت پلاک
                                                    </label>
                                                    <select
                                                           id="has_plate"
                                                           name="has_plate"
                                                           class="select2"
                                                           required>
                                                        <option value="0" selected>پلاک دارد</option>
                                                        <option value="1">فاقد پلاک</option>
                                                    </select>
                                                </div>
                                                <div class="form-group text-center mt-4 plate">
                                                    <label class="font-weight-bold mb-3">
                                                        شماره پلاک خودرو
                                                    </label>

                                                    <div class="iran-plate-wrapper" dir="ltr">
                                                        <div class="iran-plate">

                                                            <div class="plate-country">
                                                                <span>IR</span>
                                                                <span>ایران</span>
                                                            </div>

                                                            <input type="text"
                                                                   name="plate_first_number"
                                                                   id="plate_first_number"
                                                                   class="plate-input plate-number"
                                                                   placeholder="00">

                                                            <select name="plate_letter"
                                                                    class="plate-letter"
                                                                    id="plate_letter"
                                                                    required>
                                                                <option value="" selected disabled>حرف</option>
                                                                {foreach $plate_letters as $letter}
                                                                    <option value="{$letter}">
                                                                        {$letter}
                                                                    </option>
                                                                {/foreach}
                                                            </select>

                                                            <input type="text"
                                                                   name="plate_second_number"
                                                                   id="plate_second_number"
                                                                   class="plate-input plate-number"
                                                                   placeholder="000">

                                                            <div class="plate-city">
                                                                <input type="text"
                                                                       name="plate_city"
                                                                       id="plate_city"
                                                                       class="plate-input"
                                                                       placeholder="00">
                                                                <small>ایران</small>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group mt-4">
                                                    <label for="chassis_number">
                                                        شماره شاسی
                                                    </label>
                                                    <input type="text"
                                                           id="chassis_number"
                                                           name="chassis_number"
                                                           class="form-control"
                                                           dir="ltr"
                                                           required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="card shadow h-100">
                                        <div class="card-content">
                                            <div class="card-body">
                                                <div class="card-header">
                                                    <div class="divider divider-left">
                                                        <div class="divider-text" style="font-size: 11px">اطلاعات فنی خودرو</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="production_year">سال تولید</label>
                                                        <input type="text"
                                                               id="production_year"
                                                               name="production_year"
                                                               class="form-control"
                                                               required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="car_mileage">کارکرد (کیلومتر)</label>
                                                        <input type="text"
                                                               id="car_mileage"
                                                               name="car_mileage"
                                                               class="form-control"
                                                               required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="condition_id">وضعیت بدنه</label>
                                                        <select type="text"
                                                                id="condition_id"
                                                                name="condition_id"
                                                                class="select2"
                                                                required>
                                                            <option value="" selected disabled>لطفا یک مورد را انتخاب
                                                                کنید
                                                            </option>
                                                            {foreach $conditions as $condition}
                                                                <option value="{$condition->id}">{$condition->condition_title}</option>
                                                            {/foreach}
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="description">توضیحات</label>
                                                        <textarea id="description"
                                                                  name="description"
                                                                  class="form-control"
                                                                  rows="7"
                                                                  style="resize: none"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="card shadow h-100">
                                        <div class="card-content">
                                            <div class="card-body">

                                                <div class="divider">
                                                    <div class="divider-text">اطلاعات خودرو</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 mb-2">
                                                        <label for="price_amount">قیمت خودرو</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" id="price_amount" name="price_amount">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text">ریال</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="parking_id">پارکینگ</label>
                                                        <select id="parking_id"
                                                                name="parking_id"
                                                                class="select2 form-control"
                                                                required>
                                                            <option value="" selected disabled>
                                                                لطفا یک مورد را انتخاب کنید
                                                            </option>
                                                            {foreach $parkings as $parking}
                                                                <option value="{$parking->id}">
                                                                    {$parking->parking_title}
                                                                </option>
                                                            {/foreach}
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="owner_type">مالکیت خودرو</label>
                                                        <select id="owner_type"
                                                                name="owner_type"
                                                                class="select2 form-control"
                                                                required>
                                                            <option value="" selected disabled>
                                                                لطفا یک مورد را انتخاب کنید
                                                            </option>
                                                            {foreach $owner_type_option as $key => $option}
                                                                <option value="{$key}">
                                                                    {$option}
                                                                </option>
                                                            {/foreach}
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mt-2">
                                                        <label for="car_group_id">گروه محصول</label>
                                                        <select id="car_group_id"
                                                                name="car_group_id"
                                                                class="select2 form-control"
                                                                required>
                                                            <option value="" selected disabled>
                                                                لطفا یک مورد را انتخاب کنید
                                                            </option>
                                                            {foreach $carGroups as $carGroup}
                                                                <option value="{$carGroup->id}">
                                                                    {$carGroup->title}
                                                                </option>
                                                            {/foreach}
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mt-2">
                                                        <label for="car_brand_id">برند محصول</label>
                                                        <select id="car_brand_id"
                                                                name="car_brand_id"
                                                                class="select2 form-control"
                                                                disabled
                                                                required>
                                                            <option value="" selected disabled>
                                                                لطفا یک مورد را انتخاب کنید
                                                            </option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mt-2">
                                                        <label for="car_model_id">مدل محصول</label>
                                                        <select id="car_model_id"
                                                                name="car_model_id"
                                                                class="select2 form-control"
                                                                disabled
                                                                required>
                                                            <option value="" selected disabled>
                                                                لطفا یک مورد را انتخاب کنید
                                                            </option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mt-2">
                                                        <label for="car_tip_id">تیپ محصول</label>
                                                        <select id="car_tip_id"
                                                                name="car_tip_id"
                                                                class="select2 form-control"
                                                                disabled
                                                                required>
                                                            <option value="" selected disabled>
                                                                لطفا یک مورد را انتخاب کنید
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="card shadow">
                                        <div class="card-content" style="height: 400px;overflow-y: auto;">
                                            <div class="card-body">
                                                <div class="divider">
                                                    <div class="divider-text">عکس های خودرو</div>
                                                </div>
                                                <div class="pictureDiv mt-3">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer border-top">
                                            <button type="button"
                                                    class="btn btn-light-success glow btn-sm addPicture">
                                                <i class="feather icon-plus"></i>
                                                افزودن عکس
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-12 d-flex justify-content-end">
                                    <button type="submit"
                                            class="btn btn-primary btn-sm glow">
                                        ثبت اطلاعات
                                    </button>
                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{include "sections/footer.tpl"}
