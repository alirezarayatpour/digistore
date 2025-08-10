@section('title', 'سطل زباله لوگوهای فوتر')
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

                                                <div class="col-12 box-margin">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <h4 class="card-title mb-2">لیست لوگوهای حذف شده فوتر</h4>
                                                            <a href="{{ route('admin.settings.footer.logo') }}" type="button" class="btn btn-success mb-2 mr-2" style="float:left;margin-top:-37px;">
                                                                <i class="fa fa-list-alt"></i> لیست لوگوهای فوتر
                                                            </a>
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
                                                                                @if ($logo->isActive == 1)
                                                                                    <span class="badge badge-success">فعال</span>
                                                                                @else
                                                                                    <span class="badge badge-danger">غیر فعال</span>
                                                                                @endif
                                                                            </td>
                                                                            <td>
                                                                                @can('settings-footer-logo-restore')
                                                                                    <button wire:click="restore({{ $logo->id }})" class="action-icon">
                                                                                        <i class="zmdi zmdi-replay zmdi-custom"></i>
                                                                                    </button>
                                                                                @endcan

                                                                                @can('settings-footer-logo-forceDelete')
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
