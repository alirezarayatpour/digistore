@section('title', 'ویرایش لوگو فوتر')
<div>
    <div class="container-fluid" wire:init="loadLogo">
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
                                                    <li class="active"><a href="{{ route('admin.settings.footer.logo') }}">لوگوهای فوتر</a></li>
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

                                <div class="mail-body--area">

                                    <div class="data-table-area">
                                        <div class="container-fluid">
                                            <div class="row">
                                                @can('settings-footer-logo-edit')
                                                    <div class="col-xl-4 box-margin height-card">
                                                        <div class="card card-body">
                                                            <h4 class="card-title mb-1">ویرایش لوگوی فوتر</h4>
                                                            <hr>
                                                            <div class="row">
                                                                <div class="col-sm-12 col-xs-12">
                                                                    <form role="form" wire:submit.prevent="updateLogo">
                                                                        @include("errors.error")
                                                                        <div class="form-group">
                                                                            <label for="exampleInputEmail111">عنوان لوگو:</label>
                                                                            <input type="text" wire:model="title" class="form-control" id="exampleInputEmail111">
                                                                        </div>

                                                                        <div class="form-group">
                                                                            <label for="exampleInputEmail12">جایگاه لوگو:</label>
                                                                            <select class="form-control" wire:model="type" style="width: 100%;">
                                                                                <option value="">-- هیچکدام --</option>
                                                                                <option value="top">لوگوی بالای فوتر</option>
                                                                                <option value="bottom">لوگوی پایین فوتر</option>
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

                                                                        <div class="checkbox checkbox-primary d-inline">
                                                                            <input type="checkbox" wire:model="isActive" id="checkbox-p-1" checked="">
                                                                            <label for="checkbox-p-1" class="cr">فعال</label>
                                                                        </div>

                                                                        <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ویرایش</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endcan

                                                @cannot('settings-footer-logo-edit')
                                                    <div class="col-lg-12 box-margin">
                                                @endcannot
                                                @can('settings-footer-logo-edit')
                                                    <div class="col-12 col-lg-8 box-margin">
                                                @endcan
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <h4 class="card-title mb-2">لیست لوگوهای فوتر</h4>
                                                            @can('settings-footer-logo-trash')
                                                                <a href="{{ route('admin.settings.footer.logo.trash') }}" type="button" class="btn btn-danger mb-2 mr-2" style="float:left;margin-top:-37px;">
                                                                    <i class="fa fa-trash"></i> سطل زباله
                                                                    <span class="badge badge-danger">
                                                                        {{ App\Models\Admin\Settings\FooterLogo::onlyTrashed()->count() }}
                                                                    </span>
                                                                </a>
                                                            @endcan
                                                            {{-- <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button> --}}
                                                            <hr>

                                                            <input type="search" wire:model.live="search" class="form-control mb-3 w-25 float-right" placeholder="جستجو ..." />

                                                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                                                <thead>
                                                                    <tr>
                                                                        <th>تصویر</th>
                                                                        <th>عنوان لوگو</th>
                                                                        <th>جایگاه</th>
                                                                        <th>وضعیت</th>
                                                                        <th>عملیات</th>
                                                                    </tr>
                                                                </thead>

                                                                @if($readyToload)
                                                                    <tbody>
                                                                        @foreach($logos as $logo)
                                                                        <tr>
                                                                            <td>
                                                                                <img src="/{{ $logo->image }}" alt="" width="50px">
                                                                            </td>
                                                                            <td>{{ $logo->title }}</td>
                                                                            <td>
                                                                                {{ $logo->type == "top" ? "لوگوی بالای فوتر" : "لوگوی پایین فوتر" }}
                                                                            </td>
                                                                            <td>
                                                                                @can('settings-footer-logo-edit')
                                                                                    @if ($logo->isActive == 1)
                                                                                        <a wire:click="status({{ $logo->id }})" style="cursor:pointer;"><span class="badge badge-success">فعال</span></a>
                                                                                    @else
                                                                                        <a wire:click="status({{ $logo->id }})" style="cursor:pointer;"><span class="badge badge-danger">غیر فعال</span></a>
                                                                                    @endif
                                                                                @endcan

                                                                                @cannot('settings-footer-logo-edit')
                                                                                    @if ($logo->isActive == 1)
                                                                                        <span class="badge badge-success">فعال</span>
                                                                                    @else
                                                                                        <span class="badge badge-danger">غیر فعال</span>
                                                                                    @endif
                                                                                @endcannot
                                                                            </td>
                                                                            <td>
                                                                                @can('settings-footer-logo-edit')
                                                                                    <a href="{{ route('admin.settings.footer.logo.update', $logo->id) }}" class="action-icon"><i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                                                @endcan

                                                                                @can('settings-footer-logo-delete')
                                                                                    <button wire:click.prevent="deleteConfirmation({{ $logo->id }})" class="action-icon">
                                                                                        <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                                                    </button>
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                        @endforeach
                                                                        <div style="position: absolute; bottom:-15px;">
                                                                            {{ $logos->links() }}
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
