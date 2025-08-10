@section('title', 'آدرس ها')
<div>
    {{-- ! Contetn --}}
    <div class="container-fluid top-space-2">
        <div class="container">
            <div class="row">

                {{-- ! Aside --}}
                   @include('livewire.home.layouts.sidebar')
                {{-- ! Aside --}}

                <div class="col-xl-9">

                    <div class="profile-border mt-3">

                        <div class="d-flex">
                            <div class="w-50">
                                <h6 class="cash-gift">
                                    آدرس‌ها
                                </h6>
                                <span class="line-5"></span>
                            </div>
                            <div class="w-50 everything-left">
                                <button class="add-new-address" data-bs-toggle="modal" data-bs-target="#exampleModal1">
                                    <i class="bi bi-geo-alt me-2"></i>
                                    ثبت آدرس جدید
                                </button>
                            </div>
                        </div>

                        <div class="row mt-5">

                            @foreach ($addreses as $addrese)
                                <div class="col-xl-9">
                                    <div class="deliverd-title">{{ $addrese->address }}
                                    </div>
                                    <ul class="mt-3">
                                        <li class="addresses-info-item"><i
                                                class="bi bi-signpost-2"></i>{{ $addrese->provinces->name }}</li>
                                        <li class="addresses-info-item"><i
                                                class="bi bi-signpost-2"></i>{{ $addrese->cities->name }}</li>
                                        <li class="addresses-info-item"><i
                                                class="bi bi-envelope"></i>{{ $addrese->postCode }}</li>
                                        <li class="addresses-info-item"><i
                                                class="bi bi-telephone"></i>{{ $addrese->phone }}</li>
                                        <li class="addresses-info-item"><i
                                                class="bi bi-person"></i>{{ $addrese->deliverName }}</li>
                                    </ul>
                                </div>
                                <div class="col-xl-3">
                                    <i class="bi bi-three-dots-vertical everything-left" role="button"></i>
                                </div>
                            @endforeach

                        </div>

                    </div>

                </div>

                {{-- ! Modal Address --}}
                <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div>
                                    <h5 class="modal-title personal-info-text-2" id="exampleModalLabel">آدرس خود را وارد
                                        کنید</h5>
                                </div>
                                <div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                            </div>
                            <div class="modal-body">

                                <form action="{{ route('user.address.store') }}" method="POST">
                                    @csrf
                                    <div class="personal-info-text-2 mt-1">آدرس شما</div>

                                    <div class="mt-3">
                                        <label for="" class="form-label">عنوان آدرس :</label>
                                        <input type="text" name="title" class="form-control">
                                    </div>

                                    <div class="mt-3">
                                        <label for="" class="form-label">نام تحویل گیرنده :</label>
                                        <input type="text" name="deliverName" class="form-control">
                                    </div>

                                    <div class="mt-3">
                                        <label for="" class="form-label">شماره تلفن :</label>
                                        <input type="text" name="phone" class="form-control">
                                    </div>

                                    <div class="mt-3">
                                        <label for="" class="form-label">کد پستی :</label>
                                        <input type="text" name="postCode" class="form-control">
                                    </div>

                                    <div class="mt-3">
                                        <label for="" class="form-label">استان :</label>
                                        <select name="province_id" id="province_id" class="form-control">
                                            <option value="">--انتخاب کنید--</option>
                                            @foreach ($provinces as $province)
                                                <option value="{{ $province->id }}">{{ $province->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mt-3">
                                        <label for="" class="form-label">شهرستان :</label>
                                        <select name="city_id" id="city_id" class="form-control">

                                        </select>
                                    </div>

                                    <div class="mt-3">
                                        <label for="" class="form-label">آدرس :</label>
                                        <textarea name="address" class="form-control" rows="3"></textarea>
                                    </div>

                                    <div class="mt-3">
                                        <button class="add-to-cart">ثبت آدرس</button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    {{-- ! Modal --}}

                </div>
            </div>
        </div>
        {{-- ! Contetn --}}
    </div>
</div>
@section('scripts')
    <script>
        $(document).ready(function() {
            $('#province_id').on('change', function() {
                var province_id = $(this).val();
                if (province_id) {
                    $.ajax({
                        url: '/profile/addresses/ ' + province_id,
                        type: "GET",
                        data: {
                            "_token": "{{ csrf_token() }}"
                        },
                        dataType: "json",
                        success: function(data) {
                            if (data) {
                                $('#city_id').empty();
                                $('#city_id').append(
                                    '<option value="">انتخاب شهرستان</option>');
                                $.each(data, function(key, city_id) {
                                    $('select[name="city_id"]').append(
                                        '<option value="' +
                                        city_id.id + '">' + city_id.name +
                                        '</option>');
                                });
                            } else {
                                $('#city_id').empty();
                            }
                        }
                    });
                } else {
                    $('#city_id').empty();
                }
            });
        });
    </script>
@endsection
