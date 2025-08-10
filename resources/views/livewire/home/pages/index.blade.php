@extends('livewire.home.layouts.app')

@section('content')
<div>
    <!--! Slider -->
    <div class="container-fluid top-space-1">
        <div class="row">
            <div class="col-xl-12 position-relative">

                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @foreach($slider as $item)
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}" aria-current="true" aria-label="Slide 1"></button>
                        @endforeach
                    </div>
                    <div class="carousel-inner">
                        @foreach ($slider as $key=>$item)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                <img src="/{{ $item->image }}" class="d-block w-100" alt="...">
                            </div>
                        @endforeach
                    </div>
                    <i class="fas fa-chevron-circle-right prevous-icon" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev"></i>
                    <i class="fas fa-chevron-circle-left next-icon" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next"></i>
                </div>

            </div>
        </div>
    </div>
    <!--! Slider -->

    <!--! Service -->
    {{-- <div class="container-fluid mt-4">
        <div class="container">
            <div class="row">

                <div class="service-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/jet.png" alt="" class="service-image">
                        </div>
                        <span class="text-center d-block mt-3">دیجی‌کالا جت</span>
                    </a>
                </div>

                <div class="service-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/style.png" alt="" class="service-image">
                        </div>
                        <span class="text-center d-block mt-3">دیجی استایل</span>
                    </a>
                </div>

                <div class="service-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/pay.png" alt="" class="service-image">
                        </div>
                        <span class="text-center d-block mt-3">دیجی پی</span>
                    </a>
                </div>

                <div class="service-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/mehr.png" alt="" class="service-image">
                        </div>
                        <span class="text-center d-block mt-3">دیجی‌کالا مهر</span>
                    </a>
                </div>

                <div class="service-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/school.png" alt="" class="service-image">
                        </div>
                        <span class="text-center d-block mt-3">بازگشت به مدرسه</span>
                    </a>
                </div>

                <div class="service-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/surprise.png" alt="" class="service-image">
                        </div>
                        <span class="text-center d-block mt-3">سورپرایز</span>
                    </a>
                </div>

                <div class="service-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/month.png" alt="" class="service-image">
                        </div>
                        <span class="text-center d-block mt-3">خرید سر ماه</span>
                    </a>
                </div>

                <div class="service-box">
                    <a href="#" class="service-link">
                        <div class="more-service">
                            <div class="dots"></div>
                        </div>
                        <span class="text-center d-block mt-3">بیشتر</span>
                    </a>
                </div>

            </div>
        </div>
    </div> --}}
    <!--! Service -->

    <!--! Amazing -->
    <div class="container-fluid mt-4">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 position-relative amazing-box-1">
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper">

                            <div class="swiper-slide">
                                <a href="#">
                                    <img src="{{ asset('Frontend/img/amazing-typo.svg') }}" alt="" class="amazing-typo">
                                    <img src="{{ asset('Frontend/img/box.png') }}" alt="" class="box-amazig-image">
                                    <div class="box-amazig-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></div>
                                </a>
                            </div>

                            @foreach ($offProducts as $off)
                            @php
                                $discount = round(($off->price - $off->discountPrice) / abs($off->discountPrice) * 100);
                            @endphp
                            {{-- @if ($discount >= 20) --}}
                                <div class="swiper-slide">
                                    <div class="amazing-product-box">
                                        <a href="{{ route('product.single', $off->slug) }}">
                                            <img src="/{{ $off->image }}" alt="" class="amazing-product-image">
                                            <div class="d-flex">
                                                <div class="w-50">
                                                    <div class="amazing-product-percent">{{ $discount }} %</div>
                                                </div>
                                                <div class="w-50 text-start">
                                                    <div class="everything-left">
                                                        <span class="amazing-product-price">{{ number_format($off->discountPrice) }}</span>
                                                        <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                                    </div>
                                                    <span class="amazing-product-sale"><del>{{ number_format($off->price) }}</del></span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            {{-- @endif --}}
                            @endforeach

                            <div class="swiper-slide">
                                <div class="see-all">
                                    <a href="#">
                                        <i class="bi-arrow-left-circle see-all-arrow"></i>
                                        <span class="see-all-link">مشاهده همه</span>
                                    </a>
                                </div>
                            </div>

                        </div>

                        <div class="swiper-arrow-next"><i class="fas fa-chevron-left"></i></div>
                        <div class="swiper-arrow-previous"><i class="fas fa-chevron-right"></i></div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!--! Amazing -->

    <!--! Surprise -->
    <div class="container-fluid mt-2">
        <div class="container">
            <div class="row bg-color-1">
                <div class="col-xl-6 col-12">
                    <a href="#" class="d-flex align-items-center justify-content-evenly">
                        <img src="img/fresh.png" alt="" class="surprise-image-basket">
                        <img src="img/fresh.svg" alt="" class="surprise-image-text">
                        <span class="surprise-precent-btn">تا 35% تخفیف</span>
                    </a>
                </div>
                <div class="col-xl-4">
                    <a href="#" class="position-relative surprise-link">
                        <img src="img/product-1.jpg" alt="" class="surprise-image">
                        <span class="surprise-percent">30%</span>
                    </a>
                    <a href="#" class="position-relative surprise-link">
                        <img src="img/product-1.jpg" alt="" class="surprise-image">
                        <span class="surprise-percent">30%</span>
                    </a>
                    <a href="#" class="position-relative surprise-link">
                        <img src="img/product-1.jpg" alt="" class="surprise-image">
                        <span class="surprise-percent">30%</span>
                    </a>
                    <a href="#" class="position-relative surprise-link">
                        <img src="img/product-1.jpg" alt="" class="surprise-image">
                        <span class="surprise-percent">30%</span>
                    </a>
                    <a href="#" class="position-relative surprise-link">
                        <img src="img/product-1.jpg" alt="" class="surprise-image">
                        <span class="surprise-percent">30%</span>
                    </a>
                    <a href="#" class="position-relative surprise-link">
                        <img src="img/product-1.jpg" alt="" class="surprise-image">
                        <span class="surprise-percent">30%</span>
                    </a>
                </div>
                <div class="col-xl-2">
                    <a href="#" class="surprise-more">
                        <span>بیش از 90 کالا</span>
                        <i class="bi bi-arrow-left me-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!--! Surprise -->

    <!--! Digiplus -->
    <!-- <div class="container-fluid mt-2">
       <div class="container">
          <div class="row bg-color-1">
             <div class="col-xl-6">
                <a href="#" class="d-flex align-items-center justify-content-evenly">
                   <img src="img/plus.png" alt="" class="surprise-image-basket">
                   <img src="img/plus.svg" alt="" class="surprise-image-text">
                   <span class="digiplus-precent-btn">تا 51% تخفیف</span>
                </a>
             </div>
             <div class="col-xl-4">
                <a href="#" class="position-relative">
                   <img src="img/product-2.jpg" alt="" class="surprise-image">
                   <span class="surprise-percent">30%</span>
                </a>
                <a href="#" class="position-relative">
                   <img src="img/product-2.jpg" alt="" class="surprise-image">
                   <span class="surprise-percent">30%</span>
                </a>
                <a href="#" class="position-relative">
                   <img src="img/product-2.jpg" alt="" class="surprise-image">
                   <span class="surprise-percent">30%</span>
                </a>
                <a href="#" class="position-relative">
                   <img src="img/product-2.jpg" alt="" class="surprise-image">
                   <span class="surprise-percent">30%</span>
                </a>
                <a href="#" class="position-relative">
                   <img src="img/product-2.jpg" alt="" class="surprise-image">
                   <span class="surprise-percent">30%</span>
                </a>
                <a href="#" class="position-relative">
                   <img src="img/product-2.jpg" alt="" class="surprise-image">
                   <span class="surprise-percent">30%</span>
                </a>
             </div>
             <div class="col-xl-2">
                <a href="#" class="digiplus-more">
                   بیش از 30 کالا
                   <i class="bi bi-arrow-left me-2"></i>
                </a>
             </div>
          </div>
       </div>
    </div> -->
    <!--! Digiplus -->

    <!--! Banner -->
    <div class="container-fluid">
        <div class="container">
            <div class="row">
                @foreach ($banner4 as $item)
                    <div class="col-xl-3 col-6 mt-3">
                        <a href="{{ $item->link }}"><img src="/{{ $item->image }}" alt="{{ $item->alt }}" class="img-fluid banner"></a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!--! Banner -->

    <!--! Category -->
    <div class="container-fluid mt-5">
        <div class="container">
            <div class="row">
                <h5 class="text-center text-black-digikala">دسته‌بندی‌های دیجی‌کالا</h5>

                <div class="category-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/digital.png" alt="" class="category-image">
                        </div>
                        <span class="text-center d-block mt-3">کالای دیجیتال</span>
                    </a>
                </div>

                <div class="category-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/beauty.png" alt="" class="category-image">
                        </div>
                        <span class="text-center d-block mt-3">زیبایی و سلامت</span>
                    </a>
                </div>

                <div class="category-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/digital.png" alt="" class="category-image">
                        </div>
                        <span class="text-center d-block mt-3">کالای دیجیتال</span>
                    </a>
                </div>

                <div class="category-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/beauty.png" alt="" class="category-image">
                        </div>
                        <span class="text-center d-block mt-3">زیبایی و سلامت</span>
                    </a>
                </div>

                <div class="category-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/digital.png" alt="" class="category-image">
                        </div>
                        <span class="text-center d-block mt-3">کالای دیجیتال</span>
                    </a>
                </div>

                <div class="category-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/beauty.png" alt="" class="category-image">
                        </div>
                        <span class="text-center d-block mt-3">زیبایی و سلامت</span>
                    </a>
                </div>

                <div class="category-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/digital.png" alt="" class="category-image">
                        </div>
                        <span class="text-center d-block mt-3">کالای دیجیتال</span>
                    </a>
                </div>

                <div class="category-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/beauty.png" alt="" class="category-image">
                        </div>
                        <span class="text-center d-block mt-3">زیبایی و سلامت</span>
                    </a>
                </div>

                <div class="category-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/digital.png" alt="" class="category-image">
                        </div>
                        <span class="text-center d-block mt-3">کالای دیجیتال</span>
                    </a>
                </div>

                <div class="category-box">
                    <a href="#" class="service-link">
                        <div>
                            <img src="img/beauty.png" alt="" class="category-image">
                        </div>
                        <span class="text-center d-block mt-3">زیبایی و سلامت</span>
                    </a>
                </div>

            </div>
        </div>
    </div>
    <!--! Category -->

    <!--! Banner -->
    <div class="container-fluid mt-5">
        <div class="container">
            <div class="row">
                @foreach ($banner2Top as $item)
                    <div class="col-xl-6 col-6">
                        <a href="{{ $item->link }}"><img src="/{{ $item->image }}" alt="{{ $item->alt }}" class="img-fluid banner"></a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!--! Banner -->

    <!--! Suggest -->
    <div class="container-fluid mt-5">
        <div class="container">
            <div class="row">
                <h5 class="text-center text-black-digikala">پیشنهاد دیجی‌کالا</h5>
                <div class="col-xl-12 mt-4 suggest-border">

                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper">

                            <div class="swiper-slide">

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/mobile-2.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">گوشی موبایل</span>
                                    </a>
                                </div>

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/mobile-2.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">گوشی موبایل</span>
                                    </a>
                                </div>

                            </div>

                            <div class="swiper-slide">

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/laptop-1.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">لپ‌تاپ و الترابوک</span>
                                    </a>
                                </div>

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/laptop-1.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">لپ‌تاپ و الترابوک</span>
                                    </a>
                                </div>

                            </div>

                            <div class="swiper-slide">

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/mobile-2.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">گوشی موبایل</span>
                                    </a>
                                </div>

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/mobile-2.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">گوشی موبایل</span>
                                    </a>
                                </div>

                            </div>

                            <div class="swiper-slide">

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/laptop-1.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">لپ‌تاپ و الترابوک</span>
                                    </a>
                                </div>

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/laptop-1.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">لپ‌تاپ و الترابوک</span>
                                    </a>
                                </div>

                            </div>

                            <div class="swiper-slide">

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/mobile-2.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">گوشی موبایل</span>
                                    </a>
                                </div>

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/mobile-2.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">گوشی موبایل</span>
                                    </a>
                                </div>

                            </div>

                            <div class="swiper-slide">

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/laptop-1.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">لپ‌تاپ و الترابوک</span>
                                    </a>
                                </div>

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/laptop-1.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">لپ‌تاپ و الترابوک</span>
                                    </a>
                                </div>

                            </div>

                            <div class="swiper-slide">

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/mobile-2.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">گوشی موبایل</span>
                                    </a>
                                </div>

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/mobile-2.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">گوشی موبایل</span>
                                    </a>
                                </div>

                            </div>

                            <div class="swiper-slide">

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/laptop-1.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">لپ‌تاپ و الترابوک</span>
                                    </a>
                                </div>

                                <div class="suggest-box">
                                    <a href="#" class="suggest-link">
                                        <div>
                                            <img src="img/laptop-1.jpg" alt="" class="suggest-image">
                                        </div>
                                        <span class="text-center d-block mt-3">لپ‌تاپ و الترابوک</span>
                                    </a>
                                </div>

                            </div>

                        </div>

                        <div class="swiper-arrow-next"><i class="fas fa-chevron-left"></i></div>
                        <div class="swiper-arrow-previous"><i class="fas fa-chevron-right"></i></div>

                    </div>

                </div>
            </div>
        </div>
    </div>
    <!--! Suggest -->

    <!--! Brand -->
    <div class="container-fliud mt-5">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 position-relative suggest-border">
                    <h5 class="text-center mt-4 text-black-digikala">
                        <i class="bi bi-star ms-2 star"></i>محبوب‌ترین برندها
                    </h5>

                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper">

                            <div class="swiper-slide">
                                <div class="brand-box">
                                    <a href="#"><img src="img/pril.png" alt="" class="img-fluid brand-image"></a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="brand-box">
                                    <a href="#"><img src="img/percil.png" alt="" class="img-fluid brand-image"></a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="brand-box">
                                    <a href="#"><img src="img/pril.png" alt="" class="img-fluid brand-image"></a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="brand-box">
                                    <a href="#"><img src="img/percil.png" alt="" class="img-fluid brand-image"></a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="brand-box">
                                    <a href="#"><img src="img/pril.png" alt="" class="img-fluid brand-image"></a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="brand-box">
                                    <a href="#"><img src="img/percil.png" alt="" class="img-fluid brand-image"></a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="brand-box">
                                    <a href="#"><img src="img/pril.png" alt="" class="img-fluid brand-image"></a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div style="border-left: 1px solid #e3e3e3;">
                                    <a href="#"><img src="img/percil.png" alt="" class="img-fluid brand-image"></a>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="swiper-arrow-next"><i class="fas fa-chevron-left"></i></div>
                    <div class="swiper-arrow-previous"><i class="fas fa-chevron-right"></i></div>

                </div>
            </div>
        </div>
    </div>
    <!--! Brand -->

    <!--! Banner -->
    <div class="container-fluid mt-4">
        <div class="container">
            <div class="row">
                @foreach ($banner2Bottom as $item)
                    <div class="col-xl-6 col-6">
                        <a href="{{ $item->link }}"><img src="/{{ $item->image }}" alt="{{ $item->alt }}" class="img-fluid banner"></a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!--! Banner -->

    <!--! Products -->
    <div class="container-fluid mt-4">
        <div class="container">
            <div class="row suggest-border">

                <div class="col-xl-3 product-home-parent">
                    <h6 class="text-black-digikala">گوشی موبایل</h6>
                    <div class="product-home-des">براساس بازدیدهای شما</div>
                    <div class="row">
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/mobile-2.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/mobile-2.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/mobile-2.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/mobile-2.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                    </div>
                    <a href="#" class="product-home-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></a>
                </div>

                <div class="col-xl-3 product-home-parent">
                    <h6 class="text-black-digikala">کیف و کاور گوشی</h6>
                    <div class="product-home-des">براساس بازدیدهای شما</div>
                    <div class="row">
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/cover-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/cover-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/cover-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/cover-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                    </div>
                    <a href="#" class="product-home-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></a>
                </div>

                <div class="col-xl-3 product-home-parent">
                    <h6 class="text-black-digikala">هدفون، هدست و هندزفری</h6>
                    <div class="product-home-des">براساس بازدیدهای شما</div>
                    <div class="row">
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/headphone-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/headphone-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/headphone-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/headphone-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                    </div>
                    <a href="#" class="product-home-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></a>
                </div>

                <div class="col-xl-3 product-home-parent">
                    <h6 class="text-black-digikala">ساعت هوشمند</h6>
                    <div class="product-home-des">براساس بازدیدهای شما</div>
                    <div class="row">
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/watch-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/watch-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/watch-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/watch-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                    </div>
                    <a href="#" class="product-home-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></a>
                </div>

            </div>
        </div>
    </div>
    <!--! Products -->

    <!--! Digiplus -->
    <div class="container-fluid mt-4">
        <div class="container">
            <div class="row bg-color-2">

                <div class="col-xl-4">
                    <a href="#"><img src="img/digiplus-logo.svg" alt="" class="img-fluid"></a>
                    <div class="digiplus-text">خدمات ویژه برای اعضای دیجی‌پلاس</div>
                    <a href="#" class="digiplus-link">عضویت<i class="bi bi-arrow-left me-2"></i></a>
                    <img src="img/plus-widget.png" alt="" class="img-fluid" style="margin-top: -60px;">
                </div>

                <div class="col-xl-4">
                    <div class="bg-color-3">
                        <div class="d-flex">
                            <div class="w-50">
                                <h6 class="cash-gift">
                                    <i class="fas fa-reply cash-gift-icon"></i>
                                    هدیه نقدی
                                </h6>
                            </div>
                            <div class="w-50">
                                <a href="#" class="cash-gift-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4 cash-gift-box">
                                <a href="#">
                                    <img src="img/ton-1.jpg" alt="" class="img-fluid cash-gift-iamge">
                                    <div class="cash-gift-price">
                                        700
                                        <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                        هدیه
                                    </div>
                                </a>
                            </div>

                            <div class="col-4 cash-gift-box">
                                <a href="#">
                                    <img src="img/ton-1.jpg" alt="" class="img-fluid cash-gift-iamge">
                                    <div class="cash-gift-price">
                                        700
                                        <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                        هدیه
                                    </div>
                                </a>
                            </div>

                            <div class="col-4 cash-gift-box">
                                <a href="#">
                                    <img src="img/ton-1.jpg" alt="" class="img-fluid cash-gift-iamge">
                                    <div class="cash-gift-price">
                                        700
                                        <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                        هدیه
                                    </div>
                                </a>
                            </div>

                            <div class="col-4 cash-gift-box">
                                <a href="#">
                                    <img src="img/ton-1.jpg" alt="" class="img-fluid cash-gift-iamge">
                                    <div class="cash-gift-price">
                                        700
                                        <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                        هدیه
                                    </div>
                                </a>
                            </div>

                            <div class="col-4 cash-gift-box">
                                <a href="#">
                                    <img src="img/ton-1.jpg" alt="" class="img-fluid cash-gift-iamge">
                                    <div class="cash-gift-price">
                                        700
                                        <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                        هدیه
                                    </div>
                                </a>
                            </div>

                            <div class="col-4 cash-gift-box">
                                <a href="#">
                                    <img src="img/ton-1.jpg" alt="" class="img-fluid cash-gift-iamge">
                                    <div class="cash-gift-price">
                                        700
                                        <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                        هدیه
                                    </div>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="bg-color-4">
                        <div class="d-flex">
                            <div class="w-50">
                                <h6 class="cash-gift">
                                    <i class="fa fa-rocket cash-gift-icon"></i>
                                    ارسال فوری
                                </h6>
                            </div>
                            <div class="w-50">
                                <a href="#" class="cash-gift-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4 cash-gift-box">
                                <a href="#"><img src="img/mobile-3.jpg" alt="" class="img-fluid cash-gift-iamge"></a>
                            </div>
                            <div class="col-4 cash-gift-box">
                                <a href="#"><img src="img/mobile-3.jpg" alt="" class="img-fluid cash-gift-iamge"></a>
                            </div>
                            <div class="col-4 cash-gift-box">
                                <a href="#"><img src="img/mobile-3.jpg" alt="" class="img-fluid cash-gift-iamge"></a>
                            </div>
                            <div class="col-4 cash-gift-box">
                                <a href="#"><img src="img/mobile-3.jpg" alt="" class="img-fluid cash-gift-iamge"></a>
                            </div>
                            <div class="col-4 cash-gift-box">
                                <a href="#"><img src="img/mobile-3.jpg" alt="" class="img-fluid cash-gift-iamge"></a>
                            </div>
                            <div class="col-4 cash-gift-box">
                                <a href="#"><img src="img/mobile-3.jpg" alt="" class="img-fluid cash-gift-iamge"></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--! Digiplus -->

    <!--! Digiclub -->
    <div class="container-fluid mt-4">
        <div class="container">
            <div class="row bg-color-5">

                <div class="col-xl-2 col-12">
                    <a href="#" class="digiclub-box-image">
                        <img src="img/digiclub-logo-white.svg" alt="" class="img-fluid digiclub-image">
                    </a>
                </div>

                <div class="col-xl-1"></div>

                <div class="col-xl-3 col-4">
                    <a href="#" class="digiclub-box">
                        <div class="digiclub-text">
                            <i class="bi bi-slash-circle digiclub-icon"></i>
                            گردونه شانس
                        </div>
                        <img src="img/lucky-draw.png" alt="" class="img-fluid digiclub-image-item">
                    </a>
                </div>

                <div class="col-xl-3 col-4">
                    <a href="#" class="digiclub-box">
                        <div class="digiclub-text">
                            <i class="bi bi-slash-circle digiclub-icon"></i>
                            مأموریت‌ها
                        </div>
                        <img src="img/missions.png" alt="" class="img-fluid digiclub-image-item">
                    </a>
                </div>

                <div class="col-xl-3 col-4">
                    <a href="#" class="digiclub-box">
                        <div class="digiclub-text">
                            <i class="bi bi-slash-circle digiclub-icon"></i>
                            جایزه‌ها
                        </div>
                        <img src="img/awards.png" alt="" class="img-fluid digiclub-image-item">
                    </a>
                </div>

            </div>
        </div>
    </div>
    <!--! Digiclub -->

    <!--! Products -->
    <div class="container-fluid mt-4">
        <div class="container">
            <div class="row suggest-border">

                <div class="col-xl-3 product-home-parent">
                    <h6 class="text-black-digikala">آشنایی با فنون</h6>
                    <div class="product-home-des">براساس بازدیدهای شما</div>
                    <div class="row">
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/dance-flower.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/dance-flower.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/dance-flower.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/dance-flower.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                    </div>
                    <a href="#" class="product-home-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></a>
                </div>

                <div class="col-xl-3 product-home-parent">
                    <h6 class="text-black-digikala">کفش ورزشی مردانه</h6>
                    <div class="product-home-des">براساس بازدیدهای شما</div>
                    <div class="row">
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/shoe-2.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/shoe-2.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/shoe-2.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/shoe-2.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                    </div>
                    <a href="#" class="product-home-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></a>
                </div>

                <div class="col-xl-3 product-home-parent">
                    <h6 class="text-black-digikala">لپ‌تاپ و الترابوک</h6>
                    <div class="product-home-des">براساس بازدیدهای شما</div>
                    <div class="row">
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/laptop-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/laptop-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/laptop-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/laptop-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                    </div>
                    <a href="#" class="product-home-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></a>
                </div>

                <div class="col-xl-3 product-home-parent">
                    <h6 class="text-black-digikala">ماشین</h6>
                    <div class="product-home-des">براساس بازدیدهای شما</div>
                    <div class="row">
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/car-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/car-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/car-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                        <div class="col-6 product-home-box">
                            <a href="#">
                                <img src="img/car-1.jpg" alt="" class="img-fluid product-home-image">
                            </a>
                        </div>
                    </div>
                    <a href="#" class="product-home-link">مشاهده همه<i class="fas fa-chevron-left me-2"></i></a>
                </div>

            </div>
        </div>
    </div>
    <!--! Products -->

    <!--! Best Seller -->
    <div class="container-fliud mt-5">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 position-relative suggest-border">
                    <div class="d-flex align-items-center justify-content-center position-relative">
                        <h5 class="text-center mt-4 text-black-digikala">
                            <i class="bi bi-fire ms-2 star"></i>پرفروش‌ترین‌ کالاها
                        </h5>
                        <a href="#" class="more-best-seller">
                            مشاهده همه
                        </a>
                    </div>

                    <div class="swiper mySwiper2">
                        <div class="swiper-wrapper">

                            <div class="swiper-slide">
                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/headphone-2.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>هندزفری بلوتوثی مدل inpods 12</span>
                                    </a>
                                </div>

                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/headphone-2.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>هندزفری بلوتوثی مدل inpods 12</span>
                                    </a>
                                </div>

                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/headphone-2.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>هندزفری بلوتوثی مدل inpods 12</span>
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/zaferan.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>زعفران سحرخیز</span>
                                    </a>
                                </div>

                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/zaferan.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>زعفران سحرخیز</span>
                                    </a>
                                </div>

                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/zaferan.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>زعفران سحرخیز</span>
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/headphone-2.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>هندزفری بلوتوثی مدل inpods 12</span>
                                    </a>
                                </div>

                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/headphone-2.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>هندزفری بلوتوثی مدل inpods 12</span>
                                    </a>
                                </div>

                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/headphone-2.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>هندزفری بلوتوثی مدل inpods 12</span>
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/zaferan.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>زعفران سحرخیز</span>
                                    </a>
                                </div>

                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/zaferan.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>زعفران سحرخیز</span>
                                    </a>
                                </div>

                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/zaferan.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>زعفران سحرخیز</span>
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/headphone-2.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>هندزفری بلوتوثی مدل inpods 12</span>
                                    </a>
                                </div>

                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/headphone-2.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>هندزفری بلوتوثی مدل inpods 12</span>
                                    </a>
                                </div>

                                <div class="best-seller-box">
                                    <a href="#" class="best-seller-link">
                                        <img src="img/headphone-2.jpg" alt="" class="img-fluid best-seller-image">
                                        <span>هندزفری بلوتوثی مدل inpods 12</span>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="swiper-arrow-next"><i class="fas fa-chevron-left"></i></div>
                    <div class="swiper-arrow-previous"><i class="fas fa-chevron-right"></i></div>

                </div>
            </div>
        </div>
    </div>
    <!--! Best Seller -->

    <!--! Banner -->
    <div class="container-fluid mt-4">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    @if ($bannerBottom)
                        <a href="{{ $bannerBottom->link }}">
                            <img src="/{{ $bannerBottom->image }}" alt="{{ $bannerBottom->alt }}" class="img-fluid banner" />
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!--! Banner -->

    <!--! Sale -->
    <div class="container-fliud mt-5">
        <div class="container">
            <div class="row suggest-border">

                <h5 class="text-center mt-4 text-black-digikala">
                    <i class="bi bi-percent ms-2 percent"></i>منتخب محصولات تخفیف و حراج
                </h5>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="d-flex mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-6 sale-product-box">
                    <a href="#">
                        <img src="img/bed.jpg" alt="" class="img-fluid sale-home-image">
                        <div class="everything-left mt-3">
                            <div class="w-50">
                                <div class="amazing-product-percent">20%</div>
                                <div class="d-flex mt-2">
                                    <span class="sale-home-price">77,880</span>
                                    <span class="toamn-cash-gift">توما<span class="toamn-top">ن</span></span>
                                </div>
                            </div>
                            <div class="w-50 text-start">
                                <div class="everything-left mt-2">
                                    <span class="amazing-product-price">184,000</span>
                                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                </div>
                                <span class="amazing-product-sale"><del>200,000</del></span>
                            </div>
                        </div>
                    </a>
                </div>

                <a href="#" class="sale-home-link">مشاهده بیشتر<i class="fas fa-chevron-left me-2"></i></a>

            </div>
        </div>
    </div>
    <!--! Sale -->

    <!--! Blog -->
    <div class="container-fluid mt-4">
        <div class="container">
            <div class="row">

                <div class="position-relative">
                    <h5 class="text-black-digikala">خواندنی‌ها</h5>
                    <a href="#" class="more-blog">مطالب بیشتر در دیجی‌کالا مگ</a>
                </div>

                <div class="col-xl-3 col-lg-12 col-md-12 col-12">
                    <div class="blog-border">
                        <a href="#">
                            <img src="img/compare.jpg" alt="" class="img-fluid blog-home-image">
                            <div class="blog-home-title">مقایسه‌ی آیفون ۱۴ پرو مکس با ۱۳ پرو مکس؛ بررسی تفاوت‌های احتمالی</div>
                        </a>
                    </div>
                </div>

                <div class="col-xl-3 col-12">
                    <div class="blog-border">
                        <a href="#">
                            <img src="img/compare.jpg" alt="" class="img-fluid blog-home-image">
                            <div class="blog-home-title">مقایسه‌ی آیفون ۱۴ پرو مکس با ۱۳ پرو مکس؛ بررسی تفاوت‌های احتمالی</div>
                        </a>
                    </div>
                </div>

                <div class="col-xl-3 col-12">
                    <div class="blog-border">
                        <a href="#">
                            <img src="img/compare.jpg" alt="" class="img-fluid blog-home-image">
                            <div class="blog-home-title">مقایسه‌ی آیفون ۱۴ پرو مکس با ۱۳ پرو مکس؛ بررسی تفاوت‌های احتمالی</div>
                        </a>
                    </div>
                </div>

                <div class="col-xl-3 col-12">
                    <div class="blog-border">
                        <a href="#">
                            <img src="img/compare.jpg" alt="" class="img-fluid blog-home-image">
                            <div class="blog-home-title">مقایسه‌ی آیفون ۱۴ پرو مکس با ۱۳ پرو مکس؛ بررسی تفاوت‌های احتمالی</div>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--! Blog -->

</div>
@endsection
