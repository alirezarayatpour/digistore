@section('title', 'دسته بندی محصولات (سطح دو)')
<div>
    <div class="main-content">
        <div class="data-table-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-4 box-margin height-card">
                        <div class="card card-body">
                            <div class="row">
                                <a href="{{ route('admin.products.categories') }}" type="button" class="btn btn-info mb-3 col-5 mx-auto">
                                    <i class="fa fa-plus-square"></i> دسته بندی سطح یک
                                </a>
                                <a href="{{ route('admin.products.categories.level3') }}" type="button" class="btn btn-info mb-3 col-5 mx-auto">
                                    <i class="fa fa-plus-square"></i> دسته بندی سطح سه
                                </a>
                            </div>
                            <h4 class="card-title">افزودن دسته بندی در سطح دو</h4>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 col-xs-12">
                                    @can('product-categories-create')
                                        <form wire:submit.prevent='categoryForm'>
                                            @include("errors.error")
                                            <div class="form-group">
                                                <label for="exampleInputEmail12">دسته بندی مادر:</label>
                                                <div wire:ignore>
                                                    <select class="form-control" wire:model="parent_id" id="parent" style="width: 100%;" required>
                                                        <option value="">--هیچکدام--</option>
                                                        @foreach ($parents as $category)
                                                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">عنوان دسته بندی: </label>
                                                <input type="text" wire:model='title' class="form-control" id="exampleInputEmail111">
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleInputEmail12">توضیحات دسته بندی: </label>
                                                <textarea wire:model='description' class="form-control" id="exampleInputEmail111"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleInputEmail111">عنوان متا: </label>
                                                <input type="text" wire:model='metaTitle' class="form-control" id="metaTitle">
                                                <div id="counter1" style="font-size:12px"></div>
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleInputEmail12">توضیحات متا: </label>
                                                <textarea wire:model='metaDescription' class="form-control" id="metaDescription"></textarea>
                                                <div id="counter2" style="font-size:12px"></div>
                                            </div>

                                            <button type="submit" class="btn btn-outline-success mb-2 mr-2" style="float:left;"><i class="fa fa-save"></i> ذخیره</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    @cannot('product-categories-create')
                        <div class="col-lg-12 box-margin">
                    @endcannot
                    @can('product-categories-create')
                        <div class="col-12 col-lg-8 box-margin">
                    @endcan
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-2">لیست دسته بندی ها</h4>
                                @can('product-categories-trash')
                                    <a href="{{ route('admin.products.categories.trash') }}" type="button" class="btn btn-danger mb-2 mr-2" style="float:left;margin-top:-37px;">
                                        <i class="fa fa-trash"></i> سطل زباله
                                        <span class="badge badge-danger">
                                            {{ App\Models\Admin\products\Category::onlyTrashed()->count() }}
                                        </span>
                                    </a>
                                @endcan
                                <button type="button" class="btn btn-primary mb-2 mr-2" style="float:left;margin-top:-37px;"><i class="fa fa-file-excel-o"></i> خروجی اکسل</button>
                                <hr>

                                <input type="search" wire:model.live="search" class="form-control mb-3 float-right" placeholder="جستجو ..." />

                                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100" wire:init='loadCategory'>
                                    <thead>
                                        <tr>
                                            <th>نام دسته بندی</th>
                                            <th>دسته مادر</th>
                                            <th>سطح</th>
                                            <th>وضعیت</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>

                                    @if($readyToload)
                                        <tbody>
                                            @foreach($categories as $category)
                                                <tr>
                                                    <td>{{ $category->title }}</td>
                                                    <td>{{ isset($category->parent->title) ? $category->parent->title : '-' }}</td>
                                                    <td>سطح {{ $category->level }}</td>
                                                    <td>
                                                        @can('product-categories-edit')
                                                            @if ($category->isActive == 1)
                                                                <a wire:click="status({{ $category->id }})" style="cursor:pointer;"><span class="badge badge-success">فعال</span></a>
                                                            @else
                                                                <a wire:click="status({{ $category->id }})" style="cursor:pointer;"><span class="badge badge-danger">غیر فعال</span></a>
                                                            @endif
                                                        @endcan

                                                        @cannot('product-categories-edit')
                                                            @if ($category->isActive == 1)
                                                                <span class="badge badge-success">فعال</span>
                                                            @else
                                                                <span class="badge badge-danger">غیر فعال</span>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                    <td>
                                                        @can('product-categories-edit')
                                                            @if($category->level == 1)
                                                                <a href="{{ route('admin.products.categories.edit', $category->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                            @elseif($category->level == 2)
                                                                <a href="{{ route('admin.products.categories.level2.edit', $category->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                            @else
                                                                <a href="{{ route('admin.products.categories.level3.edit', $category->id) }}" class="action-icon"> <i class="zmdi zmdi-edit zmdi-custom"></i></a>
                                                            @endif
                                                        @endcan

                                                        @can('product-categories-delete')
                                                            <button wire:click.prevent="deleteConfirmation({{ $category->id }})" class="action-icon">
                                                                <i class="zmdi zmdi-delete zmdi-custom"></i>
                                                            </button>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <div style="position: absolute; bottom:-15px;">
                                                {{ $categories->links() }}
                                            </div>
                                        </tbody>
                                    @else
                                        <div class="alert alert-danger">
                                            در حال خواندن اطلاعات از پایگاه داده ...
                                        </div>
                                    @endif
                                </table>

                            </div> <!-- end card body-->
                        </div> <!-- end card -->
                    </div><!-- end col-->
                </div>
                <!-- end row-->

            </div>
        </div>
    </div>
    @section('scripts')
        <script>
            $(document).ready(function() {
                $('#parent').select2();
                $('#parent').on('change', function() {
                    let data = $(this).val();
                    @this.set('parent_id', data);
                });

                $("#metaTitle").MaxLength(
                {
                    MaxLength: 60,
                    CharacterCountControl: $('#counter1')
                });

                $("#metaDescription").MaxLength(
                {
                    MaxLength: 160,
                    CharacterCountControl: $('#counter2')
                });
            });
        </script>
    @endsection
</div>
