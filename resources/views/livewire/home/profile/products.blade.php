@extends('livewire.home.layouts.app')
@section('content')
    <div>
        {{-- ! Contetn --}}
        <div class="container-fluid top-space-2">
            <div class="container">
                <div class="row">


                {{-- ! Aside --}}
                    @include('livewire.home.layouts.sidebar')
                {{-- ! Aside --}}

                    <div class="col-xl-9">

                        <div class="profile-border identity-confirmation-box">

                            <div class="row">

                                <form action="{{ route('vendor.product.store') }}" method="POST">
                                    @csrf
                                    <div class="personal-info-text-2 mt-1">افزودن محصول</div>

                                    <div class="row">
                                        <div class="col-6 mt-3">
                                            <label for="" class="form-label vendor-text-1">انتخاب محصول :</label>
                                            <select name="product_id" id="product_id" class="form-control vendor-text-1">
                                                <option value="">--انتخاب کنید--</option>
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}">{{ $product->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-6 mt-3">
                                            <label for="" class="form-label vendor-text-1">انتخاب گارانتی :</label>
                                            <select name="guaranty_id" id="guaranty_id" class="form-control vendor-text-1">
                                                <option value="">--انتخاب کنید--</option>
                                                @foreach ($guaranties as $guaranty)
                                                    <option value="{{ $guaranty->id }}">{{ $guaranty->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6 mt-3">
                                            <label for="" class="form-label vendor-text-1">قیمت محصول :</label>
                                            <input type="text" name="price" class="form-control vendor-text-1">
                                        </div>

                                        <div class="col-6 mt-3">
                                            <label for="" class="form-label vendor-text-1">تعداد محصول :</label>
                                            <input type="text" name="number" class="form-control vendor-text-1">
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <button class="add-to-cart">ثبت محصول</button>
                                    </div>

                                </form>

                            </div>

                        </div>

                        <br><br>
                        {{--! لیست محصولات  --}}
                        <h5 class="text-center">لیست محصولات</h5>
                        <div class="col-xl-12">
                            <table class="table table-striped">
                                <tr>
                                    <th>عنوان محصول</th>
                                    <th>گارانتی</th>
                                    <th>قیمت</th>
                                    <th>تعداد</th>
                                    <th>وضعیت</th>
                                </tr>
                                @foreach ($productsVendor as $item)
                                <tr>
                                    <td>{{ $item->products->title }}</td>
                                    <td>{{ $item->guaranties->title }}</td>
                                    <td>{{ number_format($item->price) }}</td>
                                    <td>{{ $item->number }}</td>
                                    <td>
                                        @if($item->isActive == 1)
                                            <span class="text-success">فعال</span>
                                        @else
                                            <span class="text-danger">غیرفعال</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        {{-- ! Contetn --}}
    </div>
@endsection
