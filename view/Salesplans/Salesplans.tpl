{include "sections/header.tpl"}
{include "sections/top-bar.tpl"}
{include "sections/side-menu.tpl"}
<div class="app-content content">
    <div class="content-wrapper">
        {$flashMessageHelper->formCallBack()}
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header">
                        <h4 class="card-title">لیست {$pluralName}</h4>
                        <div class="heading-elements">
                            {$buttonHelper->refreshAndAddButton({$singleName})}
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <table class="table tableDataShow text-center shadow"
                                   style="background-color: #fff;border-radius: 5px;">
                                <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>شماره طرح</th>
                                    <th>تاریخ ثبت طرح فروش</th>
                                    <th>وضعیت طرح</th>
{*                                    <th>عملیات</th>*}
                                </tr>
                                </thead>
                                <tbody>
                                {foreach $salesPlans as $key => $salesPlan}
                                    <tr>
                                        <td class="border">{$key+1}</td>
                                        <td class="border">{$salesPlan->sales_plan_serial_number}</td>
                                        <td class="border">{jdate('Y/m/d',strtotime($salesPlan->created_at))}</td>
                                        <td class="border statusDiv">
                                            {if $salesPlan->status == 0}
                                                <span type="button"
                                                      class="btn btn-icon rounded-circle btn-light-success changeStatus" data-id="{$salesPlan->id}">
                                                         <i class="bx bx-check"></i>
                                                </span>
                                            {else}
                                                <span type="button"
                                                      class="btn btn-icon rounded-circle btn-light-danger changeStatus"  data-id="{$salesPlan->id}">
                                                          <i class="bx bx-x"></i>
                                                </span>
                                            {/if}
                                        </td>
{*                                        <td class="border">*}
{*                                            <div class="dropup">*}
{*                                                <span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer"*}
{*                                                      data-toggle="dropdown" aria-haspopup="true"*}
{*                                                      aria-expanded="false" role="menu">*}
{*                                                </span>*}
{*                                                <div class="dropdown-menu" x-placement="bottom-start">*}
{*                                                    <a class="dropdown-item text-warning"*}
{*                                                       href="editIndex/{$salesPlan->id}">*}
{*                                                        <i class="bx bx-wrench mr-1 text-warning"></i>*}
{*                                                        ویرایش*}
{*                                                    </a>*}
{*                                                </div>*}
{*                                            </div>*}
{*                                        </td>*}
                                    </tr>
                                {/foreach}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{include "sections/footer.tpl"}
