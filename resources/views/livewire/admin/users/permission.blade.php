@section('title', 'سطح دسترسی کاربر')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 box-margin">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">سطح دسترسی کاربر: </h4>
                                    <a href="{{ route('admin.users') }}" type="button" class="btn btn-success mb-2 mr-2"
                                    style="float:left;margin-top:-37px;">
                                    <i class="fa fa-list-alt"></i> لیست کاربران
                                </a>
                                    {{-- <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button> --}}
                                <hr>

                                <div class="row">
                                    <div class="col-sm-12 col-xs-12">
                                        {{-- @can('users-permission') --}}
                                            <form wire:submit.prevent='userPermissionForm'>
                                                @include("errors.error")
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail12">نقش ها:</label>
                                                        <div wire:ignore>
                                                            <select class="form-control" wire:model='roles[]' id="roles" multiple="multiple" style="width: 100%;">
                                                                @foreach (\App\Models\Admin\permissions\Role::all() as $role)
                                                                    <option value="{{ $role->id }}"
                                                                        {{ in_array($role->id, $userRole) ? 'selected' : '' }}>
                                                                        {{ $role->description }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="exampleInputEmail12">سطح دسترسی ها:</label>
                                                        <div wire:ignore>
                                                            <select class="form-control" wire:model="permissions[]" id="permissions" multiple="multiple" style="width: 100%;">
                                                                @foreach (\App\Models\Admin\permissions\Permission::all() as $permission)
                                                                    <option value="{{ $permission->id }}"
                                                                        {{ in_array($permission->id, $userPermission) ? 'selected' : '' }}>
                                                                        {{ $permission->description }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                <button type="submit" class="btn btn-outline-success mt-3" style="float:left;"><i class="fa fa-save"></i> ذخیره</button>
                                            </form>
                                        {{-- @endcan --}}
                                    </div>
                                </div>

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

                $('#permissions').select2();
                $('#permissions').on('change', function() {
                    let data = $(this).val();
                    @this.set('permissions', data);
                });
            });
        </script>
    @endsection
</div>
