@section('title', 'مدیریت درخواست های تسویه')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">

                    @cannot('payments')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('payments')
                        <div class="col-12 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست درخواست های تسویه</h4>
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadPayment'>
                                    <thead>
                                        <tr>
                                            <th>نام مشتری</th>
                                            <th>موبایل</th>
                                            <th>مبلغ</th>
                                            <th>وضعیت تسویه</th>
                                            <th>تاریخ</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($payments as $payment)
                                                <tr>
                                                    <td>{{ $payment->users->name }}</td>
                                                    <td>{{ $payment->users->mobile }}</td>
                                                    <td>{{ number_format($payment->price) }}</td>
                                                    <td>
                                                        @if ($payment->status == 'paid')
                                                            <a wire:click="status({{ $payment->id }})" style="cursor:pointer;"><span class="badge badge-success">تسویه شده</span></a>
                                                        @else
                                                            <a wire:click="status({{ $payment->id }})" style="cursor:pointer;"><span class="badge badge-danger">تسویه نشده</span></a>
                                                        @endif
                                                    </td>
                                                    <td>{{ $payment->created_at }}</td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $payments->links() }}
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
