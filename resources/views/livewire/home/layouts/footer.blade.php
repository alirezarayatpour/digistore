<div>

    <!--! Footer -->
    <div class="container-fluid mt-5" style="border-top: 1px solid #e3e3e3;">
        <div class="container">

            <div class="row mt-5">
                <div class="col-xl-6 col-6">
                    <img src="img/digi.svg" alt="" class="img-fluid logo-footer">
                    <div class="logo-footer-text">{{ $footer->phoneLabel }}: {{ $footer->phone }} | {{ $footer->supportLabel }}</div>
                </div>
                <div class="col-xl-6 col-6">
                    <a href="#top" class="back-to-top">
                        {{ $footer->upLabel }}
                        <i class="fas fa-angle-up me-3"></i>
                    </a>
                </div>
            </div>

            <div class="row mt-5 footer-box-parent">

                @foreach ($footerLogoTop as $logoTop)
                    <div class="footer-box">
                        <a href="#" class="footer-link">
                            <div>
                                <img src="/{{ $logoTop->image }}" alt="" class="footer-image">
                            </div>
                            <span class="text-center d-block">{{ $logoTop->title }}</span>
                        </a>
                    </div>
                @endforeach

            </div>

            <div class="row mt-5">

                <div class="col-xl-3 col-6">
                    <ul class="footer-menu">
                        <li class="footer-menu-head">{{ $footer->widgetLabel1 }}</li>
                        @foreach ($menus1 as $menu1)
                            <li><a href="{{ $menu1->url }}" class="footer-menu-link">{{ $menu1->title }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-xl-3 col-6">
                    <ul class="footer-menu">
                        <li class="footer-menu-head">{{ $footer->widgetLabel2 }}</li>
                        @foreach ($menus2 as $menu2)
                            <li><a href="{{ $menu2->url }}" class="footer-menu-link">{{ $menu2->title }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-xl-3 d-xl-block d-none">
                    <ul class="footer-menu">
                        <li class="footer-menu-head">{{ $footer->widgetLabel3 }}</li>
                        @foreach ($menus3 as $menu3)
                            <li><a href="{{ $menu3->url }}" class="footer-menu-link">{{ $menu3->title }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-xl-3 col-12">
                    <div class="footer-menu-head">{{ $footer->socialLabel }}</div>
                    <ul class="footer-menu-social">
                        <li>
                            <a href="{{ $footer->socialLink1 }}" class="footer-menu-link"><i class="{{ $footer->socialIcon1 }} social-icon"></i></a>
                        </li>
                        <li>
                            <a href="{{ $footer->socialLink2 }}" class="footer-menu-link"><i class="{{ $footer->socialIcon2 }} social-icon"></i></a>
                        </li>
                        <li>
                            <a href="{{ $footer->socialLink3 }}" class="footer-menu-link"><i class="{{ $footer->socialIcon3 }} social-icon"></i></a>
                        </li>
                        <li>
                            <a href="{{ $footer->socialLink4 }}" class="footer-menu-link"><i class="{{ $footer->socialIcon4 }} social-icon"></i></a>
                        </li>
                        <li>
                            <a href="{{ $footer->socialLink5 }}" class="footer-menu-link"><i class="{{ $footer->socialIcon5 }} social-icon"></i></a>
                        </li>
                        <li>
                            <a href="{{ $footer->socialLink6 }}" class="footer-menu-link"><i class="{{ $footer->socialIcon6 }} social-icon"></i></a>
                        </li>
                    </ul>
                    <div class="footer-menu-head mt-5">{{ $footer->rssLabel }}</div>
                    <form action="" class="mt-3">
                        <input type="email" name="email" id="email" placeholder="ایمیل شما" class="input-footer"/>
                        <button class="button-footer">ثبت</button>
                    </form>
                </div>

            </div>

        </div>
    </div>

    <div class="container mt-5">
        <div class="row bg-color-6">

            <div class="col-xl-4">
                <div class="footer-box-image">
                    <img src="img/favicon.png" alt="" class="img-fluid footer-image">
                    <h5 class="footer-box-text">دانلود اپلیکیشن دیجی‌کالا</h5>
                </div>
            </div>

            <div class="col-xl-2 col-6">
                <a href="{{ $footer->linkApp1 }}" class="download-app-box">
                    <img src="{{ $footer->imageApp1 }}" alt="" class="img-fluid download-app-image">
                </a>
            </div>

            <div class="col-xl-2 col-6">
                <a href="{{ $footer->linkApp2 }}" class="download-app-box">
                    <img src="{{ $footer->imageApp2 }}" alt="" class="img-fluid download-app-image">
                </a>
            </div>

            <div class="col-xl-2 col-6">
                <a href="{{ $footer->linkApp3 }}" class="download-app-box">
                    <img src="{{ $footer->imageApp3 }}" alt="" class="img-fluid download-app-image">
                </a>
            </div>

            <div class="col-xl-2 col-6">
                <a href="{{ $footer->linkApp4 }}" class="download-app-box">
                    <img src="{{ $footer->imageApp4 }}" alt="" class="img-fluid download-app-image">
                </a>
            </div>

        </div>
    </div>

    <div class="container mt-4" style="border-top: 1px solid #e3e3e3;">
        <div class="row mt-4">
            <div class="col-xl-6">
                <h6 class="text-black-digikala">{{ $footer->aboutHeadLabel }}</h6>
                <div class="footer-des">
                    {{ $footer->aboutBodyLabel }}
                </div>
            </div>

            <div class="col-xl-6 mt-xl-0 mt-3 d-flex align-items-center justify-content-center">

                {{-- <a href="#" class="namad-box"> --}}
                    {!! $footer->enamad !!}
                {{-- </a> --}}

            </div>
        </div>
    </div>

    <div class="container mt-4" style="border-top: 1px solid #e3e3e3;">
        <div class="row mt-4">
            <div class="col-xl-12">
                <div class="product-home-des text-center">
                    {{ $footer->copyright }}
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-4" style="background: #f1f1f1;">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">

                    @foreach ($footerLogoBottom as $logoBottom)
                        <a href="#" class="footer-sugget-box">
                            <img src="/{{ $logoBottom->image }}" alt="" class="img-fluid footer-sugget-image">
                        </a>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
    <!--! Footer -->

</div>
