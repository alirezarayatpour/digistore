@section('title', 'ویرایش منوهای فوتر')
<div>
    <div class="container-fluid" wire:init="loadMenu">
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
                                                @can('settings-footer-menu-edit')
                                                    <div class="col-xl-4 box-margin height-card">
                                                        <div class="card card-body">
                                                            <h4 class="card-title mb-1">ویرایش منوی فوتر</h4>
                                                            <hr>
                                                            <div class="row">
                                                                <div class="col-sm-12 col-xs-12">

                                                                    <form role="form" wire:submit.prevent="updateMenu">
                                                                        @include("errors.error")
                                                                        <div class="form-group">
                                                                            <label for="exampleInputEmail111">عنوان منو:</label>
                                                                            <input type="text" wire:model="title" class="form-control" id="exampleInputEmail111">
                                                                        </div>

                                                                        <div class="form-group">
                                                                            <labe>لینک:</labe>
                                                                            <input type="text" wire:model="url" class="form-control" style="text-align: left">
                                                                        </div>

                                                                        <div class="form-group">
                                                                            <label for="exampleInputEmail12">جایگاه منو:</label>
                                                                            <select class="form-control" wire:model="type" style="width: 100%;">
                                                                                <option value="">-- هیچکدام --</option>
                                                                                @php
                                                                                    $i = 0;
                                                                                @endphp
                                                                                @foreach ($widgetLabel as $label)
                                                                                    @php
                                                                                        $i++;
                                                                                        $text = 'widgetLabel'.$i;
                                                                                    @endphp
                                                                                    <option value="{{ $text }}">{{ $label }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>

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

                                                @cannot('settings-footer-menu-edit')
                                                    <div class="col-lg-12 box-margin">
                                                @endcannot
                                                @can('settings-footer-menu-edit')
                                                    <div class="col-12 col-lg-8 box-margin">
                                                @endcan
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <h4 class="card-title mb-2">لیست منوهای فوتر</h4>
                                                            <hr>

                                                            <input type="search" wire:model.live="search" class="form-control mb-3 w-25 float-right" placeholder="جستجو ..." />

                                                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                                                <thead>
                                                                    <tr>
                                                                        <th>عنوان منو</th>
                                                                        <th>جایگاه</th>
                                                                        <th>وضعیت</th>
                                                                        <th>عملیات</th>
                                                                    </tr>
                                                                </thead>

                                                                @if($readyToload)
                                                                    <tbody>
                                                                        @foreach($menus as $menu)
                                                                        <tr>
                                                                            <td>{{ $menu->title }}</td>
                                                                            @switch($menu->type)
                                                                            @case('widgetLabel1')
                                                                                @php
                                                                                    $item = 'ستون اول';
                                                                                @endphp
                                                                            @break
                                                                            @case('widgetLabel2')
                                                                                @php
                                                                                    $item = 'ستون دوم';
                                                                                @endphp
                                                                            @break
                                                                            @case('widgetLabel3')
                                                                                @php
                                                                                    $item = 'ستون سوم';
                                                                                @endphp
                                                                            @break

                                                                            @default

                                                                            @endswitch
                                                                            <td>{{ $item }}</td>
                                                                            <td>
                                                                                @can('settings-footer-menu-edit')
                                                                                    @if ($menu->isActive == 1)
                                                                                        <a wire:click="status({{ $menu->id }})" style="cursor:pointer;"><span class="badge badge-success">فعال</span></a>
                                                                                    @else
                                                                                        <a wire:click="status({{ $menu->id }})" style="cursor:pointer;"><span class="badge badge-danger">غیر فعال</span></a>
                                                                                    @endif
                                                                                @endcan

                                                                                @cannot('settings-footer-menu-edit')
                                                                                    @if ($menu->isActive == 1)
                                                                                        <span class="badge badge-success">فعال</span>
                                                                                    @else
                                                                                        <span class="badge badge-danger">غیر فعال</span>
                                                                                    @endif
                                                                                @endcannot
                                                                            </td>
                                                                            <td>
                                                                                @can('settings-footer-menu-edit')
                                                                                    <a href="{{ route('admin.settings.footer.menu.update', $menu->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                                                @endcan
                                                                                @can('settings-footer-menu-delete')
                                                                                    <button wire:click.prevent="deleteConfirmation({{ $menu->id }})" class="action-icon">
                                                                                        <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                                                    </button>
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                        @endforeach
                                                                        <div style="position: absolute; bottom:-15px;">
                                                                            {{ $menus->links() }}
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
