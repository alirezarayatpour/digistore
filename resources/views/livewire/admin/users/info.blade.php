@section('title', 'نمایش اطلاعات کاربر')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 box-margin">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">نمایش اطلاعات کاربر: {{ $user->name }}</h4>

                                <a href="{{ route('admin.users') }}" class="btn btn-success mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-list mr-1"></i>لیست کاربران</a>
                                <hr>

                                <div class="row" style="font-size: 12px;">

                                    <div class="col-3">
                                        نام و نام خانوادگی: {{ $user->name }}
                                    </div>

                                    <div class="col-3">
                                        موبایل: <a href="tel:{{ $user->mobile }}">{{ $user->mobile }}</a>
                                    </div>

                                    <div class="col-3">
                                        ایمیل: <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                    </div>

                                    <div class="col-3">
                                        وضعیت کاربر:
                                        @if($user->isActive == 1)
                                            کاربر فعال
                                        @else
                                            کاربر غیرفعال
                                        @endif
                                        -
                                        @if($user->mobile_verified_at != NULL)
                                            موبایل تائید شد
                                        @else
                                            موبایل تائید نشد
                                        @endif
                                        -
                                        @if($user->email_verified_at != NULL)
                                            ایمیل تائید شد
                                        @else
                                            ایمیل تائید نشد
                                        @endif
                                    </div>

                                </div>

                                <div class="row mt-4" style="font-size: 12px;">

                                    <div class="col-3">
                                        تاریخ ایجاد کاربر: {{ $user->created_at }}
                                    </div>

                                    <div class="col-3">
                                        تاریخ ویرایش کاربر: {{ $user->updated_at }}
                                    </div>

                                    <div class="col-3">
                                        نوع کاربر:
                                        @if($user->userType == 'admin')
                                            مدیر
                                        @endif

                                        @if($user->userType == 'vendor')
                                            فروشنده
                                        @endif

                                        @if($user->userType == 'user')
                                            کاربر عادی
                                        @endif
                                    </div>

                                    <div class="col-3">
                                        نقش ها:
                                        @foreach($user->roles as $role)
                                            {{ $role->description }} -
                                        @endforeach
                                    </div>

                                </div>

                                <div class="row mt-4" style="font-size: 12px;">
                                    <div class="col-6">
                                        نقش ها:
                                        @foreach($user->permissions as $permission)
                                            {{ $permission->description }} -
                                        @endforeach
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
</div>
