@section('title', 'ویرایش گارانتی')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-4 box-margin height-card">
                        <div class="card card-body">
                            <h4 class="card-title">ویرایش گارانتی</h4>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 col-xs-12">
                                    @can('product-guaranties-create')
                                        <form wire:submit.prevent='updateGuaranty'>
                                            @include("errors.error")
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">عنوان برند: </label>
                                                <input type="text" wire:model='title' class="form-control" id="exampleInputEmail111">
                                            </div>

                                            <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ذخیره</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    @cannot('product-guaranties-create')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('product-guaranties-create')
                        <div class="col-12 col-lg-8 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست گارانتی ها</h4>
                                @can('product-guaranties-trash')
                                    <a href="{{ route('admin.products.guaranties.trash') }}" type="button" class="btn btn-danger mb-2 mr-2" style="float:left;margin-top:-37px;">
                                        <i class="fa fa-trash"></i> سطل زباله
                                        <span class="badge badge-danger">
                                            {{ App\Models\Admin\products\guaranty::onlyTrashed()->count() }}
                                        </span>
                                    </a>
                                @endcan
                                {{-- <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button> --}}
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadGuaranty'>
                                    <thead>
                                        <tr>
                                            <th>نام گارانتی</th>
                                            <th>وضعیت</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($guaranties as $guaranty)
                                                <tr>
                                                    <td>{{ $guaranty->title }}</td>
                                                    <td>
                                                        @can('product-guaranties-edit')
                                                            @if ($guaranty->isActive == 1)
                                                                <a wire:click="status({{ $guaranty->id }})" style="cursor:pointer;"><span class="badge badge-success">فعال</span></a>
                                                            @else
                                                                <a wire:click="status({{ $guaranty->id }})" style="cursor:pointer;"><span class="badge badge-danger">غیر فعال</span></a>
                                                            @endif
                                                        @endcan

                                                        @cannot('product-guaranties-edit')
                                                            @if ($guaranty->isActive == 1)
                                                                <span class="badge badge-success">فعال</span>
                                                            @else
                                                                <span class="badge badge-danger">غیر فعال</span>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                    <td>
                                                        @can('product-guaranties-edit')
                                                            <a href="{{ route('admin.products.guaranties.edit', $guaranty->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                        @endcan

                                                        @can('product-guaranties-delete')
                                                            <button wire:click.prevent="deleteConfirmation({{ $guaranty->id }})" class="action-icon">
                                                                <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                            </button>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $guaranties->links() }}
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
