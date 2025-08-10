<div>
    @section('title', 'سطل زباله محصولات')
    <div>
        <div class="container-fluid" wire:init="loadProduct">

            <div class="row">

                <div class="col-12 box-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-2">لیست محصولات حذف شده</h4>
                            <a href="{{ route('admin.products') }}" type="button" class="btn btn-success mb-2 mr-2"
                                style="float:left;margin-top:-37px;">
                                <i class="fa fa-list-alt"></i> لیست محصولات
                            </a>
                            <hr>
                            <input type="search" wire:model.live="search" class="form-control mb-3 w-25 float-right" placeholder="جستجو ..." />

                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>نام محصول</th>
                                        <th>مبلغ</th>
                                        <th>تاریخ حذف</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>

                                @if ($readyToload)
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td>{{ $product->title }}</td>
                                                <td>{{ number_format($product->price) }}</td>
                                                <td>{{ $product->deleted_at }}</td>
                                                <td>
                                                    @can('products-restore')
                                                        <button wire:click='restore({{ $product->id }})' class="action-icon">
                                                            <i class="zmdi zmdi-replay zmdi-custom"></i>
                                                        </button>
                                                    @endcan
                                                    @can('products-forceDelete')
                                                        <button wire:click.prevent="deleteConfirmation({{ $product->id }})"
                                                            class="action-icon">
                                                            <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                        </button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                        <div style="position: absolute; bottom:-15px;">
                                            {{ $products->links() }}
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

{{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
</div>
