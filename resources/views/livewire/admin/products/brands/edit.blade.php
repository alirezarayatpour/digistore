@section('title', 'ویرایش برندها')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-4 box-margin height-card">
                        <div class="card card-body">
                            <h4 class="card-title">ویرایش برند</h4>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 col-xs-12">
                                    @can('product-brands-create')
                                        <form wire:submit.prevent='updateBrand'>
                                            @include("errors.error")
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">عنوان برند: </label>
                                                <input type="text" wire:model='title' class="form-control" id="exampleInputEmail111">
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
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    @cannot('product-brands-create')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('product-brands-create')
                        <div class="col-12 col-lg-8 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست برندها</h4>
                                @can('product-brands-trash')
                                    <a href="{{ route('admin.products.brands.trash') }}" type="button" class="btn btn-danger mb-2 mr-2" style="float:left;margin-top:-37px;">
                                        <i class="fa fa-trash"></i> سطل زباله
                                        <span class="badge badge-danger">
                                            {{ App\Models\Admin\products\Brand::onlyTrashed()->count() }}
                                        </span>
                                    </a>
                                @endcan
                                {{-- <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button> --}}
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadBrand'>
                                    <thead>
                                        <tr>
                                            <th>نام برند</th>
                                            <th>تصویر</th>
                                            <th>وضعیت</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($brands as $brand)
                                                <tr>
                                                    <td>{{ $brand->title }}</td>
                                                    <td><img src="/{{ $brand->image }}" alt="" width="50px"></td>
                                                    <td>
                                                        @can('product-brands-edit')
                                                            @if ($brand->isActive == 1)
                                                                <a wire:click="status({{ $brand->id }})" style="cursor:pointer;"><span class="badge badge-success">فعال</span></a>
                                                            @else
                                                                <a wire:click="status({{ $brand->id }})" style="cursor:pointer;"><span class="badge badge-danger">غیر فعال</span></a>
                                                            @endif
                                                        @endcan

                                                        @cannot('product-brands-edit')
                                                            @if ($brand->isActive == 1)
                                                                <span class="badge badge-success">فعال</span>
                                                            @else
                                                                <span class="badge badge-danger">غیر فعال</span>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                    <td>
                                                        @can('product-brands-edit')
                                                            <a href="{{ route('admin.products.brands.edit', $brand->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                        @endcan

                                                        @can('product-brands-delete')
                                                            <button wire:click.prevent="deleteConfirmation({{ $brand->id }})" class="action-icon">
                                                                <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                            </button>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $brands->links() }}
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
