<div>
    @section('title', 'سطل زباله سطح دسترسی ها')
    <div>
        <div class="container-fluid" wire:init="loadPermission">

            <div class="row">

                <div class="col-12 box-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-2">لیست سطح های دسترسی حذف شده</h4>
                            <a href="{{ route('admin.permissions') }}" type="button" class="btn btn-success mb-2 mr-2"
                                style="float:left;margin-top:-37px;">
                                <i class="fa fa-list-alt"></i> لیست سطح ها
                            </a>
                            <hr>
                            <input type="search" wire:model.live="search" class="form-control mb-3 w-25 float-right"
                                placeholder="جستجو ..." />

                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>عنوان دسترسی</th>
                                        <th>توضیحات</th>
                                        <th>نقش ها</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>

                                @if ($readyToload)
                                    <tbody>
                                        @foreach ($permissions as $permission)
                                            <tr>
                                                <td>{{ $permission->title }}</td>
                                                <td>{{ $permission->description }}</td>
                                                <td>
                                                    @foreach ($permission->roles as $role)
                                                        <span
                                                            style="border:1px solid #ccc;padding:0px 2px;border-radius:3px;">{{ $role->title }}</span>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    <button wire:click='restore({{ $permission->id }})' class="action-icon">
                                                        <i class="zmdi zmdi-replay zmdi-custom"></i>
                                                    </button>
                                                    <button wire:click.prevent="deleteConfirmation({{ $permission->id }})"
                                                        class="action-icon">
                                                        <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                        <div style="position: absolute; bottom:-15px;">
                                            {{ $permissions->links() }}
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
