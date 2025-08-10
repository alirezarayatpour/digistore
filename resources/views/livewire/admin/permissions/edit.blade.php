@section('title', 'سطح دسترسی ها')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-4 box-margin height-card">
                        <div class="card card-body">
                            <h4 class="card-title">ویرایش سطح دسترسی</h4>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 col-xs-12">
                                    <form wire:submit.prevent='permissionUpdate'>
                                        <div class="form-group">
                                            <label for="exampleInputEmail111">عنوان سطح دسترسی: (لاتین)</label>
                                            <input type="text" wire:model.lazy='title' class="form-control text-right" id="exampleInputEmail111">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail12">توضیحات سطح دسترسی (فارسی)</label>
                                            <input type="text" wire:model.lazy='description' class="form-control" id="exampleInputEmail111">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail12">نقش ها:</label>
                                            <div wire:ignore>
                                                <select class="js-example-basic-single form-control" wire:model='roles[]' id="roles" multiple="multiple" style="width: 100%;">
                                                    @foreach (\App\Models\Admin\permissions\Role::all() as $role)
                                                        <option value="{{ $role->id }}" {{ in_array($role->id, $permission->roles()->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $role->description }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ذخیره</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-8 box-margin">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست نقش ها</h4>
                                <a href="{{ route('admin.permissions.trash') }}" type="button" class="btn btn-danger mb-2 mr-2" style="float:left;margin-top:-37px;">
                                    <i class="fa fa-trash"></i> سطل زباله
                                    <span class="badge badge-danger">
                                        {{ App\Models\Admin\permissions\Permission::onlyTrashed()->count() }}
                                    </span>
                                </a>
                                <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button>
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadPermission'>
                                    <thead>
                                        <tr>
                                            <th>عنوان دسترسی</th>
                                            <th>توضیحات</th>
                                            <th>نقش ها</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($permissions as $permission)
                                                <tr>
                                                    <td>{{ $permission->title }}</td>
                                                    <td>{{ $permission->description }}</td>
                                                    <td>
                                                        @foreach($permission->roles as $role)
                                                            <span style="border:1px solid #ccc;padding:0px 2px;border-radius:3px;">{{ $role->description }}</span>
                                                        @endforeach
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.permissions.edit', $permission->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                        <button wire:click.prevent="deleteConfirmation({{ $permission->id }})" class="action-icon">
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
    @section('scripts')
        <script>
            $(document).ready(function() {
                $('#roles').select2();
                $('#roles').on('change', function() {
                    let data = $(this).val();
                    @this.set('roles', data);
                });
            });
        </script>
    @endsection
</div>
