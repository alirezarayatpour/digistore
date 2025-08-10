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
                                                    <li class="active"><a href="{{ route('admin.settings.footer.social') }}">شبکه های اجتماعی</a></li>
                                                @endcan

                                                @can('settings-footer-logo')
                                                    <li><a href="{{ route('admin.settings.footer.logo') }}">لوگوهای فوتر</a></li>
                                                @endcan

                                                @can('settings-footer-menu')
                                                    <li><a href="{{ route('admin.settings.footer.menu') }}">منوهای فوتر</a></li>
                                                @endcan

                                                @can('settings-footer-namad')
                                                    <li><a href="{{ route('admin.settings.footer.namad') }}">نمادهای سایت</a></li>
                                                @endcan
                                            </ul>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                </div>

                                @can('settings-footer-social')
                                    <div class="mail-body--area">

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="upLabel" class="col-form-label">شماره تماس فروشگاه:</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="phone" class="form-control">
                                            </div>
                                        </div>

                                        <label style="font-weight:bold">شبکه های اجتماعی</label>
                                        <div class="form-group row">
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialIcon1" class="form-control" placeholder="آیکون">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialLink1" class="form-control" placeholder="لینک شبکه اجتماعی">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialIcon2" class="form-control" placeholder="آیکون">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialLink2" class="form-control" placeholder="لینک شبکه اجتماعی">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialIcon3" class="form-control" placeholder="آیکون">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialLink3" class="form-control" placeholder="لینک شبکه اجتماعی">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialIcon4" class="form-control" placeholder="آیکون">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialLink4" class="form-control" placeholder="لینک شبکه اجتماعی">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialIcon5" class="form-control" placeholder="آیکون">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialLink5" class="form-control" placeholder="لینک شبکه اجتماعی">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialIcon6" class="form-control" placeholder="آیکون">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" wire:model="socialLink6" class="form-control" placeholder="لینک شبکه اجتماعی">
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
