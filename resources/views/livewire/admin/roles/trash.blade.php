<div>
    @section('title', 'سطل زباله نقش ها')
    <div>
        <div class="container-fluid" wire:init="loadRole">

            <div class="row">

                <div class="col-12 box-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-2">لیست نقش های حذف شده</h4>
                            <a href="{{ route('admin.roles') }}" type="button" class="btn btn-success mb-2 mr-2"
                                style="float:left;margin-top:-37px;">
                                <i class="fa fa-list-alt"></i> لیست نقش ها
                            </a>
                            <hr>
                            <input type="search" wire:model.live="search" class="form-control mb-3 w-25 float-right"
                                placeholder="جستجو ..." />

                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>عنوان نقش</th>
                                        <th>توضیحات</th>
                                        <th>سطوح دسترسی</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>

                                @if ($readyToload)
                                    <tbody>
                                        @foreach ($roles as $role)
                                            <tr>
                                                <td>{{ $role->title }}</td>
                                                <td>{{ $role->description }}</td>
                                                <td>
                                                    @foreach ($role->permissions as $permission)
                                                        <span style="border:1px solid #ccc;padding:0px 2px;border-radius:3px;">{{ $permission->title }}</span>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @can('roles-restore')
                                                        <button wire:click='restore({{ $role->id }})' class="action-icon">
                                                            <i class="zmdi zmdi-replay zmdi-custom"></i>
                                                        </button>
                                                    @endcan
                                                    @can('roles-forceDelete')
                                                        <button wire:click.prevent="deleteConfirmation({{ $role->id }})"
                                                            class="action-icon">
                                                            <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                        </button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                        <div style="position: absolute; bottom:-15px;">
                                            {{ $roles->links() }}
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
