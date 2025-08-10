@section('title', 'نقش ها')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-4 box-margin height-card">
                        <div class="card card-body">
                            <h4 class="card-title">ویرایش نقش</h4>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 col-xs-12">
                                    @can('roles-edit')
                                        <form wire:submit.prevent='roleUpdate'>
                                            @include("errors.error")
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">عنوان نقش: (لاتین)</label>
                                                <input type="text" wire:model.lazy='title' class="form-control text-right" id="exampleInputEmail111">
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleInputEmail12">توضیحات نقش (فارسی)</label>
                                                <input type="text" wire:model.lazy='description' class="form-control" id="exampleInputEmail111">
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleInputEmail12">سطح دسترسی ها:</label>
                                                <div wire:ignore>
                                                    <select class="form-control" wire:model="permissions[]" id="permissions" style="width: 100%;" multiple="multiple">
                                                        @foreach (\App\Models\Admin\permissions\Permission::all() as $permission)
                                                            <option value="{{ $permission->id }}" {{ in_array($permission->id, $role->permissions()->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $permission->description }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ذخیره</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    @cannot('roles-edit')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('roles-edit')
                        <div class="col-12 col-lg-8 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست نقش ها</h4>
                                @can('roles-trash')
                                    <a href="{{ route('admin.roles.trash') }}" type="button" class="btn btn-danger mb-2 mr-2" style="float:left;margin-top:-37px;">
                                        <i class="fa fa-trash"></i> سطل زباله
                                        <span class="badge badge-danger">
                                            {{ App\Models\Admin\permissions\Role::onlyTrashed()->count() }}
                                        </span>
                                    </a>
                                @endcan
                                <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button>
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadRole'>
                                    <thead>
                                        <tr>
                                            <th>عنوان نقش</th>
                                            <th>توضیحات</th>
                                            <th>سطوح دسترسی</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($roles as $role)
                                                <tr>
                                                    <td>{{ $role->title }}</td>
                                                    <td>{{ $role->description }}</td>
                                                    <td>
                                                        @foreach($role->permissions as $permission)
                                                            <span style="border:1px solid #ccc;padding:0px 2px;border-radius:3px;">{{ $permission->description }}</span>
                                                        @endforeach
                                                    </td>
                                                    <td>
                                                        @can('roles-edit')
                                                            <a href="{{ route('admin.roles.edit', $role->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                        @endcan

                                                        @can('roles-delete')
                                                            <button wire:click.prevent="deleteConfirmation({{ $role->id }})" class="action-icon">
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
    @section('scripts')
        <script>
            $(document).ready(function() {
                $('#permissions').select2();
                $('#permissions').on('change', function() {
                    let data = $(this).val();
                    @this.set('permissions', data);
                });
            });
        </script>
    @endsection
</div>
