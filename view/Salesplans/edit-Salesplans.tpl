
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
                            <h4 class="card-title" style="float: right">
                                ویرایش {$singleName}
                            </h4>
                            {$buttonHelper->refreshAndBackButton()}
                        </div>

                        <div class="card-content">
                            <div class="card-body">
                                <form action="edit/{$getData->id}" method="post" enctype="multipart/form-data">
                                    {$csrf->csrfTokenInput()}

                                    <div class="row mt-3 MainDiv">

                                        <div class="col-md-12 mt-2">
                                            <div class="divider">
                                                <div class="divider-text">اطلاعات طرح</div>
                                            </div>
                                        </div>

                                        <div class="col-md-3 mt-2">
                                            <label for="sales_plan_title">عنوان طرح فروش</label>
                                            <input type="text"
                                                   class="form-control"
                                                   id="sales_plan_title"
                                                   name="sales_plan_title"
                                                   value="{$getData->sales_plan_title}"
                                                   required>
                                        </div>

                                        <div class="col-md-3 mt-2">
                                            <label for="supplier_company_id">شرکت ارائه کننده طرح</label>
                                            <select class="select2 form-control"
                                                    name="supplier_company_id"
                                                    id="supplier_company_id"
                                                    required>
                                                <option value="" disabled>لطفا یک مورد را انتخاب کنید</option>

                                                {foreach $supplierCompanies as $supplierCompany}
                                                    <option value="{$supplierCompany->id}"
                                                            {if $getData->supplier_company_id == $supplierCompany->id}selected{/if}>
                                                        {$supplierCompany->company_name}
                                                    </option>
                                                {/foreach}
                                            </select>
                                        </div>

                                        <div class="col-md-3 mt-2">
                                            <label for="sales_plan_file">فایل طرح</label>

                                            <div class="input-group">
                                                <input type="file"
                                                       class="form-control"
                                                       name="sales_plan_file"
                                                       id="sales_plan_file"
                                                       accept="image/*">

                                                <div class="input-group-append">
                                                    <button type="button"
                                                            class="btn btn-outline-primary showSalesPlanFile"
                                                            data-source="/Storage/Salesplans/{$getData->id}/{$getData->sales_plan_file}">
                                                        <i class="bx bx-show"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="salesPlanFileModal" tabindex="-1">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">تصویر طرح فروش</h5>

                                                        <button type="button"
                                                                class="close glow"
                                                                data-dismiss="modal">
                                                            <span>&times;</span>
                                                        </button>
                                                    </div>

                                                    <div class="modal-body text-center">
                                                        <img id="salesPlanFilePreview"
                                                             src=""
                                                             class="img-fluid"
                                                             alt="تصویر طرح فروش">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3 mt-2">
                                            <label for="payment_method">روش پرداخت</label>
                                            <select class="select2 form-control"
                                                    name="payment_method"
                                                    id="payment_method"
                                                    required>
                                                <option value="" disabled>لطفا یک مورد را انتخاب کنید</option>
                                                <option value="1" {if $getData->payment_method == 1}selected{/if}>نقد</option>
                                                <option value="2" {if $getData->payment_method == 2}selected{/if}>اقساط</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 mt-2">
                                            <label for="expire_type">انقضا بر اساس</label>
                                            <select class="select2" name="expire_type" id="expire_type">
                                                <option {(($getData->expire_type == 1)?'selected':'')} value="1">تاریخ و تعداد</option>
                                                <option {(($getData->expire_type == 2)?'selected':'')} value="2">تاریخ</option>
                                                <option {(($getData->expire_type == 3)?'selected':'')} value="3">تعداد</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 mt-2 date">
                                            <label for="expire_date">تاریخ انقضا</label>
                                            <input type="text" value="{jdate('Y/m/d',$getData->expire_date)}" class="form-control" id="expire_date" name="expire_date">
                                        </div>

                                        <div class="col-md-3 mt-2 quantity">
                                            <label for="available_quantity">تعداد موجود</label>
                                            <input type="text" value="{$getData->available_quantity}" class="form-control" id="available_quantity" name="available_quantity">
                                        </div>

                                        <div class="col-md-2 mt-4 statusDiv">
                                            <input type="hidden" id="status" name="status" value="0">
                                            <label for="sales_plan_file">وضعیت طرح</label>
                                            <span type="button"
                                                  class="btn btn-icon rounded-circle btn-light-success changeStatus">
                                                     <i class="bx bx-check"></i>
                                            </span>
                                        </div>

                                        <div class="col-md-2 mt-4 statusDiv">
                                            <input type="hidden"
                                                   id="status"
                                                   name="status"
                                                   value="{$getData->status}">

                                            <label>وضعیت طرح</label>

                                            <span type="button"
                                                  class="btn btn-icon rounded-circle changeStatus {if $getData->status == 0}btn-light-success{else}btn-light-danger{/if}">
                                                <i class="bx {if $getData->status == 0}bx-check{else}bx-x{/if}"></i>
                                            </span>
                                        </div>

                                        {assign var="counter" value=0}

                                        {foreach $getData->products as $product}
                                            {assign var="counter" value=$counter+1}

                                            <div class="col-md-12 productItem" data-counter="{$counter}">
                                                <input type="hidden"
                                                       name="products[{$counter}][id]"
                                                       value="{$product->id}">

                                                <div class="row">

                                                    <div class="col-md-12 mt-3">
                                                        <div class="divider">
                                                            <div class="divider-text">
                                                                اطلاعات محصول {$counter}
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 mt-2">
                                                        <label>گروه محصول</label>
                                                        <select class="form-control select2 car_group_id"
                                                                name="products[{$counter}][car_group_id]"
                                                                required>
                                                            <option value="" disabled>لطفا یک مورد را انتخاب کنید</option>

                                                            {foreach $carGroups as $carGroup}
                                                                <option value="{$carGroup->id}"
                                                                        {if $product->car_group_id == $carGroup->id}selected{/if}>
                                                                    {$carGroup->title}
                                                                </option>
                                                            {/foreach}
                                                        </select>
                                                    </div>

                                                    <div class="col-md-3 mt-2">
                                                        <label>برند محصول</label>
                                                        <select class="form-control select2 car_brand_id"
                                                                name="products[{$counter}][car_brand_id]"
                                                                required>
                                                            <option value="" disabled>انتخاب برند</option>

                                                            {foreach $carBrands as $carBrand}
                                                                <option value="{$carBrand->id}"
                                                                        {if $product->car_brand_id == $carBrand->id}selected{/if}>
                                                                    {$carBrand->title}
                                                                </option>
                                                            {/foreach}
                                                        </select>
                                                    </div>

                                                    <div class="col-md-3 mt-2">
                                                        <label>مدل محصول</label>
                                                        <select class="form-control select2 car_model_id"
                                                                name="products[{$counter}][car_model_id]"
                                                                required>
                                                            <option value="" disabled>انتخاب مدل</option>

                                                            {foreach $carModels as $carModel}
                                                                <option value="{$carModel->id}"
                                                                        {if $product->car_model_id == $carModel->id}selected{/if}>
                                                                    {$carModel->title}
                                                                </option>
                                                            {/foreach}
                                                        </select>
                                                    </div>

                                                    <div class="col-md-3 mt-2">
                                                        <label>تیپ محصول</label>
                                                        <select class="form-control select2 car_tip_id"
                                                                name="products[{$counter}][car_tip_id]"
                                                                required>
                                                            <option value="" disabled>انتخاب تیپ</option>

                                                            {foreach $carTips as $carTip}
                                                                <option value="{$carTip->id}"
                                                                        {if $product->car_tip_id == $carTip->id}selected{/if}>
                                                                    {$carTip->title}
                                                                </option>
                                                            {/foreach}
                                                        </select>
                                                    </div>

                                                    <div class="col-md-12 mt-2 d-flex justify-content-end">
                                                        <button type="button"
                                                                class="btn btn-sm btn-light-danger glow removeProduct">
                                                            حذف محصول
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>
                                        {/foreach}

                                        <script>
                                            window.productCounter = {$counter};
                                        </script>

                                    </div>

                                    <hr class="mt-5">

                                    <div class="row">
                                        <div class="col-6 d-flex justify-content-start">
                                            <button type="button"
                                                    class="btn btn-sm btn-light-success glow addProduct">
                                                افزودن محصول
                                            </button>
                                        </div>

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
    </div>
</div>

{include "sections/footer.tpl"}
