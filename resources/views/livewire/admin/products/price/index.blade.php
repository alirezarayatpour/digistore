@section('title', 'محصولات مشتریان')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">

                    @cannot('products')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('products')
                        <div class="col-12 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست محصولات</h4>
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadPrice'>
                                    <thead>
                                        <tr>
                                            <th>فروشنده</th>
                                            <th>موبایل</th>
                                            <th>محصول</th>
                                            <th>گارانتی</th>
                                            <th>تعداد موجودی</th>
                                            <th>مبلغ</th>
                                            <th>وضعیت</th>
                                            <th>ایجاد</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($prices as $price)
                                                <tr>
                                                    <td>{{ $price->users->name }}</td>
                                                    <td>{{ $price->users->mobile }}</td>
                                                    <td>{{ $price->products->title }}</td>
                                                    <td>{{ $price->guaranties->title }}</td>
                                                    <td>{{ $price->number }}</td>
                                                    <td>{{ number_format($price->price) }}</td>
                                                    <td>
                                                        @if ($price->isActive == 1)
                                                            <a wire:click="status({{ $price->id }})" style="cursor:pointer;"><span class="badge badge-success">فعال</span></a>
                                                        @else
                                                            <a wire:click="status({{ $price->id }})" style="cursor:pointer;"><span class="badge badge-danger">غیر فعال</span></a>
                                                        @endif
                                                    </td>
                                                    <td>{{ $price->created_at }}</td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $prices->links() }}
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
