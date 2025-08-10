@section('title', 'مدیریت سفارشات')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">

                    @cannot('orders')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('orders')
                        <div class="col-12 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست سفارشات</h4>
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadOrder'>
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>سفارش دهنده</th>
                                            <th>موبایل</th>
                                            <th>وضعیت</th>
                                            <th>وضعیت سفارش</th>
                                            <th>مبلغ کل</th>
                                            <th>تاریخ ایجاد</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($orders as $order)
                                                <tr>
                                                    <td>{{ $order->id }}</td>
                                                    <td>{{ $order->users->name }}</td>
                                                    <td>{{ $order->users->mobile }}</td>
                                                    <td>
                                                        @switch($order->carts->status)
                                                            @case('done')
                                                                <span class="badge badge-info">انجام شده</span>
                                                            @break

                                                            @case('doing')
                                                                <span class="badge badge-info">در حال انجام</span>
                                                            @break

                                                            @case('cancelled')
                                                                <span class="badge badge-info">لغو شده</span>
                                                            @break

                                                            @case('sending')
                                                                <span class="badge badge-info">در حال ارسال</span>
                                                            @break

                                                            @default

                                                        @endswitch
                                                    </td>
                                                    <td>
                                                        @switch($order->status)
                                                            @case('paid')
                                                                <span class="badge badge-success">پرداخت شده</span>
                                                            @break

                                                            @case('unpaid')
                                                                <span class="badge badge-success">پرداخت نشده</span>
                                                            @break

                                                            @case('cancelled')
                                                                <span class="badge badge-success">لغو شده</span>
                                                            @break

                                                            @default

                                                        @endswitch
                                                    </td>
                                                    <td>{{ number_format($order->price) }}</td>
                                                    <td>{{ $order->created_at }}</td>
                                                    <td>
                                                        @can('orders')
                                                            <a href="{{ route('admin.order.status.edit', $order->id) }}" class="action-icon"> <i class="zmdi zmdi-view-list zmdi-custom"></i></a>
                                                        @endcan

                                                        @can('orders')
                                                            <a href="" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                        @endcan

                                                        @can('orders')
                                                            <button wire:click.prevent="deleteConfirmation({{ $order->id }})" class="action-icon">
                                                                <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                            </button>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $orders->links() }}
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
