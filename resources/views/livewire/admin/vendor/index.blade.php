@section('title', 'درخواست های فروشندگی')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid" wire:init="loadUser">
                <div class="row">
                    <div class="col-12 box-margin">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست درخواست های فروشندگی</h4>
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>نام</th>
                                            <th>سمت</th>
                                            <th>پست الکترونیکی</th>
                                            <th>موبایل</th>
                                            <th>تأیید درخواست</th>
                                            <th>تاریخ ایجاد</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($users as $user)
                                                @if($user->vendor_request == 1)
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
                                                            @if($user->userType == 'user')
                                                                <a wire:click="status({{ $user->id }})" style="cursor:pointer;">
                                                                    <span class="badge badge-danger">تأیید فروشندگی</span>
                                                                </a>
                                                            @endif
                                                        </td>
                                                        <td>{{ $user->created_at }}</td>
                                                    </tr>
                                                @endif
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
