<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>GIFTS:Mall</title>
    <link rel="stylesheet" href="/public/public/vendor/bootstrap-5.3.2-dist/css/bootstrap.css">
    <link rel="stylesheet" href="/public/public/vendor/fontawesome-free-6.7.2-web/css/all.css">
    <link rel="stylesheet" href="/public/public/css/style.css">
    <script src="/public/public/vendor/jquery-3.7.1.min.js"></script>
    <script src="/public/public/vendor/bootstrap-5.3.2-dist/js/bootstrap.bundle.js"></script>
    <script src="/public/public/vendor/jquery-ui-1.13.3.custom/jquery-ui.js"></script>
    <script src="/public/public/js/script.js"></script>
</head>
<body>
<!--로딩애니메이션-->
{{--<div id="loading">
    <div class="spinner-border text-info"></div>
    <span class="text-info">...Loading</span>
</div>--}}
<!--헤더-->
<header>
    <div class="container">
        <div class="head d-flex justify-content-between align-items-center px-3">
            <a href="{{route('index')}}"><img src="/public/symbol/logo.png" title="logo" alt="logo"
                                              style="width: 120px"></a>
            <div class="d-flex justify-content-between align-items-center" style="width: 500px;">
                <a href="{{route('introduce')}}" class="link">소개</a>
                <div class="depth">
                    <a href="{{route('all.page')}}" class="link">판매상품</a>
                    <div class="depth-menu">
                        <a href="{{route('all.page')}}" class="text-black sub-link">전체상품</a>
                        <a href="{{route('popular.page')}}" class="text-black sub-link">인기상품</a>
                    </div>
                </div>
                <a href="#" class="link">가맹점</a>
                <a href="{{route('cart.page')}}" class="link">장바구니</a>
            </div>
            <div class="d-flex gap-3 align-items-center" style="width: 360px">
                <a href="{{route('cart.page')}}" class="link">장바구니</a>
                @if(auth()->user())
                    <a href="{{route('logout')}}" class="btn btn-warning rounded-pill text-white">로그아웃</a>
                @else
                    <button type="button" class="btn btn-warning text-white rounded-pill" data-bs-toggle="modal"
                            data-bs-target="#loginModal">
                        로그인
                    </button>

                    <button type="button" class="btn btn-warning text-white rounded-pill" data-bs-toggle="modal"
                            data-bs-target="#registerModal">회원가입
                    </button>
                @endif
                @auth
                    @if(auth()->user()->userid === 'admin')
                        <div class="depth">
                            <a href="#" class="link">관리자</a>
                            <div class="depth-menu">
                                <a href="{{route('notice.page')}}" class="text-black sub-link">공지사항관리</a>
                                <a href="{{route('all.manage.page')}}" class="text-black sub-link">전체상품관리</a>
                            </div>
                        </div>
                        <a href="{{route('member')}}" class="link">회원관리</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</header>
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="registerModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{route('register')}}" method="post">
                <div class="modal-body">
                    <div>
                        <span>ID</span>
                        <input type="text" class="form-control" name="userid">
                    </div>
                    <div>
                        <span>pw</span>
                        <input type="password" class="form-control" name="pw">
                    </div>
                    <div>
                        <span>name</span>
                        <input type="text" class="form-control" name="name">
                    </div>
                    <div>
                        <span>email</span>
                        <input type="email" class="form-control" name="email">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">닫기</button>
                    <button type="submit" class="btn btn-primary">회원가입</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="loginModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{route('login')}}" method="post">
                <div class="modal-body">
                    <div>
                        <span>ID</span>
                        <input type="text" class="form-control" name="userid">
                    </div>
                    <div>
                        <span>pw</span>
                        <input type="password" class="form-control" name="pw">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">닫기</button>
                    <button type="submit" class="btn btn-primary">로그인</button>
                </div>
            </form>
        </div>
    </div>
</div>
@yield('contents')
@if(session()->has('msg'))
    <script>alert('{{session()->get('msg')}}')</script>
@endif
@if($errors->any())
    <script>alert('{{$errors->first()}}')</script>
@endif

<!--푸터-->
<footer>
    <div class="container w-100 h-100 d-flex justify-content-between ">
        <div style="margin-top: 50px;">
            <img src="/public/symbol/logo.png" alt="로고" title="로고" style="width: 180px;">
        </div>
        <div class="d-flex justify-content-center align-items-center">
            <div>
                <div style="font-size: 20px">개인정보처리방침 | 이용약관.법적고지 | 청소년보호방침 | 이메일무단수집거부 | 사이트맵 | 채용</div>
                <div style="margin-top: 40px;">
                    <div class="fw-bold" style="font-size: 18px">지방은행구매안전서비스</div>
                    <div class="mt-2">GIFTS:Mall은 현금 결제한 금액에 대해 지방은행과 채무지급보증 계약을 체결하여 <br>안전한 거래를 보장하고 있습니다</div>
                    <div class="mt-4" style="font-size: 15px">서비스 가입사실 확인 ></div>
                </div>
                <div style="font-size: 14px">
                    <div class="text-center">
                        주소 : 서울특별시 용산구 한강대로 123, 40층 <br>
                        본사 대표전화 : 02-123-4567 | GIFTS:Mall 가맹상담전화 : 02-123-4568
                    </div>
                    <div style="font-size: 16px" class="text-center mt-3">
                        COPYRIGHTⓒ 2024 GIFTS:MALL KOREA INC. ALL RIGHTS RESERVED
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center">
            <div>
                <div>
                    <div class="fw-bold" style="font-size: 17px">고객센터 이용안내</div>
                    <div class="mt-3">
                        - 온라인몰 고객센터 1580-8282 <br>
                        - 매장고객센터 1577-8254
                    </div>
                </div>
                <div class="mt-4">
                    <div class="fw-bold" style="font-size: 17px">고객센터 운영시간</div>
                    <div class="mt-1">[평일 09:00 - 18:00]</div>
                </div>
                <div class="mt-3">
                    주말 및 공휴일은 1:1문의하기를 이용해주세요. <br>
                    업무가 시작되면 바로 처리해드립니다.
                </div>
                <div class="d-flex gap-3 mt-3">
                    <i class="fa-brands fa-instagram-square fs-2"></i>
                    <i class="fa-brands fa-facebook-square fs-2"></i>
                    <i class="fa-brands fa-discord fs-2"></i>
                    <i class="fa-brands fa-youtube-square fs-2"></i>
                    <i class="fa-brands fa-line fs-2"></i>
                </div>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
