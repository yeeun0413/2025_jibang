@extends('layout')
@section('contents')
    <section id="manage">
        <div class="container">
            <div>
                <button type="button" class="btn btn-primary rounded-pill all-btn" data-bs-toggle="modal"
                        data-bs-target="#goodsAddModal">
                    공지사항추가
                </button>
            </div>
            <div class="card-list gap-1">
                @foreach(\App\Models\Product::all() as $goods)
                    <div class="card" style="width:283px;border-radius: 20px; height: 120%;">
                        @if($goods->discount)
                            <div class="badge bg-danger position-absolute"
                                 style="top: 10px;left: 10px;">
                                세일
                            </div>
                        @endif
                        <img src="/public/A-Module/images/{{$goods->photo}}" alt="건강식품" title="건강식품"
                             style="border-radius: 20px 20px 0 0;height: 200px;">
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
                            <span>등록시간 :{{date_format($goods->updated_at, 'Y.m.d')}}</span>
                            <div class="d-flex gap-2">
                                <a href="{{route('goodsModifyPage', $goods->id)}}" class="btn btn-success rounded-pill">
                                    수정
                                </a>
                                <a href="{{route('delete', $goods->id)}}" class="btn btn-danger rounded-pill">삭제</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <div class="modal fade" id="goodsAddModal" tabindex="-1" aria-labelledby="goodsAddModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="goodsAddModalLabel">굿즈 추가하기</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('goods.create')}}" method="post">
                    <div class="modal-body">
                        <div>
                            <span>category</span>
                            <select name="category" class="form-select">
                                <option value="건강식품">건강식품</option>
                                <option value="디지털">디지털</option>
                                <option value="팬시">팬시</option>
                                <option value="향수">향수</option>
                                <option value="헤어케어">헤어케어</option>
                            </select>
                        </div>
                        <div>
                            <span>photo</span>
                            <input type="file" class="form-control " name="photo">
                        </div>
                        <div>
                            <span>title</span>
                            <input type="text" class="form-control" name="title">
                        </div>
                        <div>
                            <span>price</span>
                            <input type="text" class="form-control" name="price">
                        </div>
                        <div>
                            <span>sale</span>
                            <select name="discount" class="form-select">
                                <option value=""></option>
                                <option value="10">10%</option>
                                <option value="20">20%</option>
                                <option value="30">30%</option>
                            </select>
                        </div>
                        <div>
                            <span>delivery</span>
                            <input type="text" class="form-control" name="deli">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">추가하기</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
