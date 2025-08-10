@section('title', 'ویژگی')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-4 box-margin height-card">
                        <div class="card card-body">
                            <h4 class="card-title">ویرایش ویژگی</h4>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 col-xs-12">
                                    @can('product-attributes-create')
                                        <form wire:submit.prevent='updateAttribute'>
                                            @include("errors.error")
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">عنوان ویژگی: </label>
                                                <input type="text" wire:model='title' class="form-control" id="exampleInputEmail111">
                                            </div>

                                            <div class="form-group">
                                                <div class="checkbox checkbox-primary d-inline">
                                                    <input type="checkbox" wire:model='isActive' {{ $attribute->isActive==1 ? 'checked' : '' }} id="checkbox-p-1">
                                                    <label for="checkbox-p-1" class="cr">فعال</label>
                                                </div>

                                                <div class="checkbox checkbox-primary d-inline">
                                                    <input type="checkbox" wire:model='isFilter' {{ $attribute->isFilter==1 ? 'checked' : '' }} id="checkbox-p-2">
                                                    <label for="checkbox-p-2" class="cr">فیلتر باشد؟</label>
                                                </div>
                                            </div>

                                            <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ذخیره</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    @cannot('product-attributes-create')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('product-attributes-create')
                        <div class="col-12 col-lg-8 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست ویژگی ها</h4>
                                @can('product-attributes-trash')
                                    <a href="{{ route('admin.products.attributes.trash') }}" type="button" class="btn btn-danger mb-2 mr-2" style="float:left;margin-top:-37px;">
                                        <i class="fa fa-trash"></i> سطل زباله
                                        <span class="badge badge-danger">
                                            {{ App\Models\Admin\products\Attribute::onlyTrashed()->count() }}
                                        </span>
                                    </a>
                                @endcan
                                {{-- <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button> --}}
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadAttribute'>
                                    <thead>
                                        <tr>
                                            <th>نام ویژگی</th>
                                            <th>وضعیت</th>
                                            <th>فیلتر؟</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($attributes as $attribute)
                                                <tr>
                                                    <td>{{ $attribute->title }}</td>
                                                    <td>
                                                        @can('product-attributes-edit')
                                                            @if ($attribute->isActive == 1)
                                                                <a wire:click="status({{ $attribute->id }})" style="cursor:pointer;"><span class="badge badge-success">فعال</span></a>
                                                            @else
                                                                <a wire:click="status({{ $attribute->id }})" style="cursor:pointer;"><span class="badge badge-danger">غیر فعال</span></a>
                                                            @endif
                                                        @endcan

                                                        @cannot('product-attributes-edit')
                                                            @if ($attribute->isActive == 1)
                                                                <span class="badge badge-success">فعال</span>
                                                            @else
                                                                <span class="badge badge-danger">غیر فعال</span>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                    <td>
                                                        @can('product-attributes-edit')
                                                            @if ($attribute->isFilter == 1)
                                                                <a wire:click="statusFilter({{ $attribute->id }})" style="cursor:pointer;"><span class="badge badge-success">فعال</span></a>
                                                            @else
                                                                <a wire:click="statusFilter({{ $attribute->id }})" style="cursor:pointer;"><span class="badge badge-danger">غیر فعال</span></a>
                                                            @endif
                                                        @endcan

                                                        @cannot('product-attributes-edit')
                                                            @if ($attribute->isFilter == 1)
                                                                <span class="badge badge-success">فعال</span>
                                                            @else
                                                                <span class="badge badge-danger">غیر فعال</span>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                    <td>
                                                        @can('product-attributes-edit')
                                                            <a href="{{ route('admin.products.attributes.edit', $attribute->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                        @endcan

                                                        @can('product-attributes-delete')
                                                            <button wire:click.prevent="deleteConfirmation({{ $attribute->id }})" class="action-icon">
                                                                <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                            </button>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $attributes->links() }}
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
