@extends('layouts.admin2')
@section('title', 'افزودن ویژگی برای محصول')
@section('content')
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12 box-margin height-card">
                        <div class="card">
                            <div class="card-body">
                            <h4 class="card-title">افزودن ویژگی برای محصول</h4>
                            <a href="{{ route('admin.products') }}" class="btn btn-success mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-list mr-1"></i>لیست محصولات</a>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 col-xs-12">
                                    @can('products-create')
                                        <form method="POST" action="{{ route('admin.products.attributes.store', $product_id) }}">
                                            @csrf
                                            @include("errors.error")

                                            <div class="row">
                                                @foreach ($attributes as $attribute)
                                                    <div class="col-lg-3 col-sm-12">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail12">{{ $attribute->title }}:</label>
                                                            <div wire:ignore>
                                                                <input type="hidden" value="{{ $attribute->id }}" name="attribute_id[]">
                                                                <select class="form-control" name="attributeProducts[]" id="attributes">
                                                                    <option value="">-- هیچکدام --</option>
                                                                    @foreach ($values as $value)
                                                                        @if($attribute->id == $value->attribute_id)
                                                                            <option value="{{ $value->id }}-{{ $attribute->id }}">
                                                                                {{ $value->value }}
                                                                            </option>
                                                                        @endif
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ذخیره</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row-->

            </div>
        </div>
    </div>
@endsection
