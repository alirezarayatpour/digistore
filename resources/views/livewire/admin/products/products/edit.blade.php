@section('title', 'ویرایش محصول')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12 box-margin height-card">
                        <div class="card">
                            <div class="card-body">
                            <h4 class="card-title">ویرایش محصول</h4>
                            <a href="{{ route('admin.products') }}" class="btn btn-success mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-list mr-1"></i>لیست محصولات</a>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 col-xs-12">
                                    @can('products-create')
                                        <form wire:submit.prevent='editProduct'>
                                            @include("errors.error")
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">عنوان محصول:</label>
                                                <input type="text" wire:model.lazy='title' class="form-control" id="exampleInputEmail111">
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail12">دسته بندی سطح 1:</label>
                                                <div>
                                                    <select class="form-control" wire:model="level1_id" id="level1_id">
                                                        <option value="">--انتخاب دسته بندی سطح 1--</option>
                                                        @foreach (\App\Models\Admin\Products\Category::where('level', 1)->where('isActive', 1)->get() as $category)
                                                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail12">دسته بندی سطح 2:</label>
                                                <div>
                                                    <select class="form-control" wire:model="level2_id" id="level2_id">
                                                        <option value="">--انتخاب دسته بندی سطح 2--</option>
                                                        @foreach (\App\Models\Admin\Products\Category::where('level', 2)->where('isActive', 1)->get() as $category)
                                                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail12">دسته بندی سطح 3:</label>
                                                <div>
                                                    <select class="form-control" wire:model="level3_id" id="level3_id">
                                                        <option value="">--انتخاب دسته بندی سطح 3--</option>
                                                        @foreach (\App\Models\Admin\Products\Category::where('level', 3)->where('isActive', 1)->get() as $category)
                                                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail12">برند محصول:</label>
                                                <div>
                                                    <select class="form-control" wire:model="brand_id">
                                                        <option value="">--انتخاب برند محصول--</option>
                                                        @foreach (\App\Models\Admin\Products\Brand::where('isActive', 1)->get() as $brand)
                                                            <option value="{{ $brand->id }}">{{ $brand->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail12">گارانتی محصول:</label>
                                                <div>
                                                    <select class="form-control" wire:model="guaranty_id">
                                                        <option value="">--انتخاب گارانتی محصول--</option>
                                                        @foreach (\App\Models\Admin\Products\Guaranty::where('isActive', 1)->get() as $guaranty)
                                                            <option value="{{ $guaranty->id }}">{{ $guaranty->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail12">برچسب ها:</label>
                                                <div wire:ignore>
                                                    <select class="form-control" wire:model="tags[]" id="tags" multiple>
                                                        @foreach (\App\Models\Admin\Products\Tag::where('isActive', 1)->get() as $tag)
                                                            <option value="{{ $tag->id }}"
                                                                {{ in_array($tag->id, $product->tags()->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                                {{ $tag->title }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail12">رنگ ها:</label>
                                                <div wire:ignore>
                                                    <select class="form-control" wire:model="colors[]" id="colors" multiple>
                                                        @foreach (\App\Models\Admin\Products\Color::where('isActive', 1)->get() as $color)
                                                            <option value="{{ $color->id }}"
                                                                {{ in_array($color->id, $product->colors()->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                                {{ $color->title }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label>توضیحات کوتاه:</label>
                                                <textarea wire:model="description" class="form-control" cols="10" rows="5"></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label>توضیحات بلند:</label>
                                                <textarea wire:model="body" id="mytextarea" class="form-control" cols="10" rows="5"></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail111">قیمت محصول:</label>
                                                <input type="text" wire:model.lazy='price' class="form-control" id="exampleInputEmail111">
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail111">قیمت با تخفیف:</label>
                                                <input type="text" wire:model.lazy='discountPrice' class="form-control" id="exampleInputEmail111">
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail111">موجودی انبار:</label>
                                                <input type="text" wire:model.lazy='number' class="form-control" id="exampleInputEmail111">
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail111">وزن محصول:</label>
                                                <input type="text" wire:model.lazy='weight' class="form-control" id="exampleInputEmail111">
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail111">حداکثر سفارش:</label>
                                                <input type="text" wire:model.lazy='orderMax' class="form-control" id="exampleInputEmail111">
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputEmail111">حداقل سفارش:</label>
                                                <input type="text" wire:model.lazy='orderMin' class="form-control" id="exampleInputEmail111">
                                            </div>

                                            <div class="form-group">
                                                <div class="checkbox checkbox-primary d-inline">
                                                    <input type="checkbox" wire:model='isActive' {{ $product->isActive==1 ? 'checked' : '' }} id="checkbox-p-1">
                                                    <label for="checkbox-p-1" class="cr">فعال</label>
                                                </div>

                                                <div class="checkbox checkbox-primary d-inline">
                                                    <input type="checkbox" wire:model='special' {{ $product->special==1 ? 'checked' : '' }} id="checkbox-p-2">
                                                    <label for="checkbox-p-2" class="cr">محصول ویژه</label>
                                                </div>
                                            </div>

                                            <div class="input-group cust-file-button mb-3">
                                                <div class="custom-file">
                                                    <input type="file" wire:model="image" class="custom-file-input" id="inputGroupFile03">
                                                    <label class="custom-file-label" for="inputGroupFile03">تصویر محصول</label>
                                                    <span class="text-info" wire:init="image" wire:loading>در حال بارگذاری ...</span>
                                                </div>
                                            </div>

                                            <div class="progress mt-2 mb-2" id="progress-section" style="display: none;">
                                                <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0٪</div>
                                            </div>

                                            @if ($image)
                                                <img src="{{ $image->temporaryUrl() }}" alt="" width="150px" height="150px">
                                            @endif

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
    @section('scripts')
        <script>
            $(document).ready(function() {
                $('#tags').select2();
                $('#tags').on('change', function() {
                    let data = $(this).val();
                    @this.set('tags', data);
                });
            });

            $(document).ready(function() {
                $('#colors').select2();
                $('#colors').on('change', function() {
                    let data = $(this).val();
                    @this.set('colors', data);
                });
            });

            tinymce.init({
                selector: '#mytextarea'
            });
        </script>
    @endsection
</div>
