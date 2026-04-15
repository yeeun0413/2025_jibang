@extends('layout')
@section('contents')
    <section class="container vw-100 vh-100 d-flex justify-content-center align-items-center">
        <form action="{{route('goodsModify', $goods->id)}}" method="post">
            <div style="width: 400px;">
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
                <div class="d-flex flex-column">
                    <span>photo</span>
                    <img src="/public/A-Module/images/{{$goods->photo}}" style="width: 80px;border-radius: 100px"
                         alt="photo" title="photo">
                    <input type="file" class="form-control " name="photo">
                </div>
                <div>
                    <span>title</span>
                    <input type="text" class="form-control" name="title" value="{{$goods->title}}">
                </div>
                <div>
                    <span>price</span>
                    <input type="text" class="form-control" name="price" value="{{$goods->price}}">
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
                    <input type="text" class="form-control" name="deli" value="{{$goods->delivery}}">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">수정하기</button>
                </div>
            </div>
        </form>
    </section>
@endsection
