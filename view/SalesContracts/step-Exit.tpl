
<div class="col-md-12">

    <div class="card border-0 shadow-sm allocation-main-card">

        <div class="card-header bg-white allocation-header">
            <div class="d-flex align-items-center">
                <div class="allocation-header-icon">
                    <i class="bx bx-file-detail"></i>
                </div>
                <div>
                    <h5 class="mb-1">اطلاعات خریدار و محصول</h5>
                    <small class="text-muted">مشخصات قرارداد و محصول تخصیص‌یافته</small>
                </div>
            </div>
        </div>

        <div class="card-body allocation-body">

            {if $contactData}

                {assign var="mobile" value="-"}
                {assign var="landline" value="-"}
                {assign var="factoryPhone" value="-"}

                {foreach $contactData->ContactNumbers as $phone}
                    {if $phone->phoneLabelData}
                        {if $phone->phoneLabelData->type == 'موبایل'}
                            {assign var="mobile" value=$phone->phone_number}
                        {elseif $phone->phoneLabelData->type == 'تلفن ثابت'}
                            {assign var="landline" value=$phone->phone_number}
                        {elseif $phone->phoneLabelData->type == 'کارخانه'}
                            {assign var="factoryPhone" value=$phone->phone_number}
                        {/if}
                    {/if}
                {/foreach}

                <div class="allocation-section">

                    <div class="allocation-section-title">
                        <div class="allocation-section-icon">
                            <i class="bx bx-user"></i>
                        </div>
                        <div>
                            <h6>اطلاعات خریدار</h6>
                            <small>مشخصات هویتی و راه‌های ارتباطی</small>
                        </div>
                    </div>

                    <div class="row allocation-info-grid">

                        <div class="col-md-4 mb-3">
                            <div class="allocation-info-item">
                                <small>نوع مشتری</small>
                                <strong>
                                    {if $contactData->contact_type == 1}
                                        <span class="allocation-type-badge individual">
                                            <i class="bx bx-user"></i>
                                            حقیقی
                                        </span>
                                    {elseif $contactData->contact_type == 2}
                                        <span class="allocation-type-badge legal">
                                            <i class="bx bx-buildings"></i>
                                            حقوقی
                                        </span>
                                    {else}
                                        نامشخص
                                    {/if}
                                </strong>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="allocation-info-item">
                                <small>نام و نام خانوادگی</small>
                                <strong>
                                    {$contactData->first_name|default:'-'}
                                    {$contactData->last_name|default:''}
                                </strong>
                            </div>
                        </div>

                        {if $contactData->contact_type == 2}
                            <div class="col-md-4 mb-3">
                                <div class="allocation-info-item">
                                    <small>نام شرکت</small>
                                    <strong>
                                        {$contactData->companies->first()->company_name|default:'-'}
                                    </strong>
                                </div>
                            </div>
                        {/if}

                        <div class="col-md-4 mb-3">
                            <div class="allocation-info-item">
                                <small>
                                    <i class="bx bx-mobile-alt"></i>
                                    شماره موبایل
                                </small>
                                <strong dir="ltr" class="allocation-phone">
                                    {$mobile}
                                </strong>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="allocation-info-item">
                                <small>
                                    <i class="bx bx-phone"></i>
                                    تلفن ثابت
                                </small>
                                <strong dir="ltr" class="allocation-phone">
                                    {$landline}
                                </strong>
                            </div>
                        </div>

                        {if $factoryPhone != "-"}
                            <div class="col-md-4 mb-3">
                                <div class="allocation-info-item">
                                    <small>
                                        <i class="bx bx-buildings"></i>
                                        تلفن کارخانه
                                    </small>
                                    <strong dir="ltr" class="allocation-phone">
                                        {$factoryPhone}
                                    </strong>
                                </div>
                            </div>
                        {/if}

                    </div>

                </div>

            {else}

                <div class="allocation-empty">
                    <i class="bx bx-user-x"></i>
                    <strong>اطلاعات خریدار ثبت نشده است.</strong>
                </div>

            {/if}

            <div class="allocation-divider"></div>

            <div class="allocation-section">

                <div class="allocation-section-title">
                    <div class="allocation-section-icon product-icon">
                        <i class="bx bx-car"></i>
                    </div>
                    <div>
                        <h6>محصول خریداری‌شده</h6>
                        <small>مشخصات محصول تخصیص‌یافته به قرارداد</small>
                    </div>
                </div>

                {if $allocationData && $allocationData->product}
                    <div class="allocation-source">
                        {if $allocationData->allocation_type == 1}
                            <span class="allocation-source-badge approved">
            <i class="bx bx-check-circle"></i>
            تخصیص از مصوب
        </span>
                        {elseif $allocationData->allocation_type == 2}
                            <span class="allocation-source-badge parking">
            <i class="bx bx-car"></i>
            تخصیص از پارکینگ
        </span>
                        {/if}
                    </div>
                    <div class="row allocation-info-grid">

                        <div class="col-md-3 mb-3">
                            <div class="allocation-info-item">
                                <small>گروه محصول</small>
                                <strong>
                                    {$allocationData->product->group_title|default:'-'}
                                </strong>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="allocation-info-item">
                                <small>برند</small>
                                <strong>
                                    {$allocationData->product->brand_title|default:'-'}
                                </strong>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="allocation-info-item">
                                <small>مدل</small>
                                <strong>
                                    {$allocationData->product->model_title|default:'-'}
                                </strong>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="allocation-info-item">
                                <small>تیپ</small>
                                <strong>
                                    {$allocationData->product->tip_title|default:'-'}
                                </strong>
                            </div>
                        </div>

                    </div>

                    {if $allocationData->allocation_type == 2}

                        <div class="allocation-vehicle-details">

                            <div class="allocation-section-title">
                                <div class="allocation-section-icon vehicle-icon">
                                    <i class="bx bx-id-card"></i>
                                </div>
                                <div>
                                    <h6>مشخصات خودروی پارکینگ</h6>
                                    <small>اطلاعات شناسایی خودروی تخصیص‌یافته</small>
                                </div>
                            </div>

                            <div class="row align-items-center">

                                <div class="col-md-4 mb-3">
                                    <div class="allocation-info-item">
                                        <small>
                                            <i class="bx bx-barcode"></i>
                                            شماره شاسی
                                        </small>
                                        <strong dir="ltr">
                                            {$allocationData->product->chassis_number|default:'-'}
                                        </strong>
                                    </div>
                                </div>

                                <div class="col-md-8 mb-3">

                                    <small class="allocation-plate-label">
                                        <i class="bx bx-car"></i>
                                        شماره پلاک خودرو
                                    </small>

                                    {if $allocationData->product->plateInfo}

                                        <div class="iran-plate">

                                            <div class="plate-country">
                                                <div class="plate-flag">
                                                    <span></span>
                                                    <span></span>
                                                    <span></span>
                                                </div>
                                                <strong>IR</strong>
                                                <small>IRAN</small>
                                            </div>

                                            <div class="plate-number">

                                                <span>
                                                    {$allocationData->product->plateInfo->plate_first_number|default:''}
                                                </span>

                                                <span class="plate-letter">
                                                    {$allocationData->product->plateInfo->plate_letter|default:''}
                                                </span>

                                                <span>
                                                    {$allocationData->product->plateInfo->plate_second_number|default:''}
                                                </span>

                                            </div>

                                            <div class="plate-city">
                                                <small>ایران</small>
                                                <strong>
                                                    {$allocationData->product->plateInfo->plate_city|default:''}
                                                </strong>
                                            </div>

                                        </div>

                                    {else}

                                        <div class="allocation-no-plate">
                                            <i class="bx bx-info-circle"></i>
                                            پلاک برای این خودرو ثبت نشده است.
                                        </div>

                                    {/if}

                                </div>

                            </div>

                        </div>

                    {/if}

                {else}

                    <div class="allocation-empty">
                        <i class="bx bx-car"></i>
                        <strong>هنوز محصولی برای این قرارداد تخصیص داده نشده است.</strong>
                    </div>

                {/if}

            </div>

        </div>
    </div>

</div>
