@section('title', 'برچسب های فوتر')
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
                                                    <li class="active"><a href="{{ route('admin.settings.footer.label') }}">برچسب ها</a></li>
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
                                                    <li><a href="{{ route('admin.settings.footer.namad') }}">نمادهای سایت</a></li>
                                                @endcan
                                            </ul>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                </div>

                                @can('settings-footer-label')
                                    <div class="mail-body--area">

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="upLabel" class="col-form-label">متن برگشت به بالا</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="upLabel" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="phoneLabel" class="col-form-label">متن شماره تلفن</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="phoneLabel" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="supportLabel" class="col-form-label">متن پشتیبانی</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="supportLabel" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="widgetLabel1" class="col-form-label">تیتر فوتر اول</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="widgetLabel1" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="widgetLabel2" class="col-form-label">تیتر فوتر دوم</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="widgetLabel2" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="widgetLabel3" class="col-form-label">تیتر فوتر سوم</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="widgetLabel3" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="socialLabel" class="col-form-label">متن شبکه های اجتماعی</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="socialLabel" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="rssLabel" class="col-form-label">متن خبرنامه</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="rssLabel" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="aboutHeadLabel" class="col-form-label">تیتر درباره فروشگاه</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="aboutHeadLabel" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="aboutBodyLabel" class="col-form-label">متن درباره فروشگاه</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="aboutBodyLabel" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2">
                                                <label for="copyright" class="col-form-label">متن کپی رایت</label>
                                            </div>
                                            <div class="col-lg-10">
                                                <input type="text" wire:model="copyright" class="form-control">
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
