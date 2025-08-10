@section('title', 'مدیریت تراکنش های بانکی')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">

                    @cannot('transactions')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('transactions')
                        <div class="col-12 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست تراکنش های بانکی</h4>
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadTransaction'>
                                    <thead>
                                        <tr>
                                            <th>شماره تراکنش</th>
                                            <th>سفارش دهنده</th>
                                            <th>موبایل</th>
                                            <th>شماره سبد خرید</th>
                                            <th>وضعیت تراکنش</th>
                                            <th>مبلغ کل</th>
                                            <th>تاریخ</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($transactions as $transaction)
                                                <tr>
                                                    <td>{{ $transaction->transaction_id }}</td>
                                                    <td>{{ $transaction->users->name }}</td>
                                                    <td>{{ $transaction->users->mobile }}</td>
                                                    <td>{{ $transaction->carts->id }}</td>
                                                    <td>
                                                        @switch($transaction->status)
                                                            @case('0')
                                                                <span class="badge badge-success">لغو شده</span>
                                                            @break

                                                            @case('1')
                                                                <span class="badge badge-success">ناموفق</span>
                                                            @break

                                                            @case('2')
                                                                <span class="badge badge-success">موفق</span>
                                                            @break

                                                            @default

                                                        @endswitch
                                                    </td>
                                                    <td>{{ number_format($transaction->paid) }}</td>
                                                    <td>{{ $transaction->created_at }}</td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $transactions->links() }}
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
