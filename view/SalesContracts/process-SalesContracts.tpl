{include 'sections/header.tpl'}
{include 'sections/top-bar.tpl'}
{include 'sections/side-menu.tpl'}

<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="content-wrapper">

        {$flashMessageHelper->formCallBack()}

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">فرایند {$singleName}</h4>
                        <div class="heading-elements">
                            {$buttonHelper->refreshAndBackButton()}
                        </div>
                    </div>
                </div>

                <div class="card mt-1 process-info-card">
                    <div class="card-body">
                        <div class="text-center">
                            <div>
                                <h5 class="mb-1">
                                    <i class="bx bx-info-circle text-primary"></i>
                                    اطلاعات اولیه فرایند
                                </h5>
                            </div>
                        </div>
                        <hr>
                        <div class="row">

                            <div class="col-md-2">
                                <small class="text-muted">کد پروژه</small>
                                <h6 class="mt-1">{$projectData->project_code}</h6>
                            </div>

                            <div class="col-md-2">
                                <small class="text-muted">نام مخاطب</small>
                                <h6 class="mt-1">{$contactData->first_name} {$contactData->last_name}</h6>
                            </div>

                            <div class="col-md-2">
                                <small class="text-muted">نام کارشناس</small>
                                <h6 class="mt-1">{$userHelper->getUserFullName($getData->user_id)}</h6>
                            </div>

                            <div class="col-md-2">
                                <small class="text-muted">مبلغ پرداخت شده</small>
                                <h6 class="mt-1">
                                {number_format($totalApprovedPayment)} ریال
                                </h6>
                            </div>

                            <div class="col-md-2">
                                <small class="text-muted">وضعیت فرایند</small>
                                {if $getData->contract_status == 0}
                                    <h6 class="mt-1 text-success">
                                        <i class="bx bxs-circle" style="font-size: 9px;"></i>
                                        در حال انجام
                                    </h6>
                                {else}
                                    <h6 class="mt-1 text-danger">
                                        <i class="bx bxs-circle" style="font-size: 9px;"></i>
                                        خاتمه‌یافته
                                    </h6>
                                {/if}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mt-1">
                    <div class="card-body">

                        <form id="mainFormData" class="wizard-vertical">
                            <input type="hidden" name="sale_contract_id" value="{$getData->id}">
                            <h3>
                                <i class="bx bx-package"></i>
                                تخصیص محصولات
                            </h3>
                            <fieldset>
                                {include 'SalesContracts/step-Allocation.tpl'}
                            </fieldset>

                            <h3>
                                <i class="bx bx-wallet"></i>
                                ثبت واریزی ها
                            </h3>
                            <fieldset>
                                {include 'SalesContracts/step-Payment.tpl'}
                            </fieldset>

                            <h3>
                                <i class="bx bx-export"></i>
                                فرم خروج
                            </h3>
                            <fieldset>
                                {include 'SalesContracts/step-Exit.tpl'}
                            </fieldset>

                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="{APP_URL}/public/vendors/js/extensions/jquery.steps.min.js"></script>
<script src="{APP_URL}/public/js/scripts/forms/wizard-steps.js"></script>

{include 'sections/footer.tpl'}

