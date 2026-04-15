@extends('layout')
@section('contents')
    <!--비주얼-->
    <section id="visual">
        <div class="slider">
            <div class="slide">
                <div class="visual-1">
                    <div class="graphic-1"></div>
                    <div class="graphic-2"></div>
                    <div class="visual-img"></div>
                    <div class="container">
                        <div class="visual-style">
                            <div class="number">2025</div>
                            <div class="visual-title">Better Give <br>& Take</div>
                            <div class="visual-sub-title">옴니채널 플랫폼 GIFTS로 전 세계 고객에게 선물의 <br> 가치를 높입니다.</div>
                            <div class="sub-text">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam
                                nonummy
                                <br>
                                nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
                            </div>
                            <button class="btn btn-primary rounded-pill" style="margin-top: 80px">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="visual-2">
                    <div class="graphic-1"></div>
                    <div class="graphic-2"></div>
                    <div class="visual-img"></div>
                    <div class="container">
                        <div class="visual-style">
                            <div class="number">2025</div>
                            <div class="visual-title">Life Style <br>Platforms</div>
                            <div class="visual-sub-title">고객과 가장 가까운 곳에서 고객에게 다양한 <br> 즐거움을 선물합니다.</div>
                            <div class="sub-text">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam
                                nonummy
                                <br>
                                nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
                            </div>
                            <button class="btn btn-primary rounded-pill" style="margin-top: 80px">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="visual-3">
                    <div class="graphic-1"></div>
                    <div class="graphic-2"></div>
                    <div class="visual-img"></div>
                    <div class="container">
                        <div class="visual-style">
                            <div class="number">2025</div>
                            <div class="visual-title">Online <br>PLAYGROUND</div>
                            <div class="visual-sub-title">업계 최초 당일 배송 서비스인 '오늘드림'으로 고객 <br> 니즈 충족과 고객 경험을 혁신합니다.</div>
                            <div class="sub-text">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam
                                nonummy
                                <br>
                                nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
                            </div>
                            <button class="btn btn-primary rounded-pill" style="margin-top: 80px">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="visual-4">
                    <div class="graphic-1"></div>
                    <div class="graphic-2"></div>
                    <div class="visual-img"></div>
                    <div class="container">
                        <div class="visual-style">
                            <div class="number">2025</div>
                            <div class="visual-title">Better Give <br>& Take</div>
                            <div class="visual-sub-title">옴니채널 플랫폼 GIFTS로 전 세계 고객에게 선물의 <br> 가치를 높입니다.</div>
                            <div class="sub-text">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam
                                nonummy
                                <br>
                                nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
                            </div>
                            <button class="btn btn-primary rounded-pill" style="margin-top: 80px">READ MORE</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--판매상품-->
    <section id="sale">
        <div class="graphic-1"></div>
        <div class="graphic-2"></div>
        <div class="container">
            <div class="position-absolute" style="top: 20%;">
                <div class="title-style">
                    <div class="en-title">SALE-PRODUCT</div>
                    <div class="sub-title">판매상품</div>
                </div>
                <div>
                    <div>
                        <input type="radio" name="sale" id="sale1" hidden="hidden" checked>
                        <input type="radio" name="sale" id="sale2" hidden="hidden">
                        <input type="radio" name="sale" id="sale3" hidden="hidden">
                        <input type="radio" name="sale" id="sale4" hidden="hidden">
                        <input type="radio" name="sale" id="sale5" hidden="hidden">
                        <div class="control-btn gap-3 w-100 mt-5">
                            <label for="sale1">건강식품</label>
                            <label for="sale2">디지털</label>
                            <label for="sale3">팬시</label>
                            <label for="sale4">향수</label>
                            <label for="sale5">헤어케어</label>
                        </div>
                        <div class="category-box mt-3">
                            <div class="content-arr">
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
                                    <div class="badge bg-danger position-absolute" style="top: 10px;left: 10px;">세일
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-arr">
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-arr">
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 3,000원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 3,000원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-arr">
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-arr">
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
                                    <img src="/public/A-Module/images/헤어케어/1.PNG" alt="건강식품" title="건강식품"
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
                                    <img src="/public/A-Module/images/헤어케어/2.PNG" alt="건강식품" title="건강식품"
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-money-bill"></i>구매하기
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="width: 20rem;border-radius: 20px; height: 120%;">
                                    <img src="/public/A-Module/images/헤어케어/3.PNG" alt="건강식품" title="건강식품"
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
                                            <div style="font-size: 14px;color: gray">* 2,500원 (20,000원 이상 무료배송)</div>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
                                                    class="fa-solid fa-shopping-cart"></i>장바구니
                                            </button>
                                            <button class="btn btn-primary rounded-pill" style="width: 120px;"><i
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
        </div>
    </section>

    <!--공지사항-->
    <section id="notice">
        <div class="container">
            <div style="margin-top: 100px;">
                <div class="en-title">NOTICE</div>
                <div class="sub-title">공지사항</div>
            </div>

            <div class="d-flex justify-content-center align-items-center flex-wrap">
                <div>
                    <div class="btn-group">
                        <a {{--href="{{'index', ['sort'=>'asc']}}" --}}class="btn btn-primary">오름차순</a>
                        <a {{-- href="{{'index', ['sort'=>'desc']}}"--}} class="btn btn-primary">내림차순</a>
                    </div>

                    <div class="btn-group">
                        <a {{-- href="{{'index', ['type'=>'일반']}}"--}} class="btn btn-primary">일반</a>
                        <a {{--href="{{'index', ['type'=>'이벤트']}}"--}} class="btn btn-primary">이벤트</a>
                        <a {{--href="{{'index', ['type'=>'']}}"--}} class="btn btn-primary">전체</a>
                    </div>
                </div>
                <div class="notice-list d-flex justify-content-between flex-wrap gap-3" style="margin-top: 100px;">
                    @foreach($notice as $n)
                        <div class="card" style="width: 40rem;padding: 15px">
                            <div class="badge {{$n->type === '일반' ? 'bg-primary' : 'bg-warning'}}"
                                 style="width: 60px; height: 20px;">{{$n->type}}</div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{$n->title}}</h5>
                                <h6 class="d-flex justify-content-end card-subtitle mb-2 text-body-secondary">{{$n->date}}</h6>
                            </div>
                        </div>
                    @endforeach
                    <div class="notice-control gap-3 d-flex align-items-center" style="margin-top: 50px;">
                        @if($notice->onFirstPage())
                            <button class="btn btn-outline-primary" disabled>이전</button>
                        @else
                            <a href="{{$notice->previousPageUrl()}}" class="btn btn-outline-primary">이전</a>
                        @endif
                        <span class="page-num">{{$notice->currentPage()}} / {{$notice->lastPage()}}</span>
                        @if($notice->hasMorePages())
                            <a href="{{$notice->nextPageUrl()}}" class="btn btn-outline-primary">다음</a>
                        @else
                            <button class="btn btn-outline-primary" disabled>다음</button>
                        @endif
                    </div>
                </div>
            </div>
    </section>
    <!--제휴문의-->
    <section id="request">
        <div class="container">
            <div>
                <div class="ko-title">상품입점/제휴문의</div>
            </div>
            <div class="card-list d-flex justify-content-between" style="margin-top: 100px;">
                <div class="request-card d-flex justify-content-center align-items-center">
                    <div class="text-white d-flex flex-column align-items-center gap-2"><i
                            class="fa-solid fa-phone fs-1"></i><span class="fs-4 fw-bold">상품입점/제휴문의</span></div>
                </div>
                <div class="request-card d-flex justify-content-center align-items-center">
                    <div class="text-white d-flex flex-column align-items-center gap-2"><i
                            class="fa-solid fa-computer fs-1"></i><span class="fs-4 fw-bold">문의결과조회</span></div>
                </div>
                <div class="request-card d-flex justify-content-center align-items-center">
                    <div class="text-white d-flex flex-column align-items-center gap-2"><i
                            class="fa-solid fa-pen fs-1"></i><span
                            class="fs-4 fw-bold">전자계약시스템</span></div>
                </div>
                <div class="request-card d-flex justify-content-center align-items-center">
                    <div class="text-white d-flex flex-column align-items-center gap-2"><i
                            class="fa-solid fa-users fs-1"></i><span class="fs-4 fw-bold">파트너시스템</span></div>
                </div>
            </div>
            <div class="text-center" style="color: #666; margin-top: 50px;">
                대한민국 No.1 <br>
                GIFTS:Mall과 함께 할 WIN-WIN 파트너를 찾습니다. <br>
                제휴사의 많은 지원을 기다립니다.
            </div>
            <div class="list">
                <div class="d-flex justify-content-center align-items-center flex-wrap">
                    <div class="notice-list d-flex justify-content-between flex-wrap gap-3" style="margin-top: 100px;">
                        <div class="card" style="width: 40rem;padding: 15px">
                            <div class="badge bg-danger" style="width: 60px; height: 20px;">1단계</div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">임시회원가입</h5>
                                <h6 class="d-flex card-subtitle mb-2 text-body-secondary">미거래 업체는 임시회원 가입/로그인 후 상담신청을 하실
                                    수
                                    있습니다.</h6>
                            </div>
                        </div>
                        <div class="card" style="width: 40rem;padding: 15px">
                            <div class="badge bg-danger" style="width: 60px; height: 20px;">2단계</div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">온라인상담</h5>
                                <h6 class="d-flex card-subtitle mb-2 text-body-secondary">GIFTS:Mall
                                    입점/제휴를 위해서는 온라인 상담이 선행되어야 합니다. 상담 문의 후 사이트를 통해 결과를 안내해 드립니다.6</h6>
                            </div>
                        </div>
                        <div class="card" style="width: 40rem;padding: 15px">
                            <div class="badge bg-danger" style="width: 60px; height: 20px;">3단계</div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">방문상담</h5>
                                <h6 class="d-flex card-subtitle mb-2 text-body-secondary">온라인 상담이 긍정적일
                                    경우, 담당MD/제휴담당자와 구체적인 상담을 진행하게 됩니다.</h6>
                            </div>
                        </div>
                        <div class="card" style="width: 40rem;padding: 15px">
                            <div class="badge bg-danger" style="width: 60px; height: 20px;">4단계</div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">품평회</h5>
                                <h6 class="d-flex card-subtitle mb-2 text-body-secondary">공정한 평가를 위해
                                    상품력, 기획력, 영업력, 판촉력 등의 항목을 기준으로 내부 품평회를 진행합니다.</h6>
                            </div>
                        </div>
                        <div class="card" style="width: 40rem;padding: 15px">
                            <div class="badge bg-danger" style="width: 60px; height: 20px;">5단계</div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">신용평가</h5>
                                <h6 class="d-flex card-subtitle mb-2 text-body-secondary">입점확정 협력사의 경우
                                    신뢰있는 거래를 위해 신용평가를 받고 있습니다.</h6>
                            </div>
                        </div>
                        <div class="card" style="width: 40rem;padding: 15px">
                            <div class="badge bg-danger" style="width: 60px; height: 20px;">6단계</div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">계약체결</h5>
                                <h6 class="d-flex card-subtitle mb-2 text-body-secondary">전자계약서(또는
                                    수기계약서)를 통해 거래계약서와 관련서류를 작성하시면 입점절차가 완료됩니다.</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
