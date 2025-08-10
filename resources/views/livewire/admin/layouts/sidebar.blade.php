<div class="ecaps-sidemenu-area">
    <!-- Desktop Logo -->
    <div class="ecaps-logo">
        <a href="{{ route('home') }}" target="_blank"><img class="desktop-logo" src="{{ asset('Backend/img/core-img/logo.png') }}" alt="لوگوی دسک تاپ"> <img class="small-logo" src="{{ asset('Backend/img/core-img/small-logo.png') }}" alt="آرم موبایل"></a>
    </div>

    <!-- Side Nav -->
    <div class="ecaps-sidenav" id="ecapsSideNav">
        <!-- Side Menu Area -->
        <div class="side-menu-area">
            <!-- Sidebar Menu -->

            <nav>
                <ul class="sidebar-menu" data-widget="tree">
                    {{-- @canany('dashboard') --}}
                        <li class="{{ Request::routeIs('admin.home') ? 'active' : '' }}"><a href="{{ route('admin.home') }}"><i class="zmdi zmdi-view-dashboard"></i><span>داشبورد</span></a></li>
                    {{-- @endcan --}}

                    @canany(['users'])
                        <li class="treeview {{ Request::routeIs(['admin.users', 'admin.users.trash', 'admin.users.create', 'admin.users.info', 'admin.users.permission', 'admin.users.edit', 'admin.vendors']) ? 'active' : '' }}">
                            <a href="javascript:void(0)"><i class="zmdi zmdi-accounts-alt"></i> <span>کاربران</span> <i class="fa fa-angle-left"></i></a>
                            <ul class="treeview-menu">
                                @can('users')
                                    <li><a href="{{ route('admin.users') }}" {{ Request::routeIs(['admin.users', 'admin.users.trash', 'admin.users.info', 'admin.users.permission', 'admin.users.edit']) ? "style=color:#54c6d0" : '' }}>لیست کاربران</a></li>
                                    <li><a href="{{ route('admin.vendors') }}" {{ Request::routeIs(['admin.vendors']) ? "style=color:#54c6d0" : '' }}>درخواست فروشندگی</a></li>
                                @endcan
                                @can('users-create')
                                    <li><a href="{{ route('admin.users.create') }}" {{ Request::routeIs(['admin.users.create']) ? "style=color:#54c6d0" : '' }}>افزودن کاربر</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcan

                    @canany(['permissions', 'roles'])
                        <li class="treeview {{ Request::routeIs(['admin.roles', 'admin.roles.edit', 'admin.roles.trash', 'admin.permissions', 'admin.permissions.edit', 'admin.permissions.trash']) ? 'active' : '' }}">
                            <a href="javascript:void(0)"><i class="fa fa-user-secret"></i> <span>سطوح دسترسی</span> <i class="fa fa-angle-left"></i></a>
                            <ul class="treeview-menu">
                                @can('roles')
                                    <li><a href="{{ route('admin.roles') }}" {{ Request::routeIs(['admin.roles', 'admin.roles.edit', 'admin.roles.trash']) ? "style=color:#54c6d0" : '' }}>نقش ها</a></li>
                                @endcan
                                @can('permissions')
                                    <li><a href="{{ route('admin.permissions') }}" {{ Request::routeIs(['admin.permissions', 'admin.permissions.edit']) ? "style=color:#54c6d0" : '' }}>سطح دسترسی</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcan

                    @canany(['product-categories', 'product-brands', 'product-colors', 'product-guaranties' , 'product-attributes', 'admin.products.galleries'])
                        <li class="treeview {{ Request::routeIs(['admin.products', 'admin.products.create', 'admin.products.trash', 'admin.products.edit',
                        'admin.products.categories', 'admin.products.categories.edit', 'admin.products.categories.trash', 'admin.products.categories.level2',
                        'admin.products.categories.level3', 'admin.products.categories.level2.edit', 'admin.products.categories.level3.edit',
                        'admin.products.brands', 'admin.products.brands.edit', 'admin.products.brands.trash', 'admin.products.guaranties',
                        'admin.products.guaranties.edit', 'admin.products.guaranties.trash', 'admin.products.colors', 'admin.products.colors.edit',
                        'admin.products.colors.trash', 'admin.products.attributes', 'admin.products.attributes.edit', 'admin.products.attributes.trash',
                        'admin.products.attributes.values', 'admin.products.attributes.values.edit', 'admin.products.attributes.create',
                        'admin.products.tags', 'admin.products.tags.edit', 'admin.products.prices']) ? 'active' : '' }}">

                            <a href="javascript:void(0)"><i class="fa fa-shopping-bag"></i> <span>محصولات</span> <i class="fa fa-angle-left"></i></a>
                            <ul class="treeview-menu">
                                @can('products')
                                    <li><a href="{{ route('admin.products') }}" {{ Request::routeIs(['admin.products', 'admin.products.create', 'admin.products.trash', 'admin.products.edit']) ? "style=color:#54c6d0" : '' }}>محصولات</a></li>
                                @endcan

                                @can('product-categories')
                                    <li><a href="{{ route('admin.products.categories') }}" {{ Request::routeIs(['admin.products.categories', 'admin.products.categories.edit', 'admin.products.categories.trash', 'admin.products.categories.level2', 'admin.products.categories.level3', 'admin.products.categories.level2.edit', 'admin.products.categories.level3.edit']) ? "style=color:#54c6d0" : '' }}>دسته بندی</a></li>
                                @endcan

                                @can('product-brands')
                                    <li><a href="{{ route('admin.products.brands') }}" {{ Request::routeIs(['admin.products.brands', 'admin.products.brands.edit', 'admin.products.brands.trash']) ? "style=color:#54c6d0" : '' }}>برند</a></li>
                                @endcan

                                @can('product-guaranties')
                                    <li><a href="{{ route('admin.products.guaranties') }}" {{ Request::routeIs(['admin.products.guaranties', 'admin.products.guaranties.edit', 'admin.products.guaranties.trash']) ? "style=color:#54c6d0" : '' }}>گارانتی</a></li>
                                @endcan

                                @can('product-tags')
                                    <li><a href="{{ route('admin.products.tags') }}" {{ Request::routeIs(['admin.products.tags', 'admin.products.tags.edit']) ? "style=color:#54c6d0" : '' }}>برچسب ها</a></li>
                                @endcan

                                @can('product-colors')
                                    <li><a href="{{ route('admin.products.colors') }}" {{ Request::routeIs(['admin.products.colors', 'admin.products.colors.edit', 'admin.products.colors.trash']) ? "style=color:#54c6d0" : '' }}>رنگ</a></li>
                                @endcan

                                @can('product-attributes')
                                    <li><a href="{{ route('admin.products.attributes') }}" {{ Request::routeIs(['admin.products.attributes', 'admin.products.attributes.edit', 'admin.products.attributes.trash']) ? "style=color:#54c6d0" : '' }}>ویژگی ها</a></li>
                                @endcan

                                @can('product-galleries')
                                    <li><a href="{{ route('admin.products.galleries') }}" {{ Request::routeIs(['admin.products.galleries']) ? "style=color:#54c6d0" : '' }}>گالری تصاویر محصولات</a></li>
                                @endcan

                                @can('products')
                                    <li><a href="{{ route('admin.products.prices') }}" {{ Request::routeIs(['admin.products.prices']) ? "style=color:#54c6d0" : '' }}>تنوع محصولات</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcan

                    @canany(['orders'])
                        <li class="treeview {{ Request::routeIs(['admin.order.index', 'admin.cart.index', 'admin.order.status.edit']) ? 'active' : '' }}">
                            <a href="javascript:void(0)"><i class="fa fa-user-secret"></i> <span>مدیریت سفارشات</span> <i class="fa fa-angle-left"></i></a>
                            <ul class="treeview-menu">
                                <li><a href="{{ route('admin.order.index') }}" {{ Request::routeIs(['admin.order.index', 'admin.order.status.edit']) ? "style=color:#54c6d0" : '' }}>تمام سفارشات</a></li>
                                <li><a href="{{ route('admin.cart.index') }}" {{ Request::routeIs(['admin.cart.index']) ? "style=color:#54c6d0" : '' }}>سبد خریدها</a></li>
                            </ul>
                        </li>
                    @endcan

                    @can('payments')
                        <li class="{{ Request::routeIs('admin.payments.index') ? 'active' : '' }}"><a href="{{ route('admin.payments.index') }}"><i class="zmdi zmdi-chart"></i><span>درخواست های تسویه</span></a></li>
                    @endcan

                    @can('transactions')
                        <li class="{{ Request::routeIs('admin.transaction.index') ? 'active' : '' }}"><a href="{{ route('admin.transaction.index') }}"><i class="zmdi zmdi-chart"></i><span>تراکنش های بانکی</span></a></li>
                    @endcan

                    @can('logs')
                        <li class="{{ Request::routeIs('admin.logs') ? 'active' : '' }}"><a href="{{ route('admin.logs') }}"><i class="zmdi zmdi-chart"></i><span>گزارشات سیستم</span></a></li>
                    @endcan

                    <li class="treeview {{ Request::routeIs(['admin.settings.footer.label', 'admin.settings.footer.social', 'admin.settings.footer.logo' , 'admin.settings.footer.logo.update', 'admin.settings.footer.logo.trash', 'admin.settings.footer.menu', 'admin.settings.footer.menu.update', 'admin.settings.footer.namad', 'admin.settings.footer', 'admin.settings.slider']) ? 'active' : '' }}">
                        @canany(['settings-footer'])
                            <a href="javascript:void(0)"><i class="fa fa-newspaper-o"></i> <span>تنظیمات</span> <i class="fa fa-angle-left"></i></a>
                        @endcan
                        <ul class="treeview-menu">
                            @canany(['settings-footer','settings-footer-label','settings-footer-social','settings-footer-logo-create','settings-footer-logo-edit','settings-footer-logo-delete','settings-footer-logo-trash','settings-footer-logo-restore','settings-footer-logo-forceDelete','settings-footer-menu-create','settings-footer-menu-edit','settings-footer-menu-delete','settings-footer-namad', 'admin.settings.footer'])
                                <li><a {{ Request::routeIs(['admin.settings.footer.label', 'admin.settings.footer.social', 'admin.settings.footer.logo' , 'admin.settings.footer.logo.update', 'admin.settings.footer.logo.trash', 'admin.settings.footer.menu', 'admin.settings.footer.menu.update', 'admin.settings.footer.namad', 'admin.settings.footer']) ? "style=color:#54c6d0" : '' }} href="{{ route('admin.settings.footer') }}">تنظیمات فوتر سایت</a></li>
                            @endcan

                            @canany(['settings-slider'])
                                <li><a {{ Request::routeIs(['admin.settings.slider']) ? "style=color:#54c6d0" : '' }} href="{{ route('admin.settings.slider') }}">تنظیمات صفحه اصلی</a></li>
                            @endcan
                            <li><a href="">تنظیمات فروشگاه</a></li>
                        </ul>
                    </li>
{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="fa fa-file-image-o"></i> <span>رسانه ها</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <li><a href="banners.html">بنر ها</a></li>--}}
{{--                            <li><a href="sliders.html">اسلایدر ها</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}

{{--                    <li><a href="home.html"><i class="zmdi zmdi-assignment"></i><span>صفحات</span></a></li>--}}
{{--                    <li><a href="menus.html"><i class="zmdi zmdi-menu"></i><span>منو ها</span></a></li>--}}
{{--                    <li><a href="comments.html"><i class="zmdi zmdi-comments"></i><span>نظرات</span></a></li>--}}
{{--
{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="fa fa-cube"></i> <span>فروشندگان</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <li><a href="vendors.html">لیست فروشندگان</a></li>--}}
{{--                            <li><a href="#">افزودن فروشنده</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}
{{--
{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="zmdi zmdi-file-text"></i> <span>جزییات فروشگاه</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <li><a href="#">آدرس ها</a></li>--}}
{{--                            <li><a href="#">آدرس های انبار</a></li>--}}
{{--                            <li><a href="#">زمان های ارسال</a></li>--}}
{{--                            <li><a href="#">اطلاع رسانی</a></li>--}}
{{--                            <li><a href="#">لیست عمومی</a></li>--}}
{{--                            <li><a href="#">کالاهای مورد علاقه</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}
{{--                    <li><a href="#"><i class="zmdi zmdi-rss"></i><span>خبرنامه</span></a></li>--}}
{{--                    <li><a href="#"><i class="fa fa-id-badge"></i><span>تبلیغات</span></a></li>--}}
{{--                    <li><a href="#"><i class="fa fa-credit-card"></i><span>تراکنش ها</span></a></li>--}}
{{--                    <li><a href="logs.html"><i class="zmdi zmdi-chart"></i><span>گزارشات سیستم</span></a></li>--}}
{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="zmdi zmdi-card-giftcard"></i> <span>تخفیفات</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <li><a href="#">کد های تخفیف</a></li>--}}
{{--                            <li><a href="#">کارت های هدیه</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}
{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="fa fa-first-order"></i> <span>سفارشات</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <li><a href="#">تمام سفارشات</a></li>--}}
{{--                            <li><a href="#">در انتظار</a></li>--}}
{{--                            <li><a href="#">در حال پردازش</a></li>--}}
{{--                            <li><a href="#">تکمیل شده</a></li>--}}
{{--                            <li><a href="#">مرجوعی</a></li>--}}
{{--                            <li><a href="#">لغو شده</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}
{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="zmdi zmdi-replay"></i> <span>مرجوعی ها</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <li><a href="#">جزییات مرجوعی</a></li>--}}
{{--                            <li><a href="#">دلایل مرجوعی</a></li>--}}
{{--                            <li><a href="#">مرجوعی های تائید شده</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}
{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="zmdi zmdi-notifications"></i> <span>اطلاع رسانی ها</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <li><a href="#">ایمیلی</a></li>--}}
{{--                            <li><a href="#">پیامکی</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}
{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="fa fa-ticket"></i> <span>تیکت ها</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <li><a href="#">بسته شده</a></li>--}}
{{--                            <li><a href="#">در حال بررسی</a></li>--}}
{{--                            <li><a href="#">باز</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}
{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="fa fa-calculator"></i> <span>حسابداری</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <li><a href="#">فروش ها</a></li>--}}
{{--                            <li><a href="#">تسویه حساب ها</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}
{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="fa fa-cubes"></i> <span>انبارداری</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <li><a href="#">موجودی</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}

{{--                    <li class="treeview">--}}
{{--                        <a href="javascript:void(0)"><i class="zmdi zmdi-settings"></i> <span>تنظیمات</span> <i class="fa fa-angle-left"></i></a>--}}
{{--                        <ul class="treeview-menu">--}}
{{--                            <!-- تنظیمات فوتر-برچسب ها-تنظیمات عمومی(لوگو و ...) -  -->--}}
{{--                            <li><a href="#">تنظیمات عمومی</a></li>--}}
{{--                            <!-- استان و شهر و ... -  -->--}}
{{--                            <li><a href="#">تنظیمات فروشگاه</a></li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}
{{--                    <li><a href="#"><i class="zmdi zmdi-cloud-done"></i><span>بکاپ گیری</span></a></li>--}}
                </ul>
            </nav>
        </div>
    </div>
</div>
