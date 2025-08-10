@section('title', 'ویرایش رنگ')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-4 box-margin height-card">
                        <div class="card card-body">
                            <h4 class="card-title">ویرایش رنگ</h4>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 col-xs-12">
                                    @can('product-colors-create')
                                        <form wire:submit.prevent='updateColor'>
                                            @include("errors.error")
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">عنوان رنگ: </label>
                                                <input type="text" wire:model='title' class="form-control" id="exampleInputEmail111">
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail111">مقدار رنگ: </label>
                                                <input type="color" wire:model='value' class="form-control-color w-100" id="exampleInputEmail111">
                                            </div>

                                            <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ذخیره</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    @cannot('product-colors-create')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('product-colors-create')
                        <div class="col-12 col-lg-8 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست رنگ ها</h4>
                                @can('product-colors-trash')
                                    <a href="{{ route('admin.products.colors.trash') }}" type="button" class="btn btn-danger mb-2 mr-2" style="float:left;margin-top:-37px;">
                                        <i class="fa fa-trash"></i> سطل زباله
                                        <span class="badge badge-danger">
                                            {{ App\Models\Admin\products\Color::onlyTrashed()->count() }}
                                        </span>
                                    </a>
                                @endcan
                                {{-- <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button> --}}
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadColor'>
                                    <thead>
                                        <tr>
                                            <th>نام رنگ</th>
                                            <th>مقدار رنگ</th>
                                            <th>وضعیت</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($colors as $color)
                                                <tr>
                                                    <td>{{ $color->title }}</td>
                                                    <td><div style="width: 10px;height: 10px;background-color: {{ $color->value }}"></div></td>
                                                    <td>
                                                        @can('product-colors-edit')
                                                            @if ($color->isActive == 1)
                                                                <a wire:click="status({{ $color->id }})" style="cursor:pointer;"><span class="badge badge-success">فعال</span></a>
                                                            @else
                                                                <a wire:click="status({{ $color->id }})" style="cursor:pointer;"><span class="badge badge-danger">غیر فعال</span></a>
                                                            @endif
                                                        @endcan

                                                        @cannot('product-colors-edit')
                                                            @if ($color->isActive == 1)
                                                                <span class="badge badge-success">فعال</span>
                                                            @else
                                                                <span class="badge badge-danger">غیر فعال</span>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                    <td>
                                                        @can('product-colors-edit')
                                                            <a href="{{ route('admin.products.colors.edit', $color->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                        @endcan

                                                        @can('product-colors-delete')
                                                            <button wire:click.prevent="deleteConfirmation({{ $color->id }})" class="action-icon">
                                                                <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                            </button>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $colors->links() }}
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
