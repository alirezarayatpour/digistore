<div>
    @section('title', 'سطل زباله ویژگی ها')
    <div>
        <div class="container-fluid" wire:init="loadAttribute">

            <div class="row">

                <div class="col-12 box-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-2">لیست ویژگی های حذف شده</h4>
                            <a href="{{ route('admin.products.attributes') }}" type="button" class="btn btn-success mb-2 mr-2"
                                style="float:left;margin-top:-37px;">
                                <i class="fa fa-list-alt"></i> لیست ویژگی ها
                            </a>
                            <hr>
                            <input type="search" wire:model.live="search" class="form-control mb-3 w-25 float-right" placeholder="جستجو ..." />

                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>نام ویژگی</th>
                                        <th>تاریخ حذف</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>

                                @if ($readyToload)
                                    <tbody>
                                        @foreach ($attributes as $attribute)
                                            <tr>
                                                <td>{{ $attribute->title }}</td>
                                                <td>{{ $attribute->deleted_at }}</td>
                                                <td>
                                                    @can('product-attributes-restore')
                                                        <button wire:click='restore({{ $attribute->id }})' class="action-icon">
                                                            <i class="zmdi zmdi-replay zmdi-custom"></i>
                                                        </button>
                                                    @endcan
                                                    @can('product-attributes-forceDelete')
                                                        <button wire:click.prevent="deleteConfirmation({{ $attribute->id }})"
                                                            class="action-icon">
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

{{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
</div>
