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
                            <table class="table tableDataShow text-center"
                                   style="background-color: #fff;border-radius: 5px;">
                                <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>نام مشتری</th>
                                    <th>شماره تماس مشتری</th>
                                    <th>محصول مشتری</th>
                                    <th>کاربر ثبت کننده</th>
                                    <th>تاریخ ثبت شکایت</th>
                                    <th>عملیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                {foreach $customersRequestsData as $key => $customerRequestData}
                                    <tr>
                                        <td class="border shadow">{$key+1}</td>
                                        <td class="border shadow">{$customerRequestData->customer_fullname}</td>
                                        <td class="border shadow">{$customerRequestData->customer_number}</td>
                                        <td class="border shadow">{$customerRequestData->customer_product}</td>
                                        <td class="border shadow">{$userHelper->getUserFullName($customerRequestData->user_id)}</td>
                                        <td class="border shadow">{jdate('Y/m/d',strtotime($customerRequestData->created_at))}</td>
                                        <td class="border shadow">
                                            <div class="dropup">
                                                <span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer"
                                                      data-toggle="dropdown" aria-haspopup="true"
                                                      aria-expanded="false" role="menu">
                                                </span>

                                                <div class="dropdown-menu" x-placement="bottom-start">
                                                    <a class="dropdown-item text-primary"
                                                       href="editIndex/{$customerRequestData->id}">
                                                        <i class="bx bx-show mr-1 text-primary"></i>
                                                        مشاهده
                                                    </a>

                                                    <form action="/HandlingComplaint/addIndexWithId" method="POST">
                                                        <input type="hidden" name="id"
                                                               value="{$customerRequestData->id}">

                                                        <button type="submit"
                                                                class="dropdown-item text-success Handling"
                                                                {(($customerRequestData->status == 1)?'':'disabled')}>
                                                            <i class="bx bx-wrench mr-1 text-success"></i>
                                                            رسیدگی
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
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
