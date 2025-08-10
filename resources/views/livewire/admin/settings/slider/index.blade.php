@section('title', 'اسلایدرهای صفحه اصلی')
<div>
    <div class="container-fluid" wire:init="loadSlider">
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
                                                @can('settings-slider')
                                                    <li class="active"><a href="{{ route('admin.settings.slider') }}">اسلایدرها</a></li>
                                                @endcan

                                                {{-- @can('settings-footer-social')
                                                    <li><a href="{{ route('admin.settings.footer.social') }}">شبکه های اجتماعی</a></li>
                                                @endcan

                                                @can('settings-footer-slider')
                                                    <li class="active"><a href="{{ route('admin.settings.footer.slider') }}">لوگوهای فوتر</a></li>
                                                @endcan

                                                @can('settings-footer-menu')
                                                    <li><a href="{{ route('admin.settings.footer.menu') }}">منوهای فوتر</a></li>
                                                @endcan

                                                @can('settings-footer-namad')
                                                    <li><a href="{{ route('admin.settings.footer.namad') }}">نمادهای سایت</a></li>
                                                @endcan --}}
                                            </ul>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mail-body--area">

                                    <div class="data-table-area">
                                        <div class="container-fluid">
                                            <div class="row">
                                                @can('settings-slider')
                                                    <div class="col-xl-4 box-margin height-card">
                                                        <div class="card card-body">
                                                            <h4 class="card-title mb-1">افزودن اسلایدر </h4>
                                                            <hr>
                                                            <div class="row">
                                                                <div class="col-sm-12 col-xs-12">

                                                                    <form role="form" wire:submit.prevent="sliderForm">
                                                                        @include("errors.error")
                                                                        <div class="form-group">
                                                                            <label for="exampleInputEmail111">عنوان اسلایدر:</label>
                                                                            <input type="text" wire:model="alt" class="form-control" id="exampleInputEmail111">
                                                                        </div>

                                                                        <div class="form-group">
                                                                            <label for="exampleInputEmail111">لینک اسلایدر:</label>
                                                                            <input type="text" wire:model="link" class="form-control" id="exampleInputEmail111">
                                                                        </div>

                                                                        <div class="form-group">
                                                                            <label for="exampleInputEmail12">جایگاه اسلایدر:</label>
                                                                            <select class="form-control" wire:model="position" style="width: 100%;">
                                                                                <option value="">-- هیچکدام --</option>
                                                                                <option value="bannerTop">بنر بالای صفحه</option>
                                                                                <option value="slider">اسلایدر</option>
                                                                                <option value="banner4">بنر 4 تایی</option>
                                                                                <option value="banner2Top">بنر 2 تایی بالا</option>
                                                                                <option value="banner2Bottom">بنر 2 تایی پایین</option>
                                                                                <option value="bannerBottom">بنر پایین صفحه</option>
                                                                            </select>
                                                                        </div>

                                                                        <div class="input-group cust-file-button mb-3">
                                                                            <div class="custom-file">
                                                                                <input type="file" wire:model="image" class="custom-file-input" id="inputGroupFile03">
                                                                                <label class="custom-file-label" for="inputGroupFile03">انتخاب فایل</label>
                                                                                <span class="text-info" wire:init="image" wire:loading>در حال بارگذاری ...</span>
                                                                            </div>
                                                                        </div>

                                                                        <div class="progress mt-2 mb-2" id="progress-section" style="display: none;">
                                                                            <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0٪</div>
                                                                        </div>

                                                                        @if ($image)
                                                                            <img src="{{ $image->temporaryUrl() }}" alt="" class="form-control">
                                                                        @endif

                                                                        <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ذخیره</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endcan
                                                @cannot('settings-slider')
                                                    <div class="col-lg-12 box-margin">
                                                @endcannot
                                                @can('settings-slider')
                                                    <div class="col-12 col-lg-8 box-margin">
                                                @endcan
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <h4 class="card-title mb-2">لیست اسلایدرها</h4>
                                                            <hr>

                                                            <input type="search" wire:model.live="search" class="form-control mb-3 w-25 float-right" placeholder="جستجو ..." />

                                                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                                                <thead>
                                                                    <tr>
                                                                        <th>تصویر</th>
                                                                        <th>عنوان اسلایدر</th>
                                                                        <th>جایگاه</th>
                                                                        <th>عملیات</th>
                                                                    </tr>
                                                                </thead>

                                                                @if($readyToload)
                                                                    <tbody>
                                                                        @foreach($sliders as $slider)
                                                                        <tr>
                                                                            <td>
                                                                                <img src="/{{ $slider->image }}" alt="" width="50px">
                                                                            </td>
                                                                            <td>{{ $slider->alt }}</td>
                                                                            <td>
                                                                                {{ $slider->position == "bannerTop" ? "بنر بالای صفحه" : "" }}
                                                                                {{ $slider->position == "slider" ? "اسلایدر" : "" }}
                                                                                {{ $slider->position == "banner4" ? "بنر 4 تایی" : "" }}
                                                                                {{ $slider->position == "banner2Top" ? "بنر 2 تایی بالا" : "" }}
                                                                                {{ $slider->position == "banner2Bottom" ? "بنر 2 تایی پایین" : "" }}
                                                                                {{ $slider->position == "bannerBottom" ? "بنر پایین صفحه" : "" }}
                                                                            </td>
                                                                            <td>
                                                                                @can('settings-slider')
                                                                                    <button wire:click.prevent="deleteConfirmation({{ $slider->id }})" class="action-icon">
                                                                                        <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                                                    </button>
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                        @endforeach
                                                                        <div style="position: absolute; bottom:-15px;">
                                                                            {{ $sliders->links() }}
                                                                        </div>
                                                                    </tbody>
                                                                @else
                                                                    <div class="alert alert-danger">
                                                                        در حال خواندن اطلاعات از پایگاه داده ...
                                                                    </div>
                                                                 @endif
                                                            </table>

                                                        </div> <!-- end card body-->
                                                    </div> <!-- end card -->
                                                </div><!-- end col-->
                                            </div>
                                            <!-- end row-->

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
