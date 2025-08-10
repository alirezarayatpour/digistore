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

                            <br><br>
                            {{--! لیست درخواست ها  --}}
                            <h5 class="text-center">لیست درخواست تسویه حساب ها</h5>
                            <div class="col-xl-12">
                                <table class="table table-striped">
                                    <tr>
                                        <th>مبلغ تسویه</th>
                                        <th>وضعیت</th>
                                        <th>تاریخ ایجاد</th>
                                    </tr>
                                    @foreach ($payments as $payment)
                                    <tr>
                                        <td>{{ number_format($payment->price) }}</td>
                                        <td>
                                            @if($payment->status == 'paid')
                                                <span class="text-success">تسویه شده</span>
                                            @else
                                                <span class="text-danger">تسویه نشده</span>
                                            @endif
                                        </td>
                                        <td>{{ $payment->created_at }}</td>
                                    </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        {{-- ! Contetn --}}
    </div>
@endsection
