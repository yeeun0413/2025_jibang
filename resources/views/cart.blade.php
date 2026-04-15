@extends('layout')
@section('contents')
    <section id="cart" class="position-relative d-flex justify-content-center">
        <div class="container position-absolute w-100 h-100">
            <table class="position-absolute w-100" style="top: 20%;">
                <thead class="text-center">
                <tr>
                    <th></th>
                    <th>상품사진</th>
                    <th>상품명</th>
                    <th style="width: 240px;">가격</th>
                    <th>수량</th>
                    <th>구매금액</th>
                    <th></th>
                </tr>
                </thead>
                <tbody class="text-center">
                @foreach(\App\Models\Cart::all()->where('userid', auth()->user()->userid) as $cart)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td class="d-flex justify-content-center">
                            <div
                                style="background: url('/public/A-Module/images/{{$cart->photo}}') center/cover;width: 70px;height: 70px;border-radius: 100px"></div>
                        </td>
                        <td>{{$cart->title}}</td>
                        <td>
                            {{$cart->count}}
                            <a href="{{route('up',$cart->id)}}" class="text-black"><i class="fa-solid fa-caret-up"
                                                             style="font-size: 22px"></i></a>
                            <a href="{{route('down', $cart->id)}}" class="text-black"><i class="fa-solid fa-caret-down" style="font-size: 22px"></i></a>
                        </td>
                        <td>{{number_format($cart->price)}}</td>
                        <td class="calc_price">{{number_format($cart->calcPrice)}}</td>
                        <td>
                            <button class="btn btn-danger">삭제</button>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><div class="fs-5"><span class="cart-total-price">0</span>원</div></td>
                    <td><button class="btn btn-primary rounded-pill">결제하기</button></td>
                </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
