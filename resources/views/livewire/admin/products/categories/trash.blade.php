<div>
    @section('title', 'سطل زباله دسته محصولات')
    <div>
        <div class="container-fluid" wire:init="loadCategory">

            <div class="row">

                <div class="col-12 box-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-2">لیست دسته های حذف شده</h4>
                            <a href="{{ route('admin.products.categories') }}" type="button" class="btn btn-success mb-2 mr-2"
                                style="float:left;margin-top:-37px;">
                                <i class="fa fa-list-alt"></i> لیست دسته محصولات
                            </a>
                            <hr>
                            <input type="search" wire:model.live="search" class="form-control mb-3 w-25 float-right"
                                placeholder="جستجو ..." />

                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>نام دسته بندی</th>
                                        <th>دسته مادر</th>
                                        <th>سطح</th>
                                        <th>تاریخ حذف</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>

                                @if ($readyToload)
                                    <tbody>
                                        @foreach ($categories as $category)
                                            <tr>
                                                <td>{{ $category->title }}</td>
                                                <td>{{ isset($category->parent->title) ? $category->parent->title : '-' }}</td>
                                                <td>سطح {{ $category->level }}</td>
                                                <td>{{ $category->deleted_at }}</td>
                                                <td>
                                                    @can('product-categories-restore')
                                                        <button wire:click='restore({{ $category->id }})' class="action-icon">
                                                            <i class="zmdi zmdi-replay zmdi-custom"></i>
                                                        </button>
                                                    @endcan
                                                    @can('product-categories-forceDelete')
                                                        <button wire:click.prevent="deleteConfirmation({{ $category->id }})"
                                                            class="action-icon">
                                                            <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                        </button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                        <div style="position: absolute; bottom:-15px;">
                                            {{ $categories->links() }}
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
