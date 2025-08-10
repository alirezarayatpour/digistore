@section('title', 'کاربران')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid" wire:init="loadUser">
                <div class="row">
                    <div class="col-12 box-margin">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست کاربران</h4>
                                @can('users-trash')
                                    <a href="{{ route('admin.users.trash') }}" type="button" class="btn btn-danger mb-2 mr-2" style="float:left;margin-top:-37px;">
                                        <i class="fa fa-trash"></i> سطل زباله
                                        <span class="badge badge-danger">
                                            {{ App\Models\User::onlyTrashed()->count() }}
                                        </span>
                                    </a>
                                @endcan

                                @can('users-create')
                                    <a href="{{ route('admin.users.create') }}" class="btn btn-success mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-plus-square"></i> افزودن</a>
                                @endcan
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
                                            <th>وضعیت کاربر</th>
                                            <th>تاریخ ایجاد</th>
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
                                                        @can('users-edit')
                                                            @if ($user->isActive == 1)
                                                                <a wire:click="status({{ $user->id }})" style="cursor:pointer;"><span class="badge badge-success">فعال</span></a>
                                                            @else
                                                                <a wire:click="status({{ $user->id }})" style="cursor:pointer;"><span class="badge badge-danger">غیر فعال</span></a>
                                                            @endif

                                                            @if ($user->mobile_verified_at != NULL)
                                                                <a wire:click="statusMobile({{ $user->id }})" style="cursor:pointer;"><span class="badge badge-success">تائید موبایل</span></a>
                                                            @else
                                                                <a wire:click="statusMobile({{ $user->id }})" style="cursor:pointer;"><span class="badge badge-danger">تائید موبایل</span></a>
                                                            @endif

                                                            @if ($user->email_verified_at != NULL)
                                                                <a wire:click="statusEmail({{ $user->id }})" style="cursor:pointer;"><span class="badge badge-success">تائید ایمیل</span></a>
                                                            @else
                                                                <a wire:click="statusEmail({{ $user->id }})" style="cursor:pointer;"><span class="badge badge-danger">تائید ایمیل</span></a>
                                                            @endif
                                                        @endcan

                                                        @cannot('users-edit')
                                                            @if ($user->isActive == 1)
                                                                <span class="badge badge-success">فعال</span>
                                                            @else
                                                                <span class="badge badge-danger">غیر فعال</span>
                                                            @endif

                                                            @if ($user->mobile_verified_at != NULL)
                                                                <span class="badge badge-success">تائید موبایل</span>
                                                            @else
                                                                <span class="badge badge-danger">تائید موبایل</span>
                                                            @endif

                                                            @if ($user->email_verified_at != NULL)
                                                                <span class="badge badge-success">تائید ایمیل</span>
                                                            @else
                                                                <span class="badge badge-danger">تائید ایمیل</span>
                                                            @endif
                                                        @endcannot
                                                    </td>
                                                    <td>{{ $user->created_at }}</td>
                                                    <td>
                                                        @can('users-info')
                                                            <a href="{{ route('admin.users.info', $user->id) }}" style="font-size:20px;" title="نمایش اطلاعات کاربر"><i class="fa fa-eye" style="color:#234124;"></i></a>
                                                        @endcan

                                                        @can('users-login')
                                                            <button wire:click='loginForce({{ $user->id }})' style="font-size:20px;" title="ورود به پنل کاربر" class="action-icon">
                                                                <i class="fa fa-sign-in" style="color:green;"></i>
                                                            </button>
                                                        @endcan

                                                        @can('users-permission')
                                                            <a href="{{ route('admin.users.permission', $user->id) }}" style="font-size:20px;" title="سطح دسترسی کاربر"><i class="fa fa-user-secret" style="color:darkblue;"></i></a>
                                                        @endcan

                                                        @can('users-basket')
                                                            <a href="" style="font-size:20px;" title="خرید های کاربر"><i class="fa fa-shopping-basket" style="color:rgb(115, 194, 108);"></i></a>
                                                        @endcan

                                                        @can('users-edit')
                                                            <a href="{{ route('admin.users.edit', $user->id) }}" style="font-size:20px;"><i class="fa fa-edit" style="color:#04a9f5;"></i></a>
                                                        @endcan

                                                        @can('users-delete')
                                                            <button wire:click.prevent="deleteConfirmation({{ $user->id }})" style="font-size:20px;" class="action-icon">
                                                                <i class="fa fa-trash" style="color:#dc3545;"></i>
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
