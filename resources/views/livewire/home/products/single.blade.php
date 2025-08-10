@extends('livewire.home.layouts.app')
@section('content')

{{--! Link --}}
<div class="container-fluid top-space-1">
    <div class="container">
       <div class="row">

          <div class="col-xl-6">
             <ul class="sort-link">
                <li><a href="index.html" class="sort-link-item">
                   دیجی‌کالا
                   <span>/</span>
                </a></li>
                <li><a href="main.html" class="sort-link-item">
                   {{ $product->level1->title }}
                   <span>/</span>
                </a></li>
                <li><a href="main.html" class="sort-link-item">
                    {{ $product->level2->title }}
                   <span>/</span>
                </a></li>
                <li><a href="category.html" class="sort-link-item">
                    {{ $product->level3->title }}
                </a></li>
             </ul>
          </div>

          <div class="col-xl-6">
             <div class="sort-link-advertisement">
                <li><a href="#" class="sort-link-item-advertisement">
                   ثبت آگهی در پیندو
                   <i class="bi bi-megaphone me-2"></i>
                </a></li>
                <li><a href="#" class="sort-link-item-advertisement">
                   فروش در دیجی‌کالا
                   <i class="bi bi-house me-2"></i>
                </a></li>
             </div>
          </div>

       </div>
    </div>
 </div>
{{--! Link --}}

 {{--! Product --}}
 <div class="container-fluid mt-5">
    <div class="container">
       <div class="row">

          <div class="col-xl-1 col-lg-1 aside-product">

             <form action="" class="add-to-favorite-form">
                <button class="add-to-favorite-btn"><i class="bi bi-heart"></i></button>
                <div class="slide-show">افزودن به علاقه‌مندی‌ها</div>
             </form>

             <form action="" class="add-to-favorite-form">
                <button class="add-to-favorite-btn"><i class="bi bi-share-fill"></i></button>
                <div class="slide-show">اشتراک‌گذاری</div>
             </form>

             <form action="" class="add-to-favorite-form">
                <button class="add-to-favorite-btn"><i class="bi bi-bell"></i></button>
                <div class="slide-show">اطلاع‌رسانی شگفت‌انگیز</div>
             </form>

             <form action="" class="add-to-favorite-form">
                <button class="add-to-favorite-btn"><i class="bi bi-graph-up"></i></button>
                <div class="slide-show">نمودار قیمت</div>
             </form>

             <form action="" class="add-to-favorite-form">
                <button class="add-to-favorite-btn"><i class="bi bi-square-half"></i></button>
                <div class="slide-show">مقایسه</div>
             </form>

             <form action="" class="add-to-favorite-form">
                <button class="add-to-favorite-btn"><i class="bi bi-list"></i></button>
                <div class="slide-show">اضافه به لیست</div>
             </form>

          </div>

          <div class="col-xl-3 col-lg-3">

             <div style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff"
                class="swiper mySwiper5">
                <div class="swiper-wrapper">

                   <div class="swiper-slide">
                      <img src="/{{ $product->image }}" alt="" class="img-fluid"/>
                   </div>

                    @foreach($images as $picture)
                        <div class="swiper-slide">
                            <img src="/{{ $picture->image }}" alt="" class="img-fluid"/>
                        </div>
                    @endforeach

                </div>
             </div>

             <div thumbsSlider="" class="swiper mySwiper4">
                <div class="swiper-wrapper">

                   <div class="swiper-slide">
                      <img src="/{{ $product->image }}" alt="" class="img-fluid"/>
                   </div>

                   @foreach($images as $picture)
                        <div class="swiper-slide">
                            <img src="/{{ $picture->image }}" alt="" class="img-fluid"/>
                        </div>
                    @endforeach

                </div>
             </div>

          </div>

          <div class="col-xl-8 col-lg-8">

             <div class="row">

                <div class="col-xl-12">
                   {{ $product->title }}
                </div>

                <div class="row mt-3">

                   <div class="col-xl-7 col-lg-7">

                      <div class="line-english-title">
                         <span class="english-title">
                            {{ $product->title }}
                         </span>
                      </div>

                      <div class="mt-4">
                         <ul class="d-flex">
                            <li class="best-selling-product-rate ms-3">
                               <i class="bi bi-star-fill ms-1"></i>
                               <span>4.6</span>
                               <span class="text-silver-digikala">(1126)</span>
                            </li>
                            <span class="sort-product-view-circle"></span>
                            <li class="sort-product-view">
                               <a href="#" class="sort-product-view-link">1128 دیدگاه</a>
                            </li>
                            <span class="sort-product-view-circle"></span>
                            <li class="sort-product-view">
                               <a href="#" class="sort-product-view-link">581 پرسش</a>
                            </li>
                         </ul>
                      </div>

                      <div class="product-suugest-people">
                         <i class="bi bi-hand-thumbs-up ms-1 like-icon"></i>
                         <span>۹۲% (۳۹۰) نفر از خریداران، این کالا را پیشنهاد کرده‌اند</span>
                         <i class="bi bi-info-circle me-1 info-icon" role="button">
                            <div class="slide-show mt-5">
                               خریداران کالا با انتخاب یکی از گزینه‌های پیشنهاد یا عدم پیشنهاد،
                               تجربه خرید خود را با کاربران به اشتراک می‌گذارند.
                            </div>
                         </i>
                      </div>

                    {{--! Form  --}}
                    <form action="{{ route('add_to_cart') }}" method="POST">
                    @csrf
                    <div class="product-variants">
                        <span>انتخاب رنگ: </span>
                        <ul>
                            @foreach ($product->colors as $color)
                                <li class="js-c-ui-variant">
                                    <label class="ui-variant-color">
                                        <span class="ui-variant-shape"
                                            style="background-color: {{ $color->value }}"></span>
                                        <input type="radio" value="{{ $color->value }}" name="color" id="variant"
                                            class="js-variant-selector" checked="">
                                        <span class="ui-variant-check"></span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    </div>



                      <div class="mt-4" style="border-bottom: 1px solid #e3e3e3;">
                         <h6>ویژگی‌ها</h6>

                        @foreach ($attributes as $attribute)
                            <div class="product-feture">
                                <i class="bi bi-circle-fill product-feture-icon"></i>
                                <span class="text-gray-digikala">
                                    @php
                                        $title = DB::connection('mysql-products')->table('attributes')->where('id', $attribute->attribute_id)->first()
                                    @endphp
                                    {{ $title->title }} :
                                </span>
                                <span class="text-black-digikala">
                                    @php
                                        $title = DB::connection('mysql-products')->table('attribute_values')->where('id', $attribute->value_id)->first()
                                    @endphp
                                    {{ $title->value }}
                                </span>
                            </div>
                        @endforeach

                      </div>

                      <div class="hamta">
                         <i class="bi bi-info-circle ms-2"></i>
                         <div>
                            هشدار سامانه همتا: در صورت انجام معامله،
                            از فروشنده کد فعالسازی را گرفته و حتما در حضور ایشان، دستگاه را از طریق
                            #7777*، برای سیمکارت خود فعالسازی نمایید. آموزش تصویری در آدرس اینترنتی
                            hmti.ir/06 امکان برگشت کالا در گروه موبایل با دلیل "انصراف از خرید" تنها در صورتی مورد قبول است
                            که پلمب کالا باز نشده باشد. تمام گوشی‌های دیجی‌کالا ضمانت رجیستری دارند. در صورت وجود مشکل رجیستری،
                            می‌توانید بعد از مهلت قانونی ۳۰ روزه، گوشی خریداری‌شده را مرجوع کنید.
                         </div>
                      </div>

                      <div class="d-flex mt-3 detali-product-page">
                         <div class="w-50 p-3">
                            <div class="text-black-digikala">ارسال رایگان</div>
                            <div class="english-title py-3">برای سفارش‌ بالای ۵۰۰ هزار تومان</div>
                         </div>
                         <div class="w-50 everything-left">
                            <img src="img/normalFreeShippingTouchPointImage.d4416515.svg" alt="">
                         </div>
                      </div>

                      <div class="d-flex mt-3 detali-product-page">
                         <a href="#" class="w-100 p-3 detali-product-page-link">
                            <div class="detali-product-page-title d-flex align-items-center justify-content-between">
                               بیمه تجهیزات دیجیتال - بیمه پارسیان
                               <i class="fas fa-angle-left"></i>
                            </div>
                            <div class="english-title mt-3 py-2">با قابلیت جبران هزینه های تعمیر و تعویض یکساله</div>
                         </a>
                      </div>

                      <div class="d-flex mt-3 detali-product-page">
                         <a href="#" class="w-100 p-3 detali-product-page-link">
                            <div class="detali-product-page-title d-flex align-items-center justify-content-between">
                               ویژه اعضای دیجی‌پلاس
                               <i class="fas fa-angle-left"></i>
                            </div>
                            <div class="english-title mt-3 py-2">ارسال رایگان</div>
                            <div class="english-title py-3">امکان ارسال فوری (شهر تهران)</div>
                         </a>
                      </div>

                   </div>

                   <div class="col-xl-5 col-lg-5 mt-xl-0 mt-3">

                      <div class="product-seller-box">

                         <div class="d-flex">
                            <div class="w-50">فروشنده</div>
                            <a href="#other-seller" class=" w-50 other-seller-link-btn">6 فروشنده دیگر</a>
                         </div>

                         <div class="show-best-seller">
                            <img src="img/favicon.png" alt="" width="24px" height="24px" class="ms-3">
                            <div>
                               <h6 class="text-black-digikala">دیجی‌کالا</h6>
                               <div class="show-best-seller-detail">
                                  <span>100%</span> رضایت از کالا | عملکرد <span>عالی</span>
                               </div>
                            </div>
                         </div>

                         <div class="show-best-seller">
                            <i class="bi bi-shield-check ms-3 me-1 shield-icon"></i>
                            <div>{{ $product->guaranties->title }}</div>
                         </div>

                         <div class="pt-3 pb-3 px-1 border-bottom">
                            <div class="d-flex align-items-center justify-content-between">
                               <div class="everything-center">
                                  <i class="bi bi-check-square ms-3 me-1 check-square-circle-icon"></i>
                                  <span class="deliverd-title">موجود در انبار دیجی‌کالا</span>
                               </div>
                               <i class="fa fa-angle-left x-circle-icon"></i>
                            </div>
                         </div>

                         <div class="show-best-seller">
                            <img src="img/club-point.svg" alt="" width="24px" height="24px" class="ms-3">
                            <div>150 امتیاز دیجی‌کلاب</div>
                            <i class="bi bi-info-circle me-1 info-club-icon" role="button">
                               <div class="slide-show mt-5">
                                  بعد از پایان مهلت مرجوعی، برای دریافت امتیاز به صفحه ماموریت‌های کلابی سر بزنید.
                               </div>
                            </i>
                         </div>

                         <div class="show-best-seller everything-left" style="border-bottom: none;">
                            <div class="d-flex">
                               <div class="amazing-product-sale ms-2"><del>54,900,000</del></div>
                               <div class="amazing-product-percent">3%</div>
                            </div>
                         </div>
                         <div class="show-best-seller everything-left" style="border-bottom: none;">
                            <span class="amazing-product-price">{{ number_format($product->price) }}</span>
                            <span class="toamn">توما<span class="toamn-top">ن</span></span>
                         </div>

                         <div>
                            <input type="hidden" name="id" value="{{ $product->id }}">
                            <input type="number" name="number" value="1" class="form-control">
                            <button class="add-to-cart mt-1">افزودن به سبد</button>
                        </form>
                         {{--! Form  --}}
                         </div>

                      </div>

                   </div>

                </div>

             </div>

       </div>

       </div>
    </div>
 </div>
 {{--! Product --}}

 {{--! Services --}}
 <div class="container-fluid mt-xl-5 mt-0">
    <div class="container">
       <div class="row">

          <div class="product-service-page">

            @foreach ($footerLogoTop as $logoTop)
                <a href="#" class="product-service-link">
                    <div>
                    <img src="/{{ $logoTop->image }}" alt="" class="footer-image">
                    </div>
                    <span class="text-center d-block me-3">{{ $logoTop->title }}</span>
                </a>
            @endforeach

          </div>

       </div>
    </div>
 </div>
 {{--! Services --}}

 {{--! Other Seller --}}
 <div class="container-fluid mt-5">
    <div class="container">
       <div class="row">
          <div class="col-xl-12 position-relative" id="other-seller">

             <div class="d-flex py-3">
                <div class="w-100">
                   <h6 class="cash-gift">
                      فروشندگان این کالا
                   </h6>
                   <span class="line-5"></span>
                </div>
             </div>

             @foreach ($productsVendor as $item)
                <div class="row other-seller-product-page">

                    <div class="col-xl-3">
                    <div class="show-best-seller">
                        <div>
                            <h6 class="text-black-digikala">{{ $item->users->name }}</h6>
                            <div class="show-best-seller-detail">
                                <span>100%</span> رضایت از کالا | عملکرد <span>عالی</span>
                            </div>
                        </div>
                    </div>
                    </div>

                    <div class="col-xl-3">
                    <div class="product-send-page pt-3 everything-right">
                        <i class="bi bi-truck"></i>
                        <span>ارسال دیجی‌کالا</span>
                    </div>
                    </div>

                    <div class="col-xl-3">
                    <div class="show-best-seller">
                        <i class="bi bi-shield-check ms-3 me-1 shield-icon"></i>
                        <div>{{ $item->guaranties->title }}</div>
                    </div>
                    </div>

                    <div class="col-xl-2">
                    <div class="everything-left pt-3">
                        <span class="amazing-product-price">{{ number_format($item->price) }}</span>
                        <span class="toamn">توما<span class="toamn-top">ن</span></span>
                    </div>
                    </div>

                    <div class="col-xl-1">
                        <form action="{{ route('add_to_cart_price') }}" method="POST" class="pt-2">
                            @csrf
                            <input type="hidden" name="id" value="{{ $item->id }}">
                            <input type="hidden" name="vendor_id" value="{{ $item->users->id }}">
                            <button class="add-to-cart">افزودن به سبد</button>
                        </form>
                    </div>

                </div>
             @endforeach


          </div>
       </div>
    </div>
 </div>
 {{--! Other Seller --}}

 {{--! Similar Products --}}
 <div class="container-fluid mt-5">
    <div class="container">
       <div class="row">
          <div class="col-xl-12 position-relative suggest-border">

             <div class="d-flex p-3">
                <div>
                   <h6 class="cash-gift">
                      کالاهای مشابه
                   </h6>
                   <span class="line-5"></span>
                </div>
             </div>

             <div class="swiper mySwiper">
                <div class="swiper-wrapper">

                   <div class="swiper-slide">
                      <div class="fashion-product-box-2">
                         <a href="#">
                            <img src="img/SpecialSell.svg" alt="" class="pb-2">
                            <img src="img/mobile-3.jpg" alt="" class="amazing-product-image">
                            <div class="best-selling-product-title">
                               گوشی موبایل سامسونگ مدل Galaxy A13 SM-A137F/DS
                            </div>
                            <div class="inventory mt-2">
                               <span>تنها 3 عدد در انبار باقی مانده</span>
                            </div>
                            <div class="d-flex mt-3">
                               <div class="w-50">
                                  <div class="amazing-product-percent">6%</div>
                               </div>
                               <div class="w-50 text-start">
                                  <div class="everything-left">
                                     <span class="amazing-product-price">4,189,000</span>
                                     <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                  </div>
                                  <span class="amazing-product-sale"><del>4,449,000</del></span>
                               </div>
                            </div>
                         </a>
                      </div>
                   </div>

                   <div class="swiper-slide">
                      <div class="fashion-product-box-2">
                         <a href="#">
                            <img src="img/SpecialSell.svg" alt="" class="pb-2">
                            <img src="img/mobile-3.jpg" alt="" class="amazing-product-image">
                            <div class="best-selling-product-title">
                               گوشی موبایل سامسونگ مدل Galaxy A13 SM-A137F/DS
                            </div>
                            <div class="best-selling-product-send mt-2">
                               <i class="bi bi-check2-square"></i>
                               <span>موجود در انبار دیجی‌کالا</span>
                            </div>
                            <div class="d-flex mt-3">
                               <div class="w-50">
                                  <div class="amazing-product-percent">6%</div>
                               </div>
                               <div class="w-50 text-start">
                                  <div class="everything-left">
                                     <span class="amazing-product-price">4,189,000</span>
                                     <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                  </div>
                                  <span class="amazing-product-sale"><del>4,449,000</del></span>
                               </div>
                            </div>
                         </a>
                      </div>
                   </div>

                   <div class="swiper-slide">
                      <div class="fashion-product-box-2">
                         <a href="#">
                            <img src="img/SpecialSell.svg" alt="" class="pb-2">
                            <img src="img/mobile-3.jpg" alt="" class="amazing-product-image">
                            <div class="best-selling-product-title">
                               گوشی موبایل سامسونگ مدل Galaxy A13 SM-A137F/DS
                            </div>
                            <div class="inventory mt-2">
                               <span>تنها 3 عدد در انبار باقی مانده</span>
                            </div>
                            <div class="d-flex mt-3">
                               <div class="w-50">
                                  <div class="amazing-product-percent">6%</div>
                               </div>
                               <div class="w-50 text-start">
                                  <div class="everything-left">
                                     <span class="amazing-product-price">4,189,000</span>
                                     <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                  </div>
                                  <span class="amazing-product-sale"><del>4,449,000</del></span>
                               </div>
                            </div>
                         </a>
                      </div>
                   </div>

                   <div class="swiper-slide">
                      <div class="fashion-product-box-2">
                         <a href="#">
                            <img src="img/SpecialSell.svg" alt="" class="pb-2">
                            <img src="img/mobile-3.jpg" alt="" class="amazing-product-image">
                            <div class="best-selling-product-title">
                               گوشی موبایل سامسونگ مدل Galaxy A13 SM-A137F/DS
                            </div>
                            <div class="best-selling-product-send mt-2">
                               <i class="bi bi-check2-square"></i>
                               <span>موجود در انبار دیجی‌کالا</span>
                            </div>
                            <div class="d-flex mt-3">
                               <div class="w-50">
                                  <div class="amazing-product-percent">6%</div>
                               </div>
                               <div class="w-50 text-start">
                                  <div class="everything-left">
                                     <span class="amazing-product-price">4,189,000</span>
                                     <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                  </div>
                                  <span class="amazing-product-sale"><del>4,449,000</del></span>
                               </div>
                            </div>
                         </a>
                      </div>
                   </div>

                   <div class="swiper-slide">
                      <div class="fashion-product-box-2">
                         <a href="#">
                            <img src="img/SpecialSell.svg" alt="" class="pb-2">
                            <img src="img/mobile-3.jpg" alt="" class="amazing-product-image">
                            <div class="best-selling-product-title">
                               گوشی موبایل سامسونگ مدل Galaxy A13 SM-A137F/DS
                            </div>
                            <div class="inventory mt-2">
                               <span>تنها 3 عدد در انبار باقی مانده</span>
                            </div>
                            <div class="d-flex mt-3">
                               <div class="w-50">
                                  <div class="amazing-product-percent">6%</div>
                               </div>
                               <div class="w-50 text-start">
                                  <div class="everything-left">
                                     <span class="amazing-product-price">4,189,000</span>
                                     <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                  </div>
                                  <span class="amazing-product-sale"><del>4,449,000</del></span>
                               </div>
                            </div>
                         </a>
                      </div>
                   </div>

                   <div class="swiper-slide">
                      <div class="fashion-product-box-2">
                         <a href="#">
                            <img src="img/SpecialSell.svg" alt="" class="pb-2">
                            <img src="img/mobile-3.jpg" alt="" class="amazing-product-image">
                            <div class="best-selling-product-title">
                               گوشی موبایل سامسونگ مدل Galaxy A13 SM-A137F/DS
                            </div>
                            <div class="best-selling-product-send mt-2">
                               <i class="bi bi-check2-square"></i>
                               <span>موجود در انبار دیجی‌کالا</span>
                            </div>
                            <div class="d-flex mt-3">
                               <div class="w-50">
                                  <div class="amazing-product-percent">6%</div>
                               </div>
                               <div class="w-50 text-start">
                                  <div class="everything-left">
                                     <span class="amazing-product-price">4,189,000</span>
                                     <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                  </div>
                                  <span class="amazing-product-sale"><del>4,449,000</del></span>
                               </div>
                            </div>
                         </a>
                      </div>
                   </div>

                   <div class="swiper-slide">
                      <div class="fashion-product-box-2">
                         <a href="#">
                            <img src="img/SpecialSell.svg" alt="" class="pb-2">
                            <img src="img/mobile-3.jpg" alt="" class="amazing-product-image">
                            <div class="best-selling-product-title">
                               گوشی موبایل سامسونگ مدل Galaxy A13 SM-A137F/DS
                            </div>
                            <div class="inventory mt-2">
                               <span>تنها 3 عدد در انبار باقی مانده</span>
                            </div>
                            <div class="d-flex mt-3">
                               <div class="w-50">
                                  <div class="amazing-product-percent">6%</div>
                               </div>
                               <div class="w-50 text-start">
                                  <div class="everything-left">
                                     <span class="amazing-product-price">4,189,000</span>
                                     <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                  </div>
                                  <span class="amazing-product-sale"><del>4,449,000</del></span>
                               </div>
                            </div>
                         </a>
                      </div>
                   </div>

                   <div class="swiper-slide">
                      <div class="fashion-product-box-2">
                         <a href="#">
                            <img src="img/SpecialSell.svg" alt="" class="pb-2">
                            <img src="img/mobile-3.jpg" alt="" class="amazing-product-image">
                            <div class="best-selling-product-title">
                               گوشی موبایل سامسونگ مدل Galaxy A13 SM-A137F/DS
                            </div>
                            <div class="best-selling-product-send mt-2">
                               <i class="bi bi-check2-square"></i>
                               <span>موجود در انبار دیجی‌کالا</span>
                            </div>
                            <div class="d-flex mt-3">
                               <div class="w-50">
                                  <div class="amazing-product-percent">6%</div>
                               </div>
                               <div class="w-50 text-start">
                                  <div class="everything-left">
                                     <span class="amazing-product-price">4,189,000</span>
                                     <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                  </div>
                                  <span class="amazing-product-sale"><del>4,449,000</del></span>
                               </div>
                            </div>
                         </a>
                      </div>
                   </div>

                   <div class="swiper-slide">
                      <div class="fashion-product-box-2">
                         <a href="#">
                            <img src="img/SpecialSell.svg" alt="" class="pb-2">
                            <img src="img/mobile-3.jpg" alt="" class="amazing-product-image">
                            <div class="best-selling-product-title">
                               گوشی موبایل سامسونگ مدل Galaxy A13 SM-A137F/DS
                            </div>
                            <div class="inventory mt-2">
                               <span>تنها 3 عدد در انبار باقی مانده</span>
                            </div>
                            <div class="d-flex mt-3">
                               <div class="w-50">
                                  <div class="amazing-product-percent">6%</div>
                               </div>
                               <div class="w-50 text-start">
                                  <div class="everything-left">
                                     <span class="amazing-product-price">4,189,000</span>
                                     <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                  </div>
                                  <span class="amazing-product-sale"><del>4,449,000</del></span>
                               </div>
                            </div>
                         </a>
                      </div>
                   </div>

                   <div class="swiper-slide">
                      <div class="fashion-product-box-2">
                         <a href="#">
                            <img src="img/SpecialSell.svg" alt="" class="pb-2">
                            <img src="img/mobile-3.jpg" alt="" class="amazing-product-image">
                            <div class="best-selling-product-title">
                               گوشی موبایل سامسونگ مدل Galaxy A13 SM-A137F/DS
                            </div>
                            <div class="best-selling-product-send mt-2">
                               <i class="bi bi-check2-square"></i>
                               <span>موجود در انبار دیجی‌کالا</span>
                            </div>
                            <div class="d-flex mt-3">
                               <div class="w-50">
                                  <div class="amazing-product-percent">6%</div>
                               </div>
                               <div class="w-50 text-start">
                                  <div class="everything-left">
                                     <span class="amazing-product-price">4,189,000</span>
                                     <span class="toamn">توما<span class="toamn-top">ن</span></span>
                                  </div>
                                  <span class="amazing-product-sale"><del>4,449,000</del></span>
                               </div>
                            </div>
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
 {{--! Similar Products --}}

 {{--! Sort --}}
 <div class="container-fluid mt-4">
    <div class="container">
       <div class="row">
          <div class="col-xl-12">

             <div class="sort-introduction">
                <li>
                   <a href="#introduction" class="sort-introduction-item active">معرفی</a>
                   <div class="sort-introduction-item-active"></div>
                </li>
                <li>
                   <a href="#expert-check" class="sort-introduction-item">بررسی تخصصی</a>
                </li>
                <li>
                   <a href="#specifications" class="sort-introduction-item">مشخصات</a>
                </li>
                <li>
                   <a href="#opinions" class="sort-introduction-item">دیدگاه‌ها</a>
                </li>
                <li>
                   <a href="#questions" class="sort-introduction-item">پرسش‌ها</a>
                </li>
             </div>

          </div>
       </div>
    </div>
 </div>
 {{--! Sort --}}

 {{--! Content --}}
 <div class="container-fluid mt-4">
    <div class="container">
       <div class="row">

          <div class="col-xl-9">

             {{--! معرفی --}}
             <div id="introduction">

                <div class="d-flex py-3">
                   <div>
                      <h6 class="cash-gift">
                         معرفی
                      </h6>
                      <span class="line-5"></span>
                   </div>
                </div>

                <div class="introduction-text">
                   {!! $product->body !!}
                </div>

                <div role="button" class="show-more-desc">بیشتر</div>

             </div>

             <div class="line-6"></div>

             {{--! بررسی تخصصی --}}
             <div id="expert-check">

                <div class="d-flex py-3">
                   <div>
                      <h6 class="cash-gift">
                         بررسی تخصصی
                      </h6>
                      <span class="line-5"></span>
                   </div>
                </div>

                <div class="expert-check-text">
                    {!! $product->description !!}
                </div>

                <div role="button" class="show-more-desc">بیشتر</div>

             </div>

             <div class="line-6"></div>

             {{--! مشخصات --}}
             <div id="specifications">

                <div class="d-flex py-3">
                   <div>
                      <h6 class="cash-gift">
                         مشخصات
                      </h6>
                      <span class="line-5"></span>
                   </div>
                </div>

                <div class="specifications-text">

                   <div class="row">
                      <div class="col-xl-3 text-black-digikala">مشخصات</div>

                      <div class="col-xl-9">
                         <table class="specifications-table">

                            @foreach ($attributes as $attribute)
                                <tr>
                                <td class="text-gray-digikala">
                                        @php
                                            $title = DB::connection('mysql-products')->table('attributes')->where('id', $attribute->attribute_id)->first()
                                        @endphp
                                        {{ $title->title }}
                                </td>
                                <td class="text-black-digikala">
                                        @php
                                            $title = DB::connection('mysql-products')->table('attribute_values')->where('id', $attribute->value_id)->first()
                                        @endphp
                                        {{ $title->value }}
                                </td>
                                </tr>
                            @endforeach

                         </table>
                      </div>

                   </div>

                </div>

                <div role="button" class="show-more-desc">بیشتر</div>

             </div>

             <div class="line-6"></div>

             {{--! دیدگاه --}}
             <div id="opinions">

                <div class="d-flex py-3">
                   <div>
                      <h6 class="cash-gift">
                         امتیاز و دیدگاه کاربران
                      </h6>
                      <span class="line-5"></span>
                   </div>
                </div>

                <div class="row">

                   <div class="col-xl-3">

                      <div class="mt-3">

                         <div>
                            <span class="average-rate">4.6 </span><span class="all-rate">از 5</span>
                         </div>

                         <div class="mt-3">
                            <span>
                               <i class="bi bi-star-fill checked"></i>
                               <i class="bi bi-star-fill checked"></i>
                               <i class="bi bi-star-fill checked"></i>
                               <i class="bi bi-star-fill checked"></i>
                               <i class="bi bi-star checked"></i>
                            </span>
                            <span class="text-silver-digikala" style="font-size: 11px;">از مجموع 1.128 دیدگاه</span>
                         </div>

                         <div class="mt-3">

                            <div class="mt-2">
                               <div class="all-rate">کیفیت ساخت</div>
                               <div class="d-flex mt-2">
                                  <div class="rate-progress">
                                     <div class="rate-progress-bar" role="progressbar" style="width: 90%;"></div>
                                  </div>
                                  <span class="all-rate me-2">4.7</span>
                               </div>
                            </div>

                            <div class="mt-2">
                               <div class="all-rate">ارزش خرید نسبت به قیمت</div>
                               <div class="d-flex mt-2">
                                  <div class="rate-progress">
                                     <div class="rate-progress-bar" role="progressbar" style="width: 85%;"></div>
                                  </div>
                                  <span class="all-rate me-2">4.6</span>
                               </div>
                            </div>

                            <div class="mt-2">
                               <div class="all-rate">نوآوری</div>
                               <div class="d-flex mt-2">
                                  <div class="rate-progress">
                                     <div class="rate-progress-bar" role="progressbar" style="width: 90%;"></div>
                                  </div>
                                  <span class="all-rate me-2">4.7</span>
                               </div>
                            </div>

                            <div class="mt-2">
                               <div class="all-rate">امکانات و قابلیت‌ها</div>
                               <div class="d-flex mt-2">
                                  <div class="rate-progress">
                                     <div class="rate-progress-bar" role="progressbar" style="width: 90%;"></div>
                                  </div>
                                  <span class="all-rate me-2">4.7</span>
                               </div>
                            </div>

                            <div class="mt-2">
                               <div class="all-rate">سهولت استفاده</div>
                               <div class="d-flex mt-2">
                                  <div class="rate-progress">
                                     <div class="rate-progress-bar" role="progressbar" style="width: 90%;"></div>
                                  </div>
                                  <span class="all-rate me-2">4.7</span>
                               </div>
                            </div>

                            <div class="mt-2">
                               <div class="all-rate">طراحی و ظاهر</div>
                               <div class="d-flex mt-2">
                                  <div class="rate-progress">
                                     <div class="rate-progress-bar" role="progressbar" style="width: 90%;"></div>
                                  </div>
                                  <span class="all-rate me-2">4.7</span>
                               </div>
                            </div>

                         </div>

                         <div class="mt-4">
                            <div class="english-title">
                               شما هم درباره این کالا دیدگاه ثبت کنید
                            </div>
                            <button class="mt-4 add-to-cart-list" data-bs-toggle="modal" data-bs-target="#exampleModal1">
                               ثبت دیدگاه
                            </button>
                         </div>

                      </div>

                   </div>

                   <div class="col-xl-9">

                      <div class="opinions-text">

                         <div class="mt-4">
                            <ul class="sort">
                               <li class="everything-center">
                                  <i class="bi bi-sort-down sort-icon"></i>
                                  مرتب سازی براساس :
                               </li>

                               <li role="button" class="sort-item active">جدید‌ترین</li>
                               <li role="button" class="sort-item">مفیدترین</li>
                               <li role="button" class="sort-item">دیدگاه خریداران</li>
                            </ul>
                         </div>

                         <div>

                            <div class="mt-4" style="border-bottom: 1px solid #e3e3e3;">
                               <ul class="d-flex">
                                  <li class="best-selling-product-rate ms-1">
                                     <span class="rate-box-5">5.0</span>
                                  </li>
                                  <li class="sort-product-view text-silver-digikala">
                                     18 شهریور 1401
                                  </li>
                                  <span class="sort-product-view-circle"></span>
                                  <li class="sort-product-view text-silver-digikala">
                                     کاربر دیجی‌کالا
                                  </li>
                               </ul>
                            </div>

                            <div class="view-text" style="border-bottom: 1px solid #e3e3e3;">
                               عالیه واقعا زیباست
                            </div>

                            <div class="d-flex p-3 text-gray-digikala">
                               <div class="w-75 everything-left">
                                  <span class="english-title text-gray-digikala">آیا این دیدگاه مفید بود؟</span>
                               </div>
                               <div class="w-25 everything-left">
                                  <span class="ms-3">
                                     <span>0</span>
                                     <i class="bi bi-hand-thumbs-up" role="button"></i>
                                  </span>
                                  <span>
                                     <span>0</span>
                                     <i class="bi bi-hand-thumbs-down" role="button"></i>
                                  </span>
                               </div>
                            </div>

                         </div>

                         <hr>

                         <div>

                            <div class="mt-4" style="border-bottom: 1px solid #e3e3e3;">
                               <ul class="d-flex">
                                  <li class="best-selling-product-rate ms-1">
                                     <span class="rate-box-1">1.0</span>
                                  </li>
                                  <li class="sort-product-view text-silver-digikala">
                                     18 شهریور 1401
                                  </li>
                                  <span class="sort-product-view-circle"></span>
                                  <li class="sort-product-view text-silver-digikala">
                                     کاربر دیجی‌کالا
                                  </li>
                               </ul>
                            </div>

                            <div class="view-text" style="border-bottom: 1px solid #e3e3e3;">
                               جعبه باز شده بود
                            </div>

                            <div class="d-flex p-3 text-gray-digikala">
                               <div class="w-75 everything-left">
                                  <span class="english-title text-gray-digikala">آیا این دیدگاه مفید بود؟</span>
                               </div>
                               <div class="w-25 everything-left">
                                  <span class="ms-3">
                                     <span>0</span>
                                     <i class="bi bi-hand-thumbs-up" role="button"></i>
                                  </span>
                                  <span>
                                     <span>0</span>
                                     <i class="bi bi-hand-thumbs-down" role="button"></i>
                                  </span>
                               </div>
                            </div>

                         </div>

                         <hr>

                         <div>

                            <div class="mt-4" style="border-bottom: 1px solid #e3e3e3;">
                               <ul class="d-flex">
                                  <li class="best-selling-product-rate ms-1">
                                     <span class="rate-box-5">5.0</span>
                                  </li>
                                  <li class="sort-product-view text-silver-digikala">
                                     18 شهریور 1401
                                  </li>
                                  <span class="sort-product-view-circle"></span>
                                  <li class="sort-product-view text-silver-digikala">
                                     کاربر دیجی‌کالا
                                  </li>
                               </ul>
                            </div>

                            <div class="view-text" style="border-bottom: 1px solid #e3e3e3;">
                               عالیه واقعا زیباست
                            </div>

                            <div class="d-flex p-3 text-gray-digikala">
                               <div class="w-75 everything-left">
                                  <span class="english-title text-gray-digikala">آیا این دیدگاه مفید بود؟</span>
                               </div>
                               <div class="w-25 everything-left">
                                  <span class="ms-3">
                                     <span>0</span>
                                     <i class="bi bi-hand-thumbs-up" role="button"></i>
                                  </span>
                                  <span>
                                     <span>0</span>
                                     <i class="bi bi-hand-thumbs-down" role="button"></i>
                                  </span>
                               </div>
                            </div>

                         </div>

                         <hr>

                      </div>

                      <div role="button" class="show-more-desc">بیشتر</div>

                   </div>

                </div>

             </div>

             <div class="line-6"></div>

             {{--! پرسش‌ها --}}
             <div id="questions">

                <div class="d-flex py-3">
                   <div>
                      <h6 class="cash-gift">
                         پرسش‌ها
                      </h6>
                      <span class="line-5"></span>
                   </div>
                </div>

                <div class="row">

                   <div class="col-xl-3">

                      <div class="mt-3">

                         <div class="mt-4">
                            <div class="english-title">
                               شما هم درباره این کالا پرسش ثبت کنید
                            </div>
                            <button class="mt-4 add-to-cart-list" data-bs-toggle="modal" data-bs-target="#exampleModal2">
                               ثبت پرسش
                            </button>
                         </div>

                      </div>

                   </div>



                   <div class="col-xl-9">

                      <div class="questions-text">

                         <div class="mt-4">
                            <ul class="sort">
                               <li class="everything-center">
                                  <i class="bi bi-sort-down sort-icon"></i>
                                  مرتب سازی براساس :
                               </li>

                               <li role="button" class="sort-item active">جدید‌ترین</li>
                               <li role="button" class="sort-item">مفیدترین</li>
                            </ul>
                         </div>

                         <div>

                            <div class="mt-4" style="border-bottom: 1px solid #e3e3e3;">

                               <div class="everything-right">
                                  <span><i class="bi bi-question-square question-square-icon"></i></span>
                                  <span class="view-text">آیا آپدیت رو به راحتی دریافت میکنه؟</span>
                               </div>

                               <div class="everything-right pb-4">
                                  <span class="ms-2 reply">پاسخ</span>
                                  <span class="reply-text">بله خوبی اپل اینه که همیشه اپدیت داره حتی برای ای او اس های قدیمی</span>
                               </div>

                            </div>

                            <div class="pt-4 pb-2 everything-right">
                               <button class="reply-btn" data-bs-toggle="modal" data-bs-target="#exampleModal3">ثبت پاسخ<i class="fas fa-angle-left me-2"></i></button>
                            </div>

                         </div>
                         <hr>

                         <div>

                            <div class="mt-4" style="border-bottom: 1px solid #e3e3e3;">

                               <div class="everything-right">
                                  <span><i class="bi bi-question-square question-square-icon"></i></span>
                                  <span class="view-text">سلام رنگ سفیدفروشنده آواژنگ نات اکتیوه؟؟؟</span>
                               </div>

                            </div>

                            <div class="pt-4 pb-2 everything-right">
                               <button class="reply-btn" data-bs-toggle="modal" data-bs-target="#exampleModal3">ثبت پاسخ<i class="fas fa-angle-left me-2"></i></button>
                            </div>

                         </div>
                         <hr>

                      </div>

                      <div role="button" class="show-more-desc">بیشتر</div>

                   </div>

                </div>

             </div>

          </div>

          <div class="col-xl-3">

             <div class="product-seller-box" style="position: -webkit-sticky; position: sticky; top: 200px;">

                <div class="d-flex">
                   <div class="w-50">فروشنده</div>
                   <a href="#other-seller" class=" w-50 other-seller-link-btn">6 فروشنده دیگر</a>
                </div>

                <div class="show-best-seller">
                   <img src="img/favicon.png" alt="" width="24px" height="24px" class="ms-3">
                   <div>
                      <h6 class="text-black-digikala">دیجی‌کالا</h6>
                      <div class="show-best-seller-detail">
                         <span>100%</span> رضایت از کالا | عملکرد <span>عالی</span>
                      </div>
                   </div>
                </div>

                <div class="show-best-seller">
                   <i class="bi bi-shield-check ms-3 me-1 shield-icon"></i>
                   <div>گارانتی ۱۸ ماهه آرکا تجارت بیستون</div>
                </div>

                <div class="pt-3 pb-3 px-1 border-bottom">
                   <div class="d-flex align-items-center justify-content-between">
                      <div class="everything-center">
                         <i class="bi bi-check-square ms-3 me-1 check-square-circle-icon"></i>
                         <span class="deliverd-title">موجود در انبار دیجی‌کالا</span>
                      </div>
                      <i class="fa fa-angle-left x-circle-icon"></i>
                   </div>
                </div>

                <div class="show-best-seller">
                   <img src="img/club-point.svg" alt="" width="24px" height="24px" class="ms-3">
                   <div>150 امتیاز دیجی‌کلاب</div>
                   <i class="bi bi-info-circle me-1 info-club-icon" role="button">
                      <div class="slide-show mt-5">
                         بعد از پایان مهلت مرجوعی، برای دریافت امتیاز به صفحه ماموریت‌های کلابی سر بزنید.
                      </div>
                   </i>
                </div>

                <div class="show-best-seller everything-left" style="border-bottom: none;">
                   <div class="d-flex">
                      <div class="amazing-product-sale ms-2"><del>54,900,000</del></div>
                      <div class="amazing-product-percent">3%</div>
                   </div>
                </div>
                <div class="show-best-seller everything-left" style="border-bottom: none;">
                   <span class="amazing-product-price">52,989,000</span>
                   <span class="toamn">توما<span class="toamn-top">ن</span></span>
                </div>

                <div>
                   <form action="">
                      <button class="add-to-cart">افزودن به سبد</button>
                   </form>
                </div>

             </div>

          </div>

       </div>
    </div>
 </div>
 {{--! Content --}}
<script>
    let seeMoreDesc = document.querySelectorAll('.show-more-desc');
      seeMoreDesc.forEach(function(item) {
         item.addEventListener('click', function() {
            let parent = this.previousElementSibling;

            if(parent.classList.contains('active-height')){
            parent.classList.add('active-height');
            item.textContent = 'بیشتر';
         } else {
            parent.classList.remove('active-height');
            item.textContent = 'بستن';
         }
         parent.classList.toggle('active-height');
         });
      });


</script>
@endsection
