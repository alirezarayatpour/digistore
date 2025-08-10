@section('title', 'گزارشات سیستم')
<div class="data-table-area">
    <div class="container-fluid" wire:init="loadLog">
        <div class="row">
            <div class="col-12 box-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-2">گزارشات سیستمی</h4>
                        <hr>

                        <input type="search" wire:model.live="search" class="form-control mb-3 w-25 float-right" placeholder="جستجو ..." />

                        <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>نام کاربر</th>
                                    <th>آیپی</th>
                                    <th>نوع کار</th>
                                    <th>شرح عملیات - عنوان</th>
                                    <th>تاریخ عملیات</th>
                                </tr>
                            </thead>

                            @if($readyToload)
                                <tbody>
                                    @foreach ($logs as $log)
                                        <tr>
                                            <td>{{ isset($log->user->name) ? $log->user->name : 'کاربر ناشناس' }}</td>
                                            <td>{{ $log->ip }}</td>
                                            <td>
                                                @switch($log->actionType)
                                                    @case('create')
                                                        <div class="badge badge-success">ایجاد</div>
                                                    @break

                                                    @case('delete')
                                                        <div class="badge badge-danger">حذف</div>
                                                    @break

                                                    @case('update')
                                                        <div class="badge badge-primary">ویرایش</div>
                                                    @break

                                                    @case('restore')
                                                        <div class="badge badge-info">بازیابی</div>
                                                    @break

                                                    @case('login')
                                                        <div class="badge badge-info">ورود به سایت</div>
                                                    @break

                                                    @case('sendSms')
                                                        <div class="badge badge-info">ارسال کد تائید</div>
                                                    @break

                                                    @case('resendSms')
                                                        <div class="badge badge-info">ارسال کد تائید مجدد</div>
                                                    @break

                                                    @default

                                                @endswitch
                                            </td>
                                            <td>{{ $log->description }}</td>
                                            <td>{{ $log->created_at }}</td>
                                        </tr>
                                    @endforeach
                                    <div style="position: absolute; bottom:-15px;">
                                        {{ $logs->links() }}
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
