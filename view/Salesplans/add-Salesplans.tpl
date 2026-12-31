{include "sections/header.tpl"}
{include "sections/top-bar.tpl"}
{include "sections/side-menu.tpl"}
<script>
    window.carGroupsOptions = `
        <option value="" selected disabled>لطفا یک مورد را انتخاب کنید</option>
        {foreach $carGroups as $carGroup}
            <option value="{$carGroup->id}">{$carGroup->title}</option>
        {/foreach}
    `;
</script>
<div class="app-content content">
    <div class="content-wrapper">
        {$flashMessageHelper->formCallBack()}
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow">
                        <div class="card-header">
                            <h4 class="card-title" style="float: right">افزودن {$singleName} جدید</h4>
                            {$buttonHelper->refreshAndBackButton()}
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <form action="/Salesplans/add" method="post" enctype="multipart/form-data">
                                    {$csrf->csrfTokenInput()}
                                    <div class="row mt-3 MainDiv">
                                        <div class="col-md-12 mt-2">
                                            <div class="divider">
                                                <div class="divider-text">اطلاعات طرح</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mt-2">
                                            <label for="sales_plan_title">عنوان طرح فروش</label>
                                            <input type="text" class="form-control" id="sales_plan_title"
                                                   name="sales_plan_title">
                                        </div>
                                        <div class="col-md-3 mt-2">
                                            <label for="supplier_company_id">شرکت
                                                ارایه کننده
                                                طرحت</label>
                                            <select type="text" class="select2" name="supplier_company_id"
                                                    required
                                                    id="supplier_company_id">
                                                <option value="" disabled selected>لطفا یک مورد را انتخاب کنید</option>
                                                {foreach $supplierCompanies as $supplierCompany}
                                                    <option value="{$supplierCompany->id}">{$supplierCompany->company_name}</option>
                                                {/foreach}
                                            </select>
                                        </div>
                                        <div class="col-md-3 mt-2">
                                            <label for="sales_plan_file">فایل طرح</label>
                                            <input type="file" class="form-control" name="sales_plan_file"
                                                   id="sales_plan_file">
                                        </div>
                                        <div class="col-md-3 mt-2">
                                            <label for="payment_method">روش پرداخت</label>
                                            <select type="text" class="select2" name="payment_method"
                                                    required
                                                    id="payment_method">
                                                <option value="" disabled selected>لطفا یک مورد را انتخاب کنید</option>
                                                <option value="1">نقد</option>
                                                <option value="2">اقساط</option>

                                            </select>
                                        </div>

                                        <div class="col-md-3 mt-2">
                                            <label for="expire_type">انقضا بر اساس</label>
                                            <select class="select2" name="expire_type" id="expire_type">
                                                <option value="1">تاریخ و تعداد</option>
                                                <option value="2">تاریخ</option>
                                                <option value="3">تعداد</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 mt-2 date">
                                            <label for="expire_date">تاریخ انقضا</label>
                                            <input type="text" class="form-control" id="expire_date" name="expire_date">
                                        </div>

                                        <div class="col-md-3 mt-2 quantity">
                                            <label for="available_quantity">تعداد موجود</label>
                                            <input type="text" class="form-control" id="available_quantity" name="available_quantity">
                                        </div>

                                        <div class="col-md-2 mt-4 statusDiv">
                                            <input type="hidden" id="status" name="status" value="0">
                                            <label for="sales_plan_file">وضعیت طرح</label>
                                            <span type="button"
                                                  class="btn btn-icon rounded-circle btn-light-success changeStatus">
                                                     <i class="bx bx-check"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <hr class="mt-5">
                                    <div class="row">
                                        <div class="col-6 d-flex justify-content-start">
                                            <button type="button" class="btn btn-sm btn-light-success glow addProduct">
                                                افزودن محصول
                                            </button>
                                        </div>
                                        <div class="col-6 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-sm btn-primary glow">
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
    </div>
</div>
{include "sections/footer.tpl"}
