<div class="col-md-12">

    <div class="card allocation-main-card border-0 shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">تخصیص محصولات</h5>
                <small class="text-muted">منبع محصولات موردنظر برای تخصیص را انتخاب کنید.</small>
            </div>

            <span class="badge badge-light-primary allocation-count">
                ۰ محصول
            </span>
        </div>

        <div class="card-body">

            <div class="allocation-type-selector mb-4">

                <label class="font-weight-bold mb-2">نوع تخصیص</label>

                <div class="row">

                    <div class="col-md-6 mb-2">
                        <label class="allocation-type-option">
                            <input type="radio" name="allocation_type" value="2">

                            <span class="allocation-type-content">
                                <i class="bx bx-car"></i>

                                <span>
                                    <strong>پارکینگ</strong>
                                    <small>انتخاب خودرو از موجودی پارکینگ</small>
                                </span>

                                <i class="bx bx-check-circle allocation-check"></i>
                            </span>
                        </label>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label class="allocation-type-option">
                            <input type="radio" name="allocation_type" value="1">

                            <span class="allocation-type-content">
                                <i class="bx bx-file"></i>

                                <span>
                                    <strong>مصوبه</strong>
                                    <small>انتخاب محصول از مصوبات فروش</small>
                                </span>

                                <i class="bx bx-check-circle allocation-check"></i>
                            </span>
                        </label>
                    </div>

                </div>

            </div>


            <div class="allocation-selected-section mt-4">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div>
                        <h6 class="mb-1">محصولات تخصیص‌یافته</h6>
                        <small class="text-muted allocation-selected-count">۰ محصول</small>
                    </div>

{*                    <button type="button"*}
{*                            class="btn btn-primary btn-sm addAllocation"*}
{*                            style="display:none">*}
{*                        <i class="bx bx-plus"></i>*}
{*                        افزودن محصول*}
{*                    </button>*}

                </div>

                <div class="allocationList"
                     data-allocation-id="{if isset($allocationData)}{$allocationData->id}{/if}"
                     data-allocation-type="{if isset($allocationData)}{$allocationData->allocation_type}{/if}"
                     data-allocation-reference-id="{if isset($allocationData)}{$allocationData->allocation_reference_id}{/if}">

                    {if isset($allocationData) && isset($allocationData->product)}

                        <div class="allocation-existing-product"
                             data-product-id="{$allocationData->allocation_reference_id}"
                             data-allocation-id="{$allocationData->id}"
                             data-allocation-type="{$allocationData->allocation_type}">

                            {if $allocationData->allocation_type == 2}

                                <div class="col-md-4 mb-3">
                                    <div class="card parking-card h-100">
                                        <div class="card-body">

                                            <div class="parking-slider mb-3">
                                                <button type="button" class="parking-slider-btn parking-prev">
                                                    <i class="bx bx-chevron-left"></i>
                                                </button>

                                                <div class="parking-images">
                                                    {if count($allocationData->product->parkingInventoryFile) > 0}
                                                        {foreach $allocationData->product->parkingInventoryFile as $file}
                                                            <div class="parking-image-item">
                                                                <img src="/Storage/ParkingInventoryFiles/{$allocationData->product->id}/{$file->parking_file}"
                                                                     alt="تصویر خودرو">
                                                            </div>
                                                        {/foreach}
                                                    {else}
                                                        <div class="parking-image-item">
                                                            <img src="/Storage/DefaultImages/truck-default.png" alt="تصویر خودرو">
                                                        </div>
                                                    {/if}
                                                </div>

                                                <button type="button" class="parking-slider-btn parking-next">
                                                    <i class="bx bx-chevron-right"></i>
                                                </button>
                                            </div>

                                            <h6 class="font-weight-bold">
                                                {$allocationData->product->brand_title}
                                                {$allocationData->product->model_title}
                                                {$allocationData->product->tip_title}
                                            </h6>

                                            <div class="parking-product-info">
                                                <p>گروه خودرو: {$allocationData->product->group_title}</p>
                                                <p>سال تولید: {$allocationData->product->production_year}</p>
                                                <p>کارکرد: {$allocationData->product->car_mileage}</p>
                                                <p>وضعیت: {$allocationData->product->condition_title}</p>
                                                <p>پارکینگ: {$allocationData->product->parking_title}</p>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mt-3">
                                                <strong class="text-primary">
                                                    {number_format($allocationData->product->price_amount)} ریال
                                                </strong>

                                                <button type="button" class="btn btn-danger btn-sm deleteOldAllocation">
                                                    <i class="bx bx-trash"></i>
                                                    حذف تخصیص
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            {/if}

                        </div>

                    {else}

                        <div class="allocation-empty text-center py-5">
                            <i class="bx bx-package"></i>
                            <h6 class="mt-2">هنوز محصولی انتخاب نشده است</h6>
                            <small class="text-muted">ابتدا نوع تخصیص را انتخاب کنید.</small>
                        </div>

                    {/if}

                </div>

            </div>


            <div class="d-flex justify-content-end mt-4">

                <button type="button"
                        class="btn btn-primary submitAllocation"
                        style="display:none">
                    <i class="bx bx-save"></i>
                    ثبت تخصیص‌ها
                </button>

            </div>

        </div>

    </div>

</div>


<!-- Parking Inventory Source -->

<div class="parkingInventorySource" style="display:none">

    <select class="parking-filter-select">

        <option value="" selected disabled>
            انتخاب پارکینگ
        </option>

        {foreach $parkingList as $parking}

            <option value="{$parking->parking_id}">
                {$parking->parking_title}
            </option>

        {/foreach}

    </select>


    <div class="parkingInventoryList">

        {foreach $parkingInventory as $parking}

            <div class="parking-product-item"
                 data-id="{$parking->id}"
                 data-parking-id="{$parking->parking_id}"
                 data-title="{$parking->brand_title} {$parking->model_title} {$parking->tip_title}"
                 data-group="{$parking->group_title}"
                 data-year="{$parking->production_year}"
                 data-mileage="{$parking->car_mileage}"
                 data-condition="{$parking->condition_title}"
                 data-location="{$parking->parking_title}"
                 data-price="{$parking->price_amount}">

                <div class="col-md-4 mb-3">

                    <div class="card parking-card h-100">

                        <div class="card-body">

                            <div class="parking-slider mb-3">

                                <button type="button" class="parking-slider-btn parking-prev">
                                    <i class="bx bx-chevron-left"></i>
                                </button>

                                <div class="parking-images">

                                    {if count($parking->parkingInventoryFile) > 0}

                                        {foreach $parking->parkingInventoryFile as $file}

                                            <div class="parking-image-item">
                                                <img src="/Storage/ParkingInventoryFiles/{$parking->id}/{$file->parking_file}"
                                                     alt="تصویر خودرو">
                                            </div>

                                        {/foreach}

                                    {else}

                                        <div class="parking-image-item">
                                            <img src="/Storage/DefaultImages/truck-default.png"
                                                 alt="تصویر خودرو">
                                        </div>

                                    {/if}

                                </div>

                                <button type="button" class="parking-slider-btn parking-next">
                                    <i class="bx bx-chevron-right"></i>
                                </button>

                            </div>


                            <h6 class="font-weight-bold">
                                {$parking->brand_title}
                                {$parking->model_title}
                                {$parking->tip_title}
                            </h6>


                            <div class="parking-product-info">
                                <p>گروه خودرو: {$parking->group_title}</p>
                                <p>سال تولید: {$parking->production_year}</p>
                                <p>کارکرد: {$parking->car_mileage}</p>
                                <p>وضعیت: {$parking->condition_title}</p>
                                <p>پارکینگ: {$parking->parking_title}</p>
                            </div>


                            <div class="d-flex justify-content-between align-items-center mt-3">

                                <strong class="text-primary">
                                    {number_format($parking->price_amount)} ریال
                                </strong>

                                <button type="button" class="btn btn-primary btn-sm selectParking">
                                    <i class="bx bx-plus"></i>
                                    انتخاب خودرو
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        {/foreach}

    </div>

</div>


<!-- Sales Plans Source -->

<div class="sales-plan-source" style="display:none">

    <select class="sales-plan-filter-select">

        <option value="" selected disabled>
            انتخاب مصوبه
        </option>

        {foreach $salesPlans as $salesPlan}

            <option value="{$salesPlan->id}">
                {$salesPlan->sales_plan_title}
                - {$salesPlan->sales_plan_serial_number}
            </option>

        {/foreach}

    </select>


    <div class="sales-plan-products-list">

        {foreach $salesPlanProducts as $product}

            <div class="sales-plan-product-item"
                 data-id="{$product->id}"
                 data-sales-plan-id="{$product->sales_plan_id}"
                 data-title="{$product->brand_title} {$product->model_title} {$product->tip_title}"
                 data-group="{$product->group_title}"
                 data-brand="{$product->brand_title}"
                 data-model="{$product->model_title}"
                 data-tip="{$product->tip_title}">

            </div>

        {/foreach}

    </div>

</div>