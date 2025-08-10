@extends('livewire.home.layouts.app')
@section('content')
    {{--!! Products --}}
    <div class="container-fluid top-space-2">
        <div class="container">
            <div class="row">

                {{--! Filters --}}
                <div class="col-xl-3">

                    <div class="filter-slider">
                        <i class="bi bi-sliders"></i>
                        فیلتر
                    </div>

                    <div class="filter-border">


                        <div class="d-flex py-2">
                            <div class="w-50 text-end d-flex">
                                <i class="bi bi-x close-filter-icon"></i>
                                <h6 class="text-black-digikala">فیلترها</h6>
                            </div>
                            <div class="w-50">
                                <a href="#" class="filter-remove-btn">حذف فیلترها</a>
                            </div>
                        </div>

                        {{--! Brand --}}
                        <div class="filter-content" role="button">
                            <span>برند</span>
                            <span class="brand-icon"><i class="fas fa-angle-down"></i></span>
                        </div>

                        <div class="brands-1">

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="samsung" rel="samsung"
                                        onchange="change()">
                                    <label for="samsung"> سامسونگ </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Samsung</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="apple" rel="apple"
                                        onchange="change()">
                                    <label for="apple"> اپل </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Apple</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="samsung" rel="samsung"
                                        onchange="change()">
                                    <label for="samsung"> سامسونگ </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Samsung</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="apple" rel="apple"
                                        onchange="change()">
                                    <label for="apple"> اپل </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Apple</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="samsung" rel="samsung"
                                        onchange="change()">
                                    <label for="samsung"> سامسونگ </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Samsung</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="apple" rel="apple"
                                        onchange="change()">
                                    <label for="apple"> اپل </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Apple</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="samsung" rel="samsung"
                                        onchange="change()">
                                    <label for="samsung"> سامسونگ </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Samsung</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="apple" rel="apple"
                                        onchange="change()">
                                    <label for="apple"> اپل </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Apple</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="samsung" rel="samsung"
                                        onchange="change()">
                                    <label for="samsung"> سامسونگ </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Samsung</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="apple" rel="apple"
                                        onchange="change()">
                                    <label for="apple"> اپل </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Apple</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="samsung" rel="samsung"
                                        onchange="change()">
                                    <label for="samsung"> سامسونگ </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Samsung</div>
                            </div>

                            <div class="d-flex">
                                <div class="w-50 everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="apple" rel="apple"
                                        onchange="change()">
                                    <label for="apple"> اپل </label>
                                </div>
                                <div class="w-50 everything-left brand-english-name">Apple</div>
                            </div>

                        </div>
                        {{--! Brand --}}

                        {{--! Digiplus --}}
                        <div class="filter-content" role="button">
                            <span>خدمات دیجی‌پلاس</span>
                            <span class="brand-icon"><i class="fas fa-angle-down"></i></span>
                        </div>

                        <div class="brands-2">

                            <div class="d-flex">
                                <div class="everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="gift" rel="gift"
                                        onchange="change()">
                                    <label for="gift" class="everything-center">
                                        کالاهای دارای هدیه نقدی
                                        <i class="fas fa-reply cash-gift-icon me-2"></i>
                                    </label>
                                </div>
                            </div>

                            <div class="d-flex">
                                <div class="everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="fast" rel="fast"
                                        onchange="change()">
                                    <label for="fast" class="everything-center">
                                        ارسال فوری
                                        <i class="fa fa-rocket cash-gift-icon me-2"></i>
                                    </label>
                                </div>
                            </div>

                        </div>
                        {{--! Digiplus --}}

                        {{--! Send By Seller --}}
                        <div class="filter-content">
                            <span>ارسال فروشنده</span>
                            <label class="switch">
                                <input type="checkbox" id="send" rel="send" onchange="change()">
                                <span class="slider round"></span>
                            </label>
                        </div>
                        {{--! Send By Seller --}}

                        {{--! Exist Products --}}
                        <div class="filter-content">
                            <span>فقط کالاهای موجود</span>
                            <label class="switch">
                                <input type="checkbox" id="exist" rel="exist" onchange="change()">
                                <span class="slider round"></span>
                            </label>
                        </div>
                        {{--! Exist Products --}}

                        {{--! Exist Products In Store --}}
                        <div class="filter-content">
                            <span>فقط کالاهای موجود در انبار دیجی‌کالا</span>
                            <label class="switch">
                                <input type="checkbox" id="store" rel="store" onchange="change()">
                                <span class="slider round"></span>
                            </label>
                        </div>
                        {{--! Exist Products In Store --}}

                        {{--! Seller --}}
                        <div class="filter-content" role="button">
                            <span>نوع فروشنده</span>
                            <span class="brand-icon"><i class="fas fa-angle-down"></i></span>
                        </div>

                        <div class="brands-2">

                            <div class="d-flex">
                                <div class="everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="official" rel="official"
                                        onchange="change()">
                                    <label for="official">فروشنده رسمی</label>
                                </div>
                            </div>

                            <div class="d-flex">
                                <div class="everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="chosen" rel="chosen"
                                        onchange="change()">
                                    <label for="chosen">فروشنده برگزیده</label>
                                </div>
                            </div>

                            <div class="d-flex">
                                <div class="everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="digikala" rel="digikala"
                                        onchange="change()">
                                    <label for="digikala">دیجی‌کالا</label>
                                </div>
                            </div>

                            <div class="d-flex">
                                <div class="everything-right">
                                    <input type="checkbox" class="brands-checkbox" id="native" rel="native"
                                        onchange="change()">
                                    <label for="native">کسب و کارهای بومی</label>
                                </div>
                            </div>

                        </div>
                        {{--! Seller --}}

                    </div>
                </div>
                {{--! Filters --}}

                {{--! Products List --}}
                <div class="col-xl-9 col-lg-12">

                    <div class="mt-4">
                        <ul class="sort">
                            <li class="everything-center">
                                <i class="bi bi-sort-down sort-icon"></i>
                                مرتب سازی:
                            </li>
                            <li role="button" class="sort-item">جدید‌ترین</li>
                            <li role="button" class="sort-item">گران‌ترین</li>
                            <li role="button" class="sort-item">ارزان‌ترین</li>
                        </ul>
                    </div>

                    <div class="row filters">

                        @foreach ($products as $item)
                            @php
                                $discount = round(($item->price - $item->discountPrice) / abs($item->discountPrice) * 100);
                            @endphp
                            <div class="col-xxl-3 col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12 category-product-box">
                                <div>
                                    <a href="{{ route('product.single', $item->slug) }}">
                                        <img src="/{{ $item->image }}" alt="" class="best-selling-product-image">
                                        <div class="best-selling-product-title">
                                            {{ $item->title }}
                                        </div>
                                        <div class="d-flex mt-3">
                                            <div class="w-50 best-selling-product-send">
                                                <i class="bi bi-check2-square"></i>
                                                <span>موجود در انبار دیجی‌کالا</span>
                                            </div>
                                            <div class="w-50 best-selling-product-rate everything-left">
                                                <span>4.1</span>
                                                <i class="bi bi-star-fill me-2"></i>
                                            </div>
                                        </div>
                                        <div class="everything-left mt-3">
                                            <div class="w-50">
                                                <div class="amazing-product-percent">{{ $discount }} %</div>
                                            </div>
                                            <div class="w-50 text-start">
                                                <div class="everything-left mt-2 mb-2">
                                                    <span class="amazing-product-price">{{ number_format($item->discountPrice) }}</span>
                                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                                </div>
                                                <span class="amazing-product-sale"><del>{{ number_format($item->price) }}</del></span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
                {{--! Products List --}}

            </div>
        </div>
    </div>
    {{--! Products --}}
@endsection
