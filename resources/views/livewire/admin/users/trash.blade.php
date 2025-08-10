@section('title', 'سطل زباله کاربران')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid" wire:init="loadUser">
                <div class="row">
                    <div class="col-12 box-margin">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست کاربران حذف شده</h4>
                                    <a href="{{ route('admin.users') }}" type="button" class="btn btn-success mb-2 mr-2"
                                    style="float:left;margin-top:-37px;">
                                    <i class="fa fa-list-alt"></i> لیست کاربران
                                </a>
                                    {{-- <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button> --}}
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>نام</th>
                                            <th>سمت</th>
                                            <th>پست الکترونیکی</th>
                                            <th>موبایل</th>
                                            <th>نوع کاربر</th>
                                            <th>وضعیت</th>
                                            <th>تاریخ ایجاد</th>
                                            <th>تاریخ حذف</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($users as $user)
                                                <tr>
                                                    <td>{{ $user->name }}</td>
                                                    <td>
                                                        @foreach($user->roles as $role)
                                                            <span style="border:1px solid #ccc;padding:0px 2px;border-radius:3px;">{{ $role->description }}</span>
                                                        @endforeach
                                                    </td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>{{ $user->mobile }}</td>
                                                    <td>
                                                        @switch($user->userType)
                                                            @case('user')
                                                                <span style="border:1px solid #ccc;padding:0px 2px;border-radius:3px;">کاربر عادی</span>
                                                            @break

                                                            @case('admin')
                                                                <span style="border:1px solid #ccc;padding:0px 2px;border-radius:3px;">مدیر</span>
                                                            @break

                                                            @case('vendor')
                                                                <span style="border:1px solid #ccc;padding:0px 2px;border-radius:3px;">فروشنده</span>
                                                            @break

                                                            @default

                                                        @endswitch
                                                    </td>
                                                    <td>
                                                        @if ($user->isActive == 1)
                                                            <span class="badge badge-success">فعال</span>
                                                        @else
                                                            <span class="badge badge-danger">غیر فعال</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $user->created_at }}</td>
                                                    <td>{{ $user->deleted_at }}</td>
                                                    <td>

                                                        @can('users-restore')
                                                            <button wire:click='restore({{ $user->id }})' class="action-icon">
                                                                <i class="zmdi zmdi-replay zmdi-custom"></i>
                                                            </button>
                                                        @endcan
                                                        @can('users-forceDelete')
                                                            <button wire:click.prevent="deleteConfirmation({{ $user->id }})"
                                                                class="action-icon">
                                                                <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                            </button>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $users->links() }}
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
