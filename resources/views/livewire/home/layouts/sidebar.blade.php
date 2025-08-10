<div class="col-xl-3">

    <div class="profile-border">

        <div class="user-info">
            <div class="d-flex position-relative">
                <i class="bi bi-person-circle person-circle-icon"></i>
                <div class="d-flex flex-column">
                    <div>{{ $user->name }}</div>
                    <div class="user-phone">{{ $user->mobile }}</div>
                </div>
                <a href="#" class="edit-profile-icon-link"><i class="bi bi-pencil"></i></a>
            </div>

            <div class="d-flex mt-4">
                <div class="w-50">
                    <div class="wallet">کیف پول</div>
                </div>
                <div class="w-50 everything-left">
                    <span class="amazing-product-price">{{ number_format($financial) }}</span>
                    <span class="toamn">توما<span class="toamn-top">ن</span></span>
                </div>
            </div>

            <div class="d-flex mt-4">
                <div class="w-50">
                    <div class="wallet">دیجی‌کلاب</div>
                </div>
                <div class="w-50 everything-left">
                    <span class="amazing-product-price">20</span>
                    <span class="toamn">امتیاز</span>
                </div>
            </div>
        </div>

        <br>

        {{-- ! Sidebar  --}}
        <div class="">

            <li><a href="{{ route('user.profile') }}"
                    class="profile-items {{ Request::routeIs('user.profile') ? 'active' : '' }}">
                    <i class="bi bi-house ms-3 me-3"></i>
                    خلاصه فعالیت‌ها
                </a></li>

            <li><a href="orders.html" class="profile-items">
                    <i class="bi bi-bag ms-3 me-3"></i>
                    سفارش‌ها
                </a></li>

            <li><a href="lists.html" class="profile-items">
                    <i class="bi bi-heart ms-3 me-3"></i>
                    لیست‌های من
                </a></li>

            <li><a href="{{ route('user.address') }}"
                    class="profile-items {{ Request::routeIs('user.address') ? 'active' : '' }}">
                    <i class="bi bi-signpost-2 ms-3 me-3"></i>
                    آدرس‌ها
                </a></li>

            <li><a href="personal-info.html" class="profile-items">
                    <i class="bi bi-person ms-3 me-3"></i>
                    اطلاعات حساب کاربری
                </a></li>

            <li>
                @if ($user->userType != 'vendor')
                    <form action="{{ route('vendor.request', $user->id) }}" method="POST" class="profile-items"
                        style="cursor: pointer">
                        @csrf
                        <i class="bi bi-person ms-3 me-3"></i>
                        <button type="submit" class="profile-items-2">درخواست فروشندگی</button>
                    </form>
                @else
                    <a href="{{ route('vendor.product.get') }}"
                        class="profile-items {{ Request::routeIs('vendor.product.get') ? 'active' : '' }}"
                        style="cursor: pointer">
                        <i class="bi bi-plus ms-3 me-3"></i>افزودن محصول
                    </a>

                    <form action="{{ route('vendor.payment.request') }}" method="POST" class="profile-items"
                        style="cursor: pointer">
                        @csrf
                        <i class="bi bi-check ms-3 me-3"></i>
                        <button type="submit" class="profile-items-2">درخواست تسویه حساب</button>
                    </form>

                    <a href="{{ route('vendor.payment.list') }}"
                        class="profile-items {{ Request::routeIs('vendor.payment.list') ? 'active' : '' }}"
                        style="cursor: pointer">
                        <i class="bi bi-list-check ms-3 me-3"></i>لیست درخواست تسویه حساب ها
                    </a>
                @endif
            </li>

            <li>
                <a wire:click='logout({{ $user->id }})' class="profile-items" style="cursor: pointer">
                    <i class="bi bi-box-arrow-right ms-3 me-3"></i>خروج
                </a>
            </li>

        </div>
        {{-- ! Sidebar  --}}

    </div>

</div>
