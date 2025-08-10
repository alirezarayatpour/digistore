@section('title', 'شبکه های اجتماعی')
<div>

    <div class="container-fluid">
        <div class="inbox-area">
            <div class="row">
                <div class="col-12 box-margin">
                    <div class="card">
                        <div class="card-body pb-0">
                            <div class="d-sm-flex">
                                <div class="mail-side-menu mb-30">
                                    <div class="ibox-content mailbox-content">
                                        <div class="file-manager clearfix">
                                            <ul class="folder-list">
                                                @can('settings-footer-label')
                                                    <li><a href="{{ route('admin.settings.footer.label') }}">برچسب ها</a></li>
                                                @endcan

                                                @can('settings-footer-social')
                                                    <li><a href="{{ route('admin.settings.footer.social') }}">شبکه های اجتماعی</a></li>
                                                @endcan

                                                @can('settings-footer-logo')
                                                    <li><a href="{{ route('admin.settings.footer.logo') }}">لوگوهای فوتر</a></li>
                                                @endcan

                                                @can('settings-footer-menu')
                                                    <li><a href="{{ route('admin.settings.footer.menu') }}">منوهای فوتر</a></li>
                                                @endcan

                                                @can('settings-footer-namad')
                                                    <li class="active"><a href="{{ route('admin.settings.footer.namad') }}">نمادهای سایت</a></li>
                                                @endcan
                                            </ul>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                </div>

                                @can('settings-footer-namad')
                                    <div class="mail-body--area">

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="enamad" class="col-form-label">نمادهای سایت:</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <textarea type="text" wire:model="enamad" class="form-control text-right"></textarea>
                                            </div>
                                        </div>

                                        <label style="font-weight:bold">اپلیکیشن ها</label>
                                        <div class="form-group row">
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="linkApp1" class="form-control text-right" placeholder="لینک">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="imageApp1" class="form-control text-right" placeholder="تصویر">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="linkApp2" class="form-control text-right" placeholder="لینک">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="imageApp2" class="form-control text-right" placeholder="تصویر">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="linkApp3" class="form-control text-right" placeholder="لینک">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="imageApp3" class="form-control text-right" placeholder="تصویر">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="linkApp4" class="form-control text-right" placeholder="لینک">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="imageApp4" class="form-control text-right" placeholder="تصویر">
                                            </div>
                                        </div>

                                        <button type="submit" wire:click="update()" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i>ذخیره</button>

                                    </div>
                                @endcan

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
