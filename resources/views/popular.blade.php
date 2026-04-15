@extends('layout')
@section('contents')
    <!--판매상품-->
    <section id="popular">
        <div class="container">
            <div class="title-style">
                <div class="en-title">SALE-PRODUCT</div>
                <div class="sub-title">판매상품</div>
            </div>
            <div>
                <div>
                    <div class="category-box mt-3">
                        <div>
                            <button class="btn btn-primary">#건강식품</button>
                            <div class="mt-3 d-flex gap-1">
                                @foreach(\App\Models\Product::all()->where('category', '건강식품') as $goods)
                                    @if($goods->discount)
                                        <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                            <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                                                 style="border-radius: 20px 20px 0 0">
                                            <div class="card-body px-4">
                                                <h5 class="card-title">{{$goods->title}}</h5>
                                                <div>
                                                    <div class="d-flex gap-2 align-items-end">가격 <span
                                                            class="fw-bold"
                                                            style="font-size: 18px;color: red">{{number_format(($goods->price - $goods->discount))}}</span>
                                                        <del
                                                            style="color: gray">{{number_format($goods->price)}}</del>
                                                    </div>
                                                    <div>
                                                        <span style="font-size: 18px">결재혜택</span> <br>
                                                        <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                        <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                    </div>
                                                    <div style="font-size: 14px;color: gray">
                                                        * {{$goods->delivery}}</div>
                                                </div>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="{{route('cart', $goods->id)}}"
                                                       class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                            class="fa-solid fa-shopping-cart"></i>장바구니
                                                    </a>
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-money-bill"></i>구매하기
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-5">
                            <button class="btn btn-primary">#디지털</button>
                            <div class="d-flex gap-1 mt-3">
                                @foreach(\App\Models\Product::all()->where('category', '디지털') as $goods)
                                    @if($goods->discount)
                                        <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                            <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                                                 style="border-radius: 20px 20px 0 0">
                                            <div class="card-body px-4">
                                                <h5 class="card-title">{{$goods->title}}</h5>
                                                <div>
                                                    <div class="d-flex gap-2 align-items-end">가격 <span
                                                            class="fw-bold"
                                                            style="font-size: 18px;color: red">{{number_format(($goods->price - $goods->discount))}}</span>
                                                        <del
                                                            style="color: gray">{{number_format($goods->price)}}</del>
                                                    </div>
                                                    <div>
                                                        <span style="font-size: 18px">결재혜택</span> <br>
                                                        <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                        <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                    </div>
                                                    <div style="font-size: 14px;color: gray">
                                                        * {{$goods->delivery}}</div>
                                                </div>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="{{route('cart', $goods->id)}}"
                                                       class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                            class="fa-solid fa-shopping-cart"></i>장바구니
                                                    </a>
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-money-bill"></i>구매하기
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-5">
                            <button class="btn btn-primary">#팬시</button>
                            <div class="d-flex gap-1 mt-3">
                                @foreach(\App\Models\Product::all()->where('category', '팬시') as $goods)
                                    @if($goods->discount)
                                        <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                            <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                                                 style="border-radius: 20px 20px 0 0">
                                            <div class="card-body px-4">
                                                <h5 class="card-title">{{$goods->title}}</h5>
                                                <div>
                                                    <div class="d-flex gap-2 align-items-end">가격 <span
                                                            class="fw-bold"
                                                            style="font-size: 18px;color: red">{{number_format(($goods->price - $goods->discount))}}</span>
                                                        <del
                                                            style="color: gray">{{number_format($goods->price)}}</del>
                                                    </div>
                                                    <div>
                                                        <span style="font-size: 18px">결재혜택</span> <br>
                                                        <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                        <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                    </div>
                                                    <div style="font-size: 14px;color: gray">
                                                        * {{$goods->delivery}}</div>
                                                </div>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="{{route('cart', $goods->id)}}"
                                                       class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                            class="fa-solid fa-shopping-cart"></i>장바구니
                                                    </a>
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-money-bill"></i>구매하기
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-5">
                            <button class="btn btn-primary">#향수</button>
                            <div class="d-flex gap-1 mt-3">
                                @foreach(\App\Models\Product::all()->where('category', '향수') as $goods)
                                    @if($goods->discount)
                                        <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                            <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                                                 style="border-radius: 20px 20px 0 0">
                                            <div class="card-body px-4">
                                                <h5 class="card-title">{{$goods->title}}</h5>
                                                <div>
                                                    <div class="d-flex gap-2 align-items-end">가격 <span
                                                            class="fw-bold"
                                                            style="font-size: 18px;color: red">{{number_format(($goods->price - $goods->discount))}}</span>
                                                        <del
                                                            style="color: gray">{{number_format($goods->price)}}</del>
                                                    </div>
                                                    <div>
                                                        <span style="font-size: 18px">결재혜택</span> <br>
                                                        <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                        <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                    </div>
                                                    <div style="font-size: 14px;color: gray">
                                                        * {{$goods->delivery}}</div>
                                                </div>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="{{route('cart', $goods->id)}}"
                                                       class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                            class="fa-solid fa-shopping-cart"></i>장바구니
                                                    </a>
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-money-bill"></i>구매하기
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-5">
                            <button class="btn btn-primary">#헤어케어</button>
                            <div class="d-flex gap-1 mt-3">
                                @foreach(\App\Models\Product::all()->where('category', '헤어케어') as $goods)
                                    @if($goods->discount)
                                        <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                            <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                                                 style="border-radius: 20px 20px 0 0">
                                            <div class="card-body px-4">
                                                <h5 class="card-title">{{$goods->title}}</h5>
                                                <div>
                                                    <div class="d-flex gap-2 align-items-end">가격 <span
                                                            class="fw-bold"
                                                            style="font-size: 18px;color: red">{{number_format(($goods->price - $goods->discount))}}</span>
                                                        <del
                                                            style="color: gray">{{number_format($goods->price)}}</del>
                                                    </div>
                                                    <div>
                                                        <span style="font-size: 18px">결재혜택</span> <br>
                                                        <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                        <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                    </div>
                                                    <div style="font-size: 14px;color: gray">
                                                        * {{$goods->delivery}}</div>
                                                </div>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="{{route('cart', $goods->id)}}"
                                                       class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                            class="fa-solid fa-shopping-cart"></i>장바구니
                                                    </a>
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-money-bill"></i>구매하기
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
