@extends('livewire.home.layouts.app')
@section('content')
    {{--! Cart --}}
    <div class="container-fluid top-space-1">
        <div class="container">
            <div class="row">
                <div class="col-xl-12" style="border-bottom: 1px solid #c2c2c2;">
                    <div class="d-inline-flex">
                        <button class="order-page-button order-page-button-active">
                            سبد خرید
                            <span class="badge bg-badge me-1">1</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content-box" style="display: block;">

        <div class="container-fluid">
            <div class="container mt-3">
                <div class="row">

                    <div class="col-xl-9">
                        <div class="border-cart p-3">

                            <div>
                                <div class="row">
                                    <div class="col-xl-12 col-12">
                                        <div class="cart-title">سبد خرید شما</div>
                                        <div class="cart-number">{{ $count }} کالا</div>
                                    </div>
                                </div>

                                @foreach($carts as $cart)
                                @php
                                    $product = App\Models\Admin\products\Product::findOrFail($cart->id);
                                @endphp
                                    <div class="row p-3">
                                        <div class="col-xl-2">
                                            <a href="#">
                                                <img src="/{{ $product->image }}" alt="" class="img-fluid cart-image">
                                            </a>
                                            <div class="border-add-reduce">
                                                <form action="">
                                                    <button class="add-reduce-btn"><i class="bi bi-plus"></i></button>
                                                </form>
                                                <span style="color: #ef394e; font-size: 16px;">1</span>
                                                <form action="{{ route('remove_cart') }}" method="POST">
                                                    @csrf
                                                    <button class="add-reduce-btn"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="col-xl-10">
                                            <a href="#" class="cart-product-name">
                                                {{ $cart->name }}
                                            </a>
                                            <div class="sale-text mt-3">
                                                <span class="ms-1">{{ number_format($product->discountPrice) }}</span>
                                                <span class="toamn-sale">توما<span class="toamn-top-sale">ن</span></span>
                                                <span class="me-1">قیمت با تخفیف</span>
                                            </div>
                                            <div class="mt-2">
                                                <span class="ms-2">{{ number_format($product->price) }}</span>
                                                <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <hr>
                            </div>

                        </div>
                    </div>

                    <div class="col-xl-3 mt-xl-0 mt-3">
                        <div class="border-cart p-3">

                            <div class="d-flex cart-info-1">
                                <div class="w-50 text-end">
                                    <span>قیمت کالاها ({{ $count }})</span>
                                </div>
                                <div class="w-50 text-start">
                                    <span>{{ number_format($totalPrice) }} تومان</span>
                                </div>
                            </div>

                            <div class="d-flex mt-4 cart-info-2">
                                <div class="w-50 text-end">
                                    <span>جمع سبد خرید</span>
                                </div>
                                <div class="w-50 text-start">
                                    <span>
                                        {{ number_format($totalPrice) }}
                                        تومان
                                    </span>
                                </div>
                            </div>

                            <a href="{{ route('product.purchase', $cart->id) }}" class="checkout-btn">ادامه</a>

                        </div>
                        <div class="count-deliver">
                            هزینه ایم فاکتور هنوز پرداخت نشده و در صورت اتمام موجودی، محصول موردنظر از سبد خرید شما حذف
                            خواهد گردید.
                        </div>

                        <div class="d-flex mt-3 detali-product-page">
                            <div class="w-75 p-3">
                                <div class="text-black-digikala">ارسال رایگان</div>
                                <div class="count-deliver">برای سفارش‌ بالای ۵۰۰ هزار تومان</div>
                            </div>
                            <div class="w-25 everything-left">
                                <img src="img/normalFreeShippingTouchPointImage.d4416515.svg" alt="">
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{--! Cart --}}
    </div>

@endsection
