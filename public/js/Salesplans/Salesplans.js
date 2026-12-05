$(function() {
    $('.statusDiv').on('click','.changeStatus',function () {
        let id = $(this).data('id');
        $.ajax({
            url: 'changeStatus',
            type: 'POST',
            dataType: 'json',
            data: {
                id
            },
            success: res => {
                if (res.massage == 'success') {
                    customAlert('success','تغییر وضعیت با موفقیت انجام شد')
                    if (res.status === 0) {
                        $(this).replaceWith(`
                        <span type="button" class="btn btn-icon rounded-circle btn-light-success changeStatus" data-id="${id}">
                            <i class="bx bx-check"></i>
                        </span>
                    `)
                    } else {
                        $(this).replaceWith(`
                         <span type="button" class="btn btn-icon rounded-circle btn-light-danger changeStatus" data-id="${id}">
                             <i class="bx bx-x"></i>
                         </span>
                    `)
                    }
                }else if(res.massage == 'failed'){
                    customAlert('warning','تغیر وضعیت با شکست مواجه شد')
                }else if(res.massage == 'notFound'){
                    customAlert('danger','طرح مورد نظر یافت نشد')
                }
            }
        })

    })

























})