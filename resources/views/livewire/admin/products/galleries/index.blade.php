@section('title', 'گالری تصاویر محصولات')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-4 box-margin height-card">
                        <div class="card card-body">
                            <h4 class="card-title">افزودن گالری تصاویر محصول</h4>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 col-xs-12">
                                    @can('products-create')
                                        <form wire:submit.prevent='galleryForm'>
                                            @include("errors.error")

                                            <div class="form-group">
                                                <label for="exampleInputEmail12">محصولات:</label>
                                                <div wire:ignore>
                                                    <select class="form-control" wire:model="product" id="product">
                                                        <option value="">-- هیچکدام --</option>
                                                        @foreach (\App\Models\Admin\Products\Product::where('isActive', 1)->get() as $product)
                                                            <option value="{{ $products>id }}">{{ $products>title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="input-group cust-file-button mb-3">
                                                <div class="custom-file">
                                                    <input type="file" wire:model="picture" class="custom-file-input" id="inputGroupFile03">
                                                    <label class="custom-file-label" for="inputGroupFile03">انتخاب فایل</label>
                                                    <span class="text-info" wire:init="picture" wire:loading>در حال بارگذاری ...</span>
                                                </div>
                                            </div>

                                            <div class="progress mt-2 mb-2" id="progress-section" style="display: none;">
                                                <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0٪</div>
                                            </div>

                                            @if ($picture)
                                                <img src="{{ $picture->temporaryUrl() }}" alt="" class="form-control">
                                            @endif

                                            <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ذخیره</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    @cannot('products-create')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('products-create')
                        <div class="col-12 col-lg-8 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست محصولات</h4>
                                {{-- @can('products-trash')
                                    <a href="{{ route('admin.products..trash') }}" type="button" class="btn btn-danger mb-2 mr-2" style="float:left;margin-top:-37px;">
                                        <i class="fa fa-trash"></i> سطل زباله
                                        <span class="badge badge-danger">
                                            {{ App\Models\Admin\products\Brand::onlyTrashed()->count() }}
                                        </span>
                                    </a>
                                @endcan --}}
                                {{-- <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button> --}}
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadImage'>
                                    <thead>
                                        <tr>
                                            <th>تصویر</th>
                                            <th>نام محصول</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($images as $image)
                                                <tr>
                                                    <td><img src="/{{ $image->image }}" alt="" width="50px"></td>
                                                    <td>{{ $image->products->title }}</td>
                                                    <td>
                                                        @can('products-edit')
                                                            <a href="{{ route('admin.products..edit', $image->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                        @endcan

                                                        @can('products-delete')
                                                            <button wire:click.prevent="deleteConfirmation({{ $image->id }})" class="action-icon">
                                                                <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                            </button>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $images->links() }}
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
    @section('scripts')
        <script>
            $(document).ready(function() {
                $('#product').select2();
                $('#product').on('change', function() {
                    let data = $(this).val();
                    @this.set('product', data);
                });
            });
        </script>
    @endsection
</div>
