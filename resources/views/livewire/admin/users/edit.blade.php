@section('title', 'ویرایش اطلاعات کاربر')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 box-margin">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">ویرایش اطلاعات کاربر: {{ $user->name }}</h4>

                                <a href="{{ route('admin.users') }}" class="btn btn-success mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-list mr-1"></i>لیست کاربران</a>
                                <hr>

                                <form role="form" wire:submit.prevent="updateUser">
                                    @include('errors.error')

                                    <div class="row">
                                        <div class="col-lg-6 col-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">نام و نام خانوادگی: </label>
                                                <input type="text" wire:model='name' class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">موبایل: </label>
                                                <input type="text" wire:model='mobile' class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6 col-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">ایمیل: </label>
                                                <input type="text" wire:model='email' class="form-control text-right">
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail12">نوع کاربر:</label>
                                                <select class="form-control" wire:model="userType" style="width: 100%;">
                                                    <option value="admin">مدیر</option>
                                                    <option value="vendor">فروشنده</option>
                                                    <option value="user">کاربر عادی</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6 col-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">رمز عبور: </label>
                                                <input type="password" wire:model='user.password' class="form-control text-right">
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-12">
                                            <button type="submit" class="btn btn-outline-success mt-4 mr-2" style="float:left;"><i class="fa fa-save"></i> ویرایش</button>
                                        </div>
                                    </div>

                                </form>

                            </div> <!-- end card body-->
                        </div> <!-- end card -->
                    </div><!-- end col-->
                </div>
                <!-- end row-->

            </div>
        </div>
    </div>
</div>
