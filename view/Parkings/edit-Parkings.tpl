{include "sections/header.tpl"}
{include "sections/top-bar.tpl"}
{include "sections/side-menu.tpl"}
<div class="app-content content">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title" style="float: right">ویرایش {$singleName}</h4>
                        {$buttonHelper->refreshAndBackButton()}
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form action="edit/{$getData->id}" method="post" enctype="multipart/form-data">
                                {$csrf->csrfTokenInput()}
                                <div class="row mt-3">
                                    <div class="col-md-3">
                                        <label for="parking_title">عنوان پارکینگ</label>
                                        <input type="text" class="form-control" name="parking_title" id="parking_title" required value="{$getData->parking_title}">
                                    </div>
                                    <div class="col-md-12 mt-2">
                                        <label for="parking_address">آدرس پارکینگ</label>
                                        <textarea type="text" class="form-control" name="parking_address" id="parking_address" style="resize: none" rows="10">{$getData->parking_address}</textarea>
                                    </div>
                                </div>
                                <div class="col-12 d-flex flex-sm-row flex-column justify-content-end mt-1">
                                    <button type="submit"
                                            class="btn btn-success glow btn-sm">
                                        ویرایش {$singleName}</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{include "sections/footer.tpl"}