@section('title', 'مدیریت سبد خرید')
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
                                <h4 class="card-title mb-2">لیست سبد خرید</h4>
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadCart'>
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>سفارش دهنده</th>
                                            <th>موبایل</th>
                                            <th>وضعیت سبد خرید</th>
                                            <th>مبلغ کل</th>
                                            <th>تاریخ ایجاد</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($carts as $cart)
                                                <tr>
                                                    <td>{{ $cart->id }}</td>
                                                    <td>{{ $cart->users->name }}</td>
                                                    <td>{{ $cart->users->mobile }}</td>
                                                    <td>
                                                        @switch($cart->status)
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
                                                    <td>{{ number_format($cart->price) }}</td>
                                                    <td>{{ $cart->created_at }}</td>
                                                    <td>
                                                        @can('orders')
                                                            <a href="" class="action-icon"> <i class="zmdi zmdi-view-list zmdi-custom"></i></a>
                                                        @endcan

                                                        @can('orders')
                                                            <a href="" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                        @endcan

                                                        @can('orders')
                                                            <button wire:click.prevent="deleteConfirmation({{ $cart->id }})" class="action-icon">
                                                                <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                            </button>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $carts->links() }}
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
