@extends('layout')
@section('contents')
    <section id="video">
        <div class="container">
            <video src="/public/B-Module/AD.mp4" width="1300"></video>
            <div class="controller">
                <button class="btn btn-outline-light">컨트롤러 숨기기</button>
            </div>
            <div class="control">
                <i class="fa-solid fa-play play" data-type="play"></i>
                <i class="fa-solid fa-square stop"></i>
                <i class="fa-solid fa-rotate-left back"></i>
                <i class="fa-solid fa-rotate-right go"></i>
                <i class="fa-solid fa-backward slow"></i>
                <i class="fa-solid fa-forward fast"></i>
                <button class="origin btn btn-primary">배속 원래대로</button>
                <button class="repeat btn btn-primary" data-type="false">반복끄기</button>
                <i class="fa-solid fa-circle-play autoplay"></i>
            </div>
        </div>
    </section>
    <!--판매상품-->
    <section id="all">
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
                                    <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                        @if($goods->discount)
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                        @endif
                                        <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                                             style="border-radius: 20px 20px 0 0">
                                        <div class="card-body px-4">
                                            <h5 class="card-title">{{$goods->title}}</h5>
                                            <div>
                                                @if($goods->discount)
                                                    <div class="d-flex gap-2 align-items-end">가격 <span class="fw-bold"
                                                                                                       style="font-size: 18px;color: red">{{number_format(($goods->price - $goods->discount))}}</span>
                                                        <del style="color: gray">{{number_format($goods->price)}}</del>
                                                    </div>
                                                @else
                                                    <div class="d-flex gap-2 align-items-end">
                                                        가격 {{number_format($goods->price)}}</div>
                                                @endif
                                                <div>
                                                    <span style="font-size: 18px">결재혜택</span> <br>
                                                    <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                    <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                </div>
                                                <div style="font-size: 14px;color: gray">* {{$goods->delivery}}</div>
                                            </div>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{route('cart', $goods->id)}}" class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                        class="fa-solid fa-shopping-cart"></i>장바구니
                                                </a>
                                                <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                        class="fa-solid fa-money-bill"></i>구매하기
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-5">
                            <button class="btn btn-primary">#디지털</button>
                            <div class="d-flex gap-1 mt-3 flex-wrap">
                                @foreach(\App\Models\Product::all()->where('category', '디지털') as $goods)
                                    <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                        @if($goods->discount)
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                        @endif
                                        <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                                             style="border-radius: 20px 20px 0 0">
                                        <div class="card-body px-4">
                                            <h5 class="card-title">{{$goods->title}}</h5>
                                            <div>
                                                @if($goods->discount)
                                                    <div class="d-flex gap-2 align-items-end">가격 <span class="fw-bold"
                                                                                                       style="font-size: 18px;color: red">{{number_format(($goods->price - $goods->discount))}}</span>
                                                        <del style="color: gray">{{number_format($goods->price)}}</del>
                                                    </div>
                                                @else
                                                    <div class="d-flex gap-2 align-items-end">
                                                        가격 {{number_format($goods->price)}}</div>
                                                @endif
                                                <div>
                                                    <span style="font-size: 18px">결재혜택</span> <br>
                                                    <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                    <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                </div>
                                                <div style="font-size: 14px;color: gray">* {{$goods->delivery}}</div>
                                            </div>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{route('cart', $goods->id)}}" class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                        class="fa-solid fa-shopping-cart"></i>장바구니
                                                </a>
                                                <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                        class="fa-solid fa-money-bill"></i>구매하기
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-5">
                            <button class="btn btn-primary">#팬시</button>
                            <div class="d-flex gap-1 mt-3 flex-wrap">
                                @foreach(\App\Models\Product::all()->where('category', '팬시') as $goods)
                                    <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                        @if($goods->discount)
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                        @endif
                                        <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                                             style="border-radius: 20px 20px 0 0">
                                        <div class="card-body px-4">
                                            <h5 class="card-title">{{$goods->title}}</h5>
                                            <div>
                                                @if($goods->discount)
                                                    <div class="d-flex gap-2 align-items-end">가격 <span class="fw-bold"
                                                                                                       style="font-size: 18px;color: red">{{number_format(($goods->price - $goods->discount))}}</span>
                                                        <del style="color: gray">{{number_format($goods->price)}}</del>
                                                    </div>
                                                @else
                                                    <div class="d-flex gap-2 align-items-end">
                                                        가격 {{number_format($goods->price)}}</div>
                                                @endif
                                                <div>
                                                    <span style="font-size: 18px">결재혜택</span> <br>
                                                    <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                    <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                </div>
                                                <div style="font-size: 14px;color: gray">* {{$goods->delivery}}</div>
                                            </div>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{route('cart', $goods->id)}}" class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                        class="fa-solid fa-shopping-cart"></i>장바구니
                                                </a>
                                                <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                        class="fa-solid fa-money-bill"></i>구매하기
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-5">
                            <button class="btn btn-primary">#향수</button>
                            <div class="d-flex gap-1 mt-3 flex-wrap">
                                @foreach(\App\Models\Product::all()->where('category', '향수') as $goods)
                                    <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                        @if($goods->discount)
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                        @endif
                                        <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                                             style="border-radius: 20px 20px 0 0">
                                        <div class="card-body px-4">
                                            <h5 class="card-title">{{$goods->title}}</h5>
                                            <div>
                                                @if($goods->discount)
                                                    <div class="d-flex gap-2 align-items-end">가격 <span class="fw-bold"
                                                                                                       style="font-size: 18px;color: red">{{number_format(($goods->price - $goods->discount))}}</span>
                                                        <del style="color: gray">{{number_format($goods->price)}}</del>
                                                    </div>
                                                @else
                                                    <div class="d-flex gap-2 align-items-end">
                                                        가격 {{number_format($goods->price)}}</div>
                                                @endif
                                                <div>
                                                    <span style="font-size: 18px">결재혜택</span> <br>
                                                    <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                    <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                </div>
                                                <div style="font-size: 14px;color: gray">* {{$goods->delivery}}</div>
                                            </div>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{route('cart', $goods->id)}}" class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                        class="fa-solid fa-shopping-cart"></i>장바구니
                                                </a>
                                                <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                        class="fa-solid fa-money-bill"></i>구매하기
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-5">
                            <button class="btn btn-primary">#헤어케어</button>
                            <div class="d-flex gap-1 mt-3 flex-wrap">
                                @foreach(\App\Models\Product::all()->where('category', '헤어케어') as $goods)
                                    <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                        @if($goods->discount)
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                        @endif
                                        <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                                             style="border-radius: 20px 20px 0 0">
                                        <div class="card-body px-4">
                                            <h5 class="card-title">{{$goods->title}}</h5>
                                            <div>
                                                @if($goods->discount)
                                                    <div class="d-flex gap-2 align-items-end">가격 <span class="fw-bold"
                                                                                                       style="font-size: 18px;color: red">{{number_format(($goods->price - $goods->discount))}}</span>
                                                        <del style="color: gray">{{number_format($goods->price)}}</del>
                                                    </div>
                                                @else
                                                    <div class="d-flex gap-2 align-items-end">
                                                        가격 {{number_format($goods->price)}}</div>
                                                @endif
                                                <div>
                                                    <span style="font-size: 18px">결재혜택</span> <br>
                                                    <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                    <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                </div>
                                                <div style="font-size: 14px;color: gray">* {{$goods->delivery}}</div>
                                            </div>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{route('cart', $goods->id)}}" class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                        class="fa-solid fa-shopping-cart"></i>장바구니
                                                </a>
                                                <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                        class="fa-solid fa-money-bill"></i>구매하기
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <div class="container d-flex justify-content-end mt-3">
                <button class="btn btn-primary noUser">
                    비회원주문
                </button>
            </div>
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">비회원 주문하기</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <span class="fs-4 fw-bold">회원정보</span> <br>
                                <span class="noUserId"></span>
                            </div>
                            <div>
                                <span class="fs-4 fw-bold">전시영역</span>
                                <div class="category-box mt-3">
                                    <button class="btn btn-primary">#건강식품</button>
                                    <div class="mt-3 d-flex gap-1">
                                        <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                            <div class="badge bg-danger position-absolute"
                                                 style="top: 10px;left: 10px;">
                                                세일
                                            </div>
                                            <img src="/public/A-Module/images/건강식품/1.PNG" alt="건강식품" title="건강식품"
                                                 style="border-radius: 20px 20px 0 0">
                                            <div class="card-body px-4">
                                                <h5 class="card-title">이뮨 멀티비타민&미네랄</h5>
                                                <div>
                                                    <div class="d-flex gap-2 align-items-end">가격 <span class="fw-bold"
                                                                                                       style="font-size: 18px;color: red">65,000</span>
                                                        <del style="color: gray">75,000</del>
                                                    </div>
                                                    <div>
                                                        <span style="font-size: 18px">결재혜택</span> <br>
                                                        <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                        <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                    </div>
                                                    <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-shopping-cart"></i>장바구니
                                                    </button>
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-money-bill"></i>구매하기
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                            <img src="/public/A-Module/images/건강식품/2.PNG" alt="건강식품" title="건강식품"
                                                 style="border-radius: 20px 20px 0 0">
                                            <div class="card-body px-4">
                                                <h5 class="card-title">센트룸</h5>
                                                <div>
                                                    <div>가격 <span style="font-size: 18px">27,000</span></div>
                                                    <div>
                                                        <span style="font-size: 18px">결재혜택</span> <br>
                                                        <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                        <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                    </div>
                                                    <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-shopping-cart"></i>장바구니
                                                    </button>
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-money-bill"></i>구매하기
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                            <img src="/public/A-Module/images/건강식품/3.PNG" alt="건강식품" title="건강식품"
                                                 style="border-radius: 20px 20px 0 0">
                                            <div class="card-body px-4">
                                                <h5 class="card-title">닥터브라이언</h5>
                                                <div>
                                                    <div>가격 <span style="font-size: 18px">2,000</span></div>
                                                    <div>
                                                        <span style="font-size: 18px">결재혜택</span> <br>
                                                        <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                        <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                    </div>
                                                    <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-shopping-cart"></i>장바구니
                                                    </button>
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-money-bill"></i>구매하기
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                            <img src="/public/A-Module/images/건강식품/4.PNG" alt="건강식품" title="건강식품"
                                                 style="border-radius: 20px 20px 0 0">
                                            <div class="card-body px-4">
                                                <h5 class="card-title">액티브 멀티포맨</h5>
                                                <div>
                                                    <div>가격 <span style="font-size: 18px">30,000</span></div>
                                                    <div>
                                                        <span style="font-size: 18px">결재혜택</span> <br>
                                                        <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                        <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                    </div>
                                                    <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-shopping-cart"></i>장바구니
                                                    </button>
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-money-bill"></i>구매하기
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                            <img src="/public/A-Module/images/건강식품/5.PNG" alt="건강식품" title="건강식품"
                                                 style="border-radius: 20px 20px 0 0">
                                            <div class="card-body px-4">
                                                <h5 class="card-title">네이처메이드B12</h5>
                                                <div>
                                                    <div>가격 <span style="font-size: 18px">30,000</span></div>
                                                    <div>
                                                        <span style="font-size: 18px">결재혜택</span> <br>
                                                        <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                        <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                    </div>
                                                    <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-shopping-cart"></i>장바구니
                                                    </button>
                                                    <button class="btn btn-primary rounded-pill" style="width: 120px;">
                                                        <i
                                                            class="fa-solid fa-money-bill"></i>구매하기
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-5">
                                        <button class="btn btn-primary">#디지털</button>
                                        <div class="d-flex gap-1 mt-3 flex-wrap">
                                            <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                                <div class="badge bg-danger position-absolute"
                                                     style="top: 10px;left: 10px;">세일
                                                </div>
                                                <img src="/public/A-Module/images/디지털/5.PNG" alt="디지털" title="디지털"
                                                     style="border-radius: 20px 20px 0 0">
                                                <div class="card-body px-4">
                                                    <h5 class="card-title">파이널마우스 스타라이트12 페가수스 미디엄s</h5>
                                                    <div>
                                                        <div class="d-flex gap-2 align-items-end">가격 <span
                                                                class="fw-bold"
                                                                style="font-size: 18px;color: red">1,128,600</span>
                                                            <del style="color: gray">1,254,000</del>
                                                        </div>
                                                        <div>
                                                            <span style="font-size: 18px">결재혜택</span> <br>
                                                            <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                            <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                        </div>
                                                        <div style="font-size: 14px;color: gray">* 3,000원 (20,000원 이상
                                                            무료배송)
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn btn-primary rounded-pill"
                                                                style="width: 120px;">
                                                            <i
                                                                class="fa-solid fa-shopping-cart"></i>장바구니
                                                        </button>
                                                        <button class="btn btn-primary rounded-pill"
                                                                style="width: 120px;">
                                                            <i
                                                                class="fa-solid fa-money-bill"></i>구매하기
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                                <img src="/public/A-Module/images/디지털/1.PNG" alt="디지털" title="디지털"
                                                     style="border-radius: 20px 20px 0 0">
                                                <div class="card-body px-4">
                                                    <h5 class="card-title">PANTONE PD충전 보조배터리</h5>
                                                    <div>
                                                        <div class="d-flex gap-2 align-items-end">가격 <span
                                                                style="font-size: 18px;">24,400</span></div>
                                                        <div>
                                                            <span style="font-size: 18px">결재혜택</span> <br>
                                                            <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                            <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                        </div>
                                                        <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상
                                                            무료배송)
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn btn-primary rounded-pill"
                                                                style="width: 120px;">
                                                            <i
                                                                class="fa-solid fa-shopping-cart"></i>장바구니
                                                        </button>
                                                        <button class="btn btn-primary rounded-pill"
                                                                style="width: 120px;">
                                                            <i
                                                                class="fa-solid fa-money-bill"></i>구매하기
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                                <img src="/public/A-Module/images/디지털/2.PNG" alt="디지털" title="디지털"
                                                     style="border-radius: 20px 20px 0 0">
                                                <div class="card-body px-4">
                                                    <h5 class="card-title">Bowie D05 무선 블루투스 5.3 헤드셋 </h5>
                                                    <div>
                                                        <div>가격 <span style="font-size: 18px">27,00036,900</span></div>
                                                        <div>
                                                            <span style="font-size: 18px">결재혜택</span> <br>
                                                            <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                            <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                        </div>
                                                        <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상
                                                            무료배송)
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn btn-primary rounded-pill"
                                                                style="width: 120px;">
                                                            <i
                                                                class="fa-solid fa-shopping-cart"></i>장바구니
                                                        </button>
                                                        <button class="btn btn-primary rounded-pill"
                                                                style="width: 120px;">
                                                            <i
                                                                class="fa-solid fa-money-bill"></i>구매하기
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                                <img src="/public/A-Module/images/디지털/3.PNG" alt="디지털" title="디지털"
                                                     style="border-radius: 20px 20px 0 0">
                                                <div class="card-body px-4">
                                                    <h5 class="card-title">독거미 F99 기계식 키보드</h5>
                                                    <div>
                                                        <div>가격 <span style="font-size: 18px">70,750</span></div>
                                                        <div>
                                                            <span style="font-size: 18px">결재혜택</span> <br>
                                                            <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                            <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                        </div>
                                                        <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상
                                                            무료배송)
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn btn-primary rounded-pill"
                                                                style="width: 120px;">
                                                            <i
                                                                class="fa-solid fa-shopping-cart"></i>장바구니
                                                        </button>
                                                        <button class="btn btn-primary rounded-pill"
                                                                style="width: 120px;">
                                                            <i
                                                                class="fa-solid fa-money-bill"></i>구매하기
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card" style="width: 283px;border-radius: 20px; height: 120%;">
                                                <img src="/public/A-Module/images/디지털/4.jpg" alt="디지털" title="디지털"
                                                     style="border-radius: 20px 20px 0 0">
                                                <div class="card-body px-4">
                                                    <h5 class="card-title">독거미 F99 기계식 키보드</h5>
                                                    <div>
                                                        <div>가격 <span style="font-size: 18px">70,750</span></div>
                                                        <div>
                                                            <span style="font-size: 18px">결재혜택</span> <br>
                                                            <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                            <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                        </div>
                                                        <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상
                                                            무료배송)
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn btn-primary rounded-pill"
                                                                style="width: 120px;">
                                                            <i
                                                                class="fa-solid fa-shopping-cart"></i>장바구니
                                                        </button>
                                                        <button class="btn btn-primary rounded-pill"
                                                                style="width: 120px;">
                                                            <i
                                                                class="fa-solid fa-money-bill"></i>구매하기
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-5">
                                            <button class="btn btn-primary">#팬시</button>
                                            <div class="d-flex gap-1 mt-3 flex-wrap">
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <div class="badge bg-danger position-absolute"
                                                         style="top: 10px;left: 10px;">세일
                                                    </div>
                                                    <img src="/public/A-Module/images/팬시/4.PNG" alt="팬시" title="팬시"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">게이밍 이어폰 VJJB NI</h5>
                                                        <div>
                                                            <div class="d-flex gap-2 align-items-end">가격 <span
                                                                    class="fw-bold"
                                                                    style="font-size: 18px;color: red">28,900</span>
                                                                <del style="color: gray">38,900</del>
                                                            </div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;">
                                                                <i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;">
                                                                <i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/팬시/1.PNG" alt="팬시" title="팬시"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">명품 자동 장우산</h5>
                                                        <div>
                                                            <div class="d-flex gap-2 align-items-end">가격 <span
                                                                    style="font-size: 18px;">31,600</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;">
                                                                <i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;">
                                                                <i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/팬시/2.PNG" alt="팬시" title="팬시"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">14K 윙블링 원터치 링 귀걸이(주문제작)</h5>
                                                        <div>
                                                            <div>가격 <span style="font-size: 18px">250,000</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 3,000원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;">
                                                                <i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;">
                                                                <i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/팬시/3.PNG" alt="팬시" title="팬시"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">14K 윙블링 메르시 목걸이(주문제작)</h5>
                                                        <div>
                                                            <div>가격 <span style="font-size: 18px">265,000</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 3,000원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;">
                                                                <i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;">
                                                                <i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/팬시/5.PNG" alt="팬시" title="팬시"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">인스탁스 미니 에보</h5>
                                                        <div>
                                                            <div>가격 <span style="font-size: 18px">320,000</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 3,000원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;">
                                                                <i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;">
                                                                <i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-5">
                                            <button class="btn btn-primary">#향수</button>
                                            <div class="d-flex gap-1 mt-3 flex-wrap">
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <div class="badge bg-danger position-absolute"
                                                         style="top: 10px;left: 10px;">세일
                                                    </div>
                                                    <img src="/public/A-Module/images/향수/4.PNG" alt="건강식품" title="건강식품"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">몽블랑 익스플로러 EDP 60ml</h5>
                                                        <div>
                                                            <div class="d-flex gap-2 align-items-end">가격 <span
                                                                    class="fw-bold"
                                                                    style="font-size: 18px;color: red">93,000</span>
                                                                <del style="color: gray">103,000</del>
                                                            </div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/향수/1.PNG" alt="향수" title="향수"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">에스쁘아 솔리드 퍼퓸 4.2g</h5>
                                                        <div>
                                                            <div class="d-flex gap-2 align-items-end">가격 <span
                                                                    style="font-size: 18px">26,000</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/향수/2.PNG" alt="건강식품" title="건강식품"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">호텔도슨 향수 오드퍼퓸 75ml</h5>
                                                        <div>
                                                            <div>가격 <span style="font-size: 18px">153,000</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/향수/3.PNG" alt="건강식품" title="건강식품"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">랑방 레 플레르 EDT 90ml</h5>
                                                        <div>
                                                            <div>가격 <span style="font-size: 18px">64,500</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/향수/5.PNG" alt="건강식품" title="건강식품"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">캘빈클라인 One EDT 50ml</h5>
                                                        <div>
                                                            <div>가격 <span style="font-size: 18px">58,900</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-5">
                                            <button class="btn btn-primary">#헤어케어</button>
                                            <div class="d-flex gap-1 mt-3 flex-wrap">
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <div class="badge bg-danger position-absolute"
                                                         style="top: 10px;left: 10px;">세일
                                                    </div>
                                                    <img src="/public/A-Module/images/헤어케어/5.PNG" alt="건강식품"
                                                         title="건강식품"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">닥터포헤어 피토프레시 헤어쿨링 스프레이 150ml</h5>
                                                        <div>
                                                            <div class="d-flex gap-2 align-items-end">가격 <span
                                                                    class="fw-bold"
                                                                    style="font-size: 18px;color: red">14,400</span>
                                                                <del style="color: gray">16,000</del>
                                                            </div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/헤어케어/1.PNG" alt="건강식품"
                                                         title="건강식품"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">어노브 딥 데미지 트리트먼트 EX 더블</h5>
                                                        <div>
                                                            <div class="d-flex gap-2 align-items-end">가격 <span
                                                                    style="font-size: 18px;">29,800</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/헤어케어/2.PNG" alt="건강식품"
                                                         title="건강식품"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">려 루트젠 여성맞춤 볼륨 탈모증상케어 샴퓨 353ml</h5>
                                                        <div>
                                                            <div>가격 <span style="font-size: 18px">21,900</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/헤어케어/3.PNG" alt="건강식품"
                                                         title="건강식품"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">라보에이치 두피쿨링&노세범 샴푸 333ml</h5>
                                                        <div>
                                                            <div>가격 <span style="font-size: 18px">19,800</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card"
                                                     style="width: 20rem;border-radius: 20px; height: 120%;">
                                                    <img src="/public/A-Module/images/헤어케어/4.PNG" alt="건강식품"
                                                         title="건강식품"
                                                         style="border-radius: 20px 20px 0 0">
                                                    <div class="card-body px-4">
                                                        <h5 class="card-title">모로칸오일 헤어트리트먼트 100ml</h5>
                                                        <div>
                                                            <div>가격 <span style="font-size: 18px">19,800</span></div>
                                                            <div>
                                                                <span style="font-size: 18px">결재혜택</span> <br>
                                                                <span> &nbsp; GIFTS카드 추가 10% 할인</span> <br>
                                                                <span> &nbsp; GiftsMall 포인트 최대 1% 적립</span>
                                                            </div>
                                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원
                                                                이상
                                                                무료배송)
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                                            </button>
                                                            <button class="btn btn-primary rounded-pill"
                                                                    style="width: 120px;"><i
                                                                    class="fa-solid fa-money-bill"></i>구매하기
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <span class="fs-4 fw-bold">주문영역</span>
                                <div class="order-area border"></div>
                            </div>
                            <div>
                                <span class="fs-4 fw-bold">결제영역</span>
                                <div>총액 : <span class="noUserprice">0</span>원</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">닫기</button>
                            <button type="button" class="btn btn-primary ordered">주문하기</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body fs-2">
                    방금 비회원 <span class="receipt-id"></span>님이 <span class="receipt-price"></span>원을 결제하셨습니다!
                </div>
            </div>
        </div>
    </div>
@endsection
