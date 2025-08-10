<div>

    <!--! Header -->
    <div class="header">
        <div class="top-banner">
            @php
                $bannerTop = DB::connection('mysql-settings')->table('sliders')->where('position', 'bannerTop')->first();
            @endphp
            @if ($bannerTop)
                <a href="{{ $bannerTop->link }}"><img src="/{{ $bannerTop->image }}" alt="{{ $bannerTop->alt }}" class="w-100"></a>
            @endif
        </div>

        <div class="container-fluid">
            <div class="container">

                <div class="row">

                    <div class="col-xl-1 col-12 text-center">
                        <span class="bar-home-icon"><i class="bi bi-list"></i></span>
                        <a href="{{ route('home') }}"><img src="{{ asset('Frontend/img/logo.svg') }}" alt="" class="top-logo"></a>
                        <span class="question-home-icon"><i class="bi bi-question-square"></i></span>
                    </div>

                    <div class="col-xl-5 col-9 everything-center">
                        <form class="search-bar" action="{{ route('search') }}" method="GET">
                            <button class="search-bar-button"><i class="bi bi-search search-icon"></i></button>
                            <input type="text" placeholder="جستجو" name="title" class="search-bar-input">
                        </form>
                    </div>

                    <div class="col-xl-4 col-1"></div>

                    <div class="col-xl-2 col-2 everything-left">
                        @auth
                            @if(Auth::user()->userType == 'admin')
                                <a href="{{ route('admin.home') }}" class="login w-75">
                                    <i class="bi bi-person-fill ms-2"></i>
                                    <span class="vorod">پروفایل من</span>
                                </a>
                            @elseif(Auth::user()->userType == 'user' || Auth::user()->userType == 'vendor')
                                <a href="{{ route('user.profile') }}" class="login w-75">
                                    <i class="bi bi-person-fill ms-2"></i>
                                    <span class="vorod">پروفایل من</span>
                                </a>
                            @endif
                        @endauth
                        @guest
                            <a href="{{ route('login') }}" class="login">
                                <i class="bi bi-box-arrow-in-left login-icon"></i>
                                <span class="vorod">ورود<span class="line-vorod-sabtenam">|</span><span class="sabtenam">ثبت‌نام</span></span>
                            </a>
                        @endguest
                        <span class="line-1"></span>
                        <a href="{{ route('cart') }}" class="cart"><i class="bi bi-cart"></i></a>
                    </div>

                </div>

                <div class="row">
                    <div class="col-xl-10 d-flex menu-mobile">

                        <div class="category">
                            <div role="button" class="category-button">
                                <i class="bi bi-list ms-2"></i>
                                دسته‌بندی کالاها
                            </div>
                            <ul class="dropdown-nav-menu">
                                <div class="row">
                                    <div class="w-20">

                                        @foreach($categories as $category)
                                            <li class="dropdown-menu-item">
                                                <a href="{{ route('product.category', $category->slug) }}" class="dropdown-menu-link">
                                                    <i class="{{ $category->icon }}"></i>
                                                    {{ $category->title }}
                                                </a>
                                                <span class="arrow-down-style">
                                                    <i class="bi bi-caret-down-square arrow-down"></i>
                                                </span>
                                                <div class="dropdown-parent-box">
                                                    <ul class="p-3">

                                                        @foreach (\App\Models\Admin\Products\Category::where('level', 2)->where('isActive', 1)->where('parent_id', $category->id)->get() as $item2)
                                                            <li class="dropdown-menu-child-item">
                                                                <a href="{{ route('product.category', $category->slug) }}" class="dropdown-menu-link-parent">
                                                                    <span class="line-4"></span>
                                                                    {{ $item2->title }}
                                                                    <i class="bi bi-caret-left-square arrow-down-child me-2"></i>
                                                                </a>
                                                                <ul class="dropdown-child-box">
                                                                    @foreach (\App\Models\Admin\Products\Category::where('level', 3)->where('isActive', 1)->where('parent_id', $item2->id)->get() as $item3)
                                                                        <li class="dropdown-menu-link-child-item">
                                                                            <a href="{{ route('product.category', $category->slug) }}" class="dropdown-menu-link-child-link">{{ $item3->title }}</a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            </li>
                                                        @endforeach

                                                    </ul>
                                                </div>
                                            </li>
                                        @endforeach

                                    </div>
                                </div>
                            </ul>
                        </div>

                        <span class="line-2"></span>
                        <div>
                            <ul class="nav-menu">
                                <li class="nav-menu-item">
                                    <a href="food-beverage.html" class="nav-menu-link">
                                        <i class="bi bi-basket"></i>
                                        سوپرمارکت
                                    </a>
                                </li>
                                <li class="nav-menu-item">
                                    <a href="best-selling.html" class="nav-menu-link">
                                        <i class="bi bi-fire"></i>
                                        پرفروش‌ترین‌ها
                                    </a>
                                </li>
                                <li class="nav-menu-item">
                                    <a href="promotion-center.html" class="nav-menu-link">
                                        <i class="bi bi-percent"></i>
                                        تخفیف‌ها و پیشنهادها
                                    </a>
                                </li>
                                <li class="nav-menu-item">
                                    <a href="incredible-offers.html" class="nav-menu-link">
                                        <i class="bi bi-percent"></i>
                                        شگفت‌انگیزها
                                    </a>
                                </li>
                                <!-- </ul> -->
                                <!-- </div> -->
                                <span class="line-3"></span>
                                <!-- <div> -->
                                <!-- <ul class="nav-menu"> -->
                                <li class="nav-menu-item">
                                    <a href="faq.html" class="nav-menu-link">
                                        <i class="bi bi-question-circle"></i>
                                        سوالی دارید؟
                                    </a>
                                </li>
                                <li class="nav-menu-item">
                                    <a href="#" class="nav-menu-link">
                                        <i class="bi bi-house"></i>
                                        فروشنده شوید!
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-2 col-12 city-box" style="margin-top: 10px;">
                        <div class="" role="button">
                            <i class="bi bi-geo-alt ms-3"></i>
                            <span class="city">لطفاً شهر خود را انتخاب کنید</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="back-close"></div>
    </div>
    <!--! Header -->

</div>
