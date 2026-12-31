<div class="col-md-12">

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5>پرداختی‌ها</h5>

        <button type="button" class="btn btn-success btn-sm addPayment">
            <i class="bx bx-plus"></i>
            افزودن پرداخت
        </button>
    </div>

    <div class="paymentList" data-payment-methods='{$paymentMethods|json_encode nofilter}'>
        {foreach $payments as $paymentIndex=>$payment}
            <div class="card payment-item border mb-2">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="payment-title">اطلاعات پرداخت</h6>

                        <button type="button" class="btn btn-danger btn-sm deleteOldPayments" data-id="{$payment.id}">
                            <i class="bx bx-trash"></i>
                            حذف
                        </button>
                    </div>

                    <div class="row">

                        <div class="col-md-4">
                            <label>مبلغ پرداختی</label>
                            <input type="text"
                                   class="form-control amount"
                                   value="{number_format($payment->payment_amount)}"
                                   readonly="readonly"
                                   placeholder="مبلغ پرداختی">
                        </div>

                        <div class="col-md-4">
                            <label>تاریخ پرداخت</label>
                            <input type="text"
                                   class="form-control date"
                                   value="{jdate('Y/m/d',$payment->payment_date)}"
                                   readonly="readonly"
                                   placeholder="تاریخ پرداخت">
                        </div>

                        <div class="col-md-4">
                            <label>روش پرداخت</label>
                            <input class="form-control" readonly="readonly" value="{$payment->paymentMethod->method_title}">

                        </div>


                        <div class="col-md-4 mt-1">
                            <label>شماره پیگیری</label>
                            <input type="text"
                                   class="form-control"
                                   readonly="readonly"
                                   value="{$payment->payment_tracking_code}"
                                   placeholder="شماره پیگیری">
                        </div>

                        <div class="col-md-4 mt-1">
                            <label>مستندات</label>
                            <div>
                                {if $payment->payment_document}
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm showDocument"
                                            data-file="/Storage/Payments/{$payment->id}/{$payment->payment_document}">
                                        <i class="bx bx-show"></i>
                                        مشاهده مستندات
                                    </button>
                                {else}
                                    <span class="text-muted">بدون مستندات</span>
                                {/if}
                            </div>
                        </div>

                        <div class="col-md-12 mt-1">
                            <label>توضیحات</label>
                            <textarea class="form-control" readonly="readonly"
                                      placeholder="توضیحات پرداخت" style="resize: none">{$payment->payment_description}</textarea>
                        </div>


                    </div>
                </div>
            </div>
        {/foreach}
    </div>

    <div class="d-flex justify-content-end mt-2">
        <button type="button" class="btn btn-primary btn-sm submitPayment" style="display:none">
            ثبت پرداختی‌ها
        </button>
    </div>

</div>