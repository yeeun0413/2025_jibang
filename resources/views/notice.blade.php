@extends('layout')
@section('contents')
    <section id="notice-page">
        <div class="container">
            <div>
                <button type="button" class="btn btn-primary rounded-pill notice-btn" data-bs-toggle="modal"
                        data-bs-target="#noticeaddModal">
                    공지사항추가
                </button>
            </div>
            {{--공지 뿌리기--}}
            <div class="notice-list">
                @foreach(\App\Models\Notice::all()->sortByDesc('id') as $n)
                    <div class="card" style="width: 40rem;padding: 15px;height: 180px;">
                        <div class="badge {{$n->type === '일반' ? 'bg-primary' : 'bg-warning'}}"
                             style="width: 60px; height: 20px;">{{$n->type}}</div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{$n->title}}</h5>
                            <h6 class="d-flex justify-content-end card-subtitle mb-2 text-body-secondary">{{$n->date}}</h6>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#noticeModifyModal">
                                    수정
                                </button>
                                <a href="{{route('notice.delete', $n->id)}}" class="btn btn-danger">삭제</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="modal fade" id="noticeaddModal" tabindex="-1" aria-labelledby="noticeaddModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="noticeaddModalLabel">공지사항 추가</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{route('notice.add')}}" method="post">
                            <div class="modal-body">
                                <div>
                                    <span>type</span>
                                    <select name="type" class="form-select">
                                        <option value="일반">일반</option>
                                        <option value="이벤트">이벤트</option>
                                    </select>
                                </div>
                                <div>
                                    <span>title</span>
                                    <input type="text" class="form-control" name="title">
                                </div>
                                <div>
                                    <span>date</span>
                                    <input type="date" class="form-control" name="date">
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
        </div>
        <div class="modal fade" id="noticeModifyModal" tabindex="-1" aria-labelledby="noticeModifyModalLabel"
             aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="noticeModifyModalLabel">공지사항 수정하기</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div>
                            <span>type</span>
                            <select name="type" class="form-select">
                                <option value="일반">일반</option>
                                <option value="이벤트">이벤트</option>
                            </select>
                        </div>
                        <div>
                            <span>title</span>
                            <input type="text" class="form-control" name="title">
                        </div>
                        <div>
                            <span>date</span>
                            <input type="date" class="form-control" name="date">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">수정하기</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
