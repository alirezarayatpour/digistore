@extends('layouts.admin2')
@section('title', 'مدیریت سفارش')
@section('content')
    <div>
        <div class="main-content">
            <div class="data-table-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-12 box-margin height-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">سفارش شماره: {{ $order->id }}#</h4>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-12 col-xs-12">
                                            @can('orders')
                                                <form action="{{ route('admin.order.status.update', $order->id) }}" method="POST">
                                                    @csrf
                                                    @include('errors.error')


                                                    <div class="form-group">
                                                        <label for="exampleInputEmail12">وضعیت سفارش</label>
                                                        <select name="status">
                                                            <option value="paid" {{ $order->status=='paid' ? 'selected' : '' }}>پرداخت شده</option>
                                                            <option value="unpaid" {{ $order->status=='unpaid' ? 'selected' : '' }}>پرداخت نشده</option>
                                                            <option value="cancelled" {{ $order->status=='cancelled' ? 'selected' : '' }}>لغو شده</option>
                                                        </select>
                                                    </div>

                                                    <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ثبت</button>
                                                </form>
                                            @endcan
                                        </div>
                                    </div>

                                    <label for="">نام کاربر: {{ $order->users->name }}</label><br>
                                    <label for="">موبایل کاربر: {{ $order->users->mobile }}</label><br>

                                    <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>شماره سفارش</th>
                                                <th>نام محصول</th>
                                                <th>تعداد</th>
                                                <th>مبلغ</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($items as $item)
                                                <tr>
                                                    <td>{{ $item->orders->id }}</td>
                                                    <td>{{ $item->products->title }}</td>
                                                    <td>{{ $item->number }}</td>
                                                    <td>{{ number_format($item->price) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row-->

                </div>
            </div>
        </div>
    </div>
@endsection
