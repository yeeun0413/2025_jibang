<?php

namespace Database\Seeders;

use App\Models\Notice;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $salt = Str::random(32);
        $pw = hash('sha256', $salt.'1111');

        User::create([
            'userid' => 'admin',
            'pw' => $pw,
            'name' => 'manage',
            'email' => 'admin@gmail.com',
            'salt' => $salt,
        ]);

        $notice = [['type'=>'일반', 'title' => '파주가람점 리뉴얼로 인한 영업 중단 안내', 'date' => '2024.07.22'],
            ['type'=>'이벤트', 'title' => '<사적인TMI> EP.50 아비브 이벤트 당첨자 발표', 'date' => '2024.07.31'],
            ['type'=>'일반', 'title' => '하월곡점 폐점으로 인한 영업종료 안내', 'date' => '2024.07.22'],
            ['type'=>'일반', 'title' => '[공지] 개인정보 처리방침 개정 안내 (v11.7)', 'date' => '2024.06.27'],
            ['type'=>'이벤트', 'title' => '셔터브리티 3기 대상자 발표', 'date' => '2024.06.18'],

            ['type'=>'이벤트', 'title' => '[기프트몰라이브 - 기프트몰마켓 : 닥터지]이벤트 당첨자 발표', 'date' => '2024.07.16'],
            ['type'=>'이벤트', 'title' => '[기프트몰라이브 - 기프트몰마켓]이벤트 당첨자 발표', 'date' => '2024.07.30'],
            ['type'=>'이벤트', 'title' => '5월 [리액션 받으면 리워드 드려요] 이벤트 당첨자발표', 'date' => '2024.06.14'],
            ['type'=>'일반', 'title' => '포항장성점 리뉴얼로 인한 영업 중단 안내', 'date' => '2024.07.28'],
            ['type'=>'일반', 'title' => '현대아울렛가산점 리로케이션으로 인한 영업 중단 안내', 'date' => '2024.07.15'],

            ['type'=>'이벤트', 'title' => '<마이프레셔스 Vol.26 불레따리편> 이벤트 당첨자 발표', 'date' => '2024.07.12'],
            ['type'=>'이벤트', 'title' => '24년 7월 <헬스+출석체크인> 이벤트 당첨자 공지', 'date' => '2024.08.08'],
            ['type'=>'일반', 'title' => '양평점 리로케이션으로 인한 영업 중단 안내', 'date' => '2024.07.31'],
            ['type'=>'일반', 'title' => '현대백화점울산동구점 리뉴얼로 인한 영업 중단 안내', 'date' => '2024.07.27'],
            ['type'=>'일반', 'title' => '안산월피공원점 리뉴얼로 인한 영업 중단 안내', 'date' => '2024.07.15'],

            ['type'=>'이벤트', 'title' => '7월 [기프트몰TV 보러갈래?] 이벤트 당첨자 발표', 'date' => '2024.08.07'],
            ['type'=>'이벤트', 'title' => '<2406_컬러업 챌린지> 이벤트 당첨자 발표', 'date' => '2024.07.12'],
            ['type'=>'일반', 'title' => '[공지] 개인정보 처리방침 개정 안내 (v11.8)', 'date' => '2024.07.25'],
            ['type'=>'이벤트', 'title' => '[기프트몰세일라이브 - 구매응모]이벤트 당첨자 발표', 'date' => '2024.07.24'],
            ['type'=>'이벤트', 'title' => '[기프트몰라이브 - 쇼케이스 : 바이오힐보]이벤트 당첨자 발표', 'date' => '2024.07.10'],

            ['type'=>'일반', 'title' => '양주옥정점 리뉴얼로 인한 영업 중단 안내', 'date' => '2024.07.10'],
            ['type'=>'이벤트', 'title' => '6월 [리액션 받으면 리워드 드려요] 이벤트 당첨자발표', 'date' => '2024.07.08'],
            ['type'=>'일반', 'title' => '[공지] 개인정보 처리방침 개정 안내 (v11.6)', 'date' => '2024.03.28'],
            ['type'=>'일반', 'title' => '[공지] 위치기반서비스 이용약관 개정 안내', 'date' => '2024.01.16'],
            ['type'=>'일반', 'title' => '광양중마점 리뉴얼로 인한 영업 중단 안내', 'date' => '2024.07.07'],

            ['type'=>'일반', 'title' => '[공지] 고정형 영상정보처리기기 운영/관리 방침 개정 안내', 'date' => '2024.06.27'],
            ['type'=>'일반', 'title' => '딘토 이벤트 조기 종료 안내', 'date' => '2024.08.05'],
            ['type'=>'이벤트', 'title' => '5월 [그럼 해봐, 셔터브리티] 포스터 인증 당첨자 안내', 'date' => '2024.06.17'],
            ['type'=>'일반', 'title' => '청주 타운 리뉴얼로 인한 영업 중단 안내', 'date' => '2024.06.06'],
            ['type'=>'일반', 'title' => '[배송안내] 8/14(수)~8/15(목) 택배사 휴무 관련', 'date' => '2024.08.06'],

            ['type'=>'일반', 'title' => '[공지] 위치기반서비스 이용약관 개정 안내', 'date' => '2024.05.31']
        ];
        foreach($notice as $n) {
            Notice::create($n);
        }

        $goods = [
            [
                'category' => '건강식품',
                'photo' => '건강식품/1.PNG',
                'title' => '이뮨 멀티비타민&미네랄',
                'price' => '75000',
                'discount' => '10000',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '건강식품',
                'photo' => '건강식품/2.PNG',
                'title' => '센트룸',
                'price' => '27000',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '건강식품',
                'photo' => '건강식품/3.PNG',
                'title' => '닥터브라이언',
                'price' => '2000',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '건강식품',
                'photo' => '건강식품/4.PNG',
                'title' => '액티브 멀티포맨',
                'price' => '30000',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '건강식품',
                'photo' => '건강식품/5.PNG',
                'title' => '네이처메이드B12',
                'price' => '30000',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '디지털',
                'photo' => '디지털/1.PNG',
                'title' => 'PANTONE PD충전 보조배터리',
                'price' => '24400',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '디지털',
                'photo' => '디지털/2.PNG',
                'title' => 'Bowie D05 무선 블루투스 5.3 헤드셋 ',
                'price' => '36900',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '디지털',
                'photo' => '디지털/3.PNG',
                'title' => '독거미 F99 기계식 키보드',
                'price' => '70750',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '디지털',
                'photo' => '디지털/4.jpg',
                'title' => '파이널마우스 스타라이트12 페가수스 미디엄',
                'price' => '1254000',
                'discount' => '125400',
                'delivery' => '3,000원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '디지털',
                'photo' => '디지털/5.PNG',
                'title' => '보이저5200 블루투스 이어폰',
                'price' => '146000',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '팬시',
                'photo' => '팬시/1.PNG',
                'title' => '명품 자동 장우산',
                'price' => '31600',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '팬시',
                'photo' => '팬시/2.PNG',
                'title' => '14K 윙블링 원터치 링 귀걸이(주문제작)',
                'price' => '250000',
                'delivery' => '3,000원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '팬시',
                'photo' => '팬시/3.PNG',
                'title' => '14K 윙블링 메르시 목걸이(주문제작)',
                'price' => '265000',
                'delivery' => '3,000원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '팬시',
                'photo' => '팬시/4.PNG',
                'title' => '게이밍 이어폰 VJJB NI',
                'price' => '38900',
                'discount' => '10000',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '팬시',
                'photo' => '팬시/5.PNG',
                'title' => '인스탁스 미니 에보',
                'price' => '320000',
                'delivery' => '3,000원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '향수',
                'photo' => '향수/1.PNG',
                'title' => '에스쁘아 솔리드 퍼퓸 4.2g',
                'price' => '26000',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '향수',
                'photo' => '향수/2.PNG',
                'title' => '호텔도슨 향수 오드퍼퓸 75ml',
                'price' => '153000',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '향수',
                'photo' => '향수/3.PNG',
                'title' => '랑방 레 플레르 EDT 90ml',
                'price' => '64500',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '향수',
                'photo' => '향수/4.PNG',
                'title' => '몽블랑 익스플로러 EDP 60ml',
                'price' => '103000',
                'discount' => '10000',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '향수',
                'photo' => '향수/5.PNG',
                'title' => '캘빈클라인 One EDT 50ml',
                'price' => '58900',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '헤어케어',
                'photo' => '헤어케어/1.PNG',
                'title' => '어노브 딥 데미지 트리트먼트 EX 더블',
                'price' => '29800',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '헤어케어',
                'photo' => '헤어케어/2.PNG',
                'title' => '려 루트젠 여성맞춤 볼륨 탈모증상케어 샴퓨 353ml',
                'price' => '21900',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '헤어케어',
                'photo' => '헤어케어/3.PNG',
                'title' => '라보에이치 두피쿨링&노세범 샴푸 333ml',
                'price' => '19800',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '헤어케어',
                'photo' => '헤어케어/4.PNG',
                'title' => '모로칸오일 헤어트리트먼트 100ml',
                'price' => '52200',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],
            [
                'category' => '헤어케어',
                'photo' => '헤어케어/5.PNG',
                'title' => '닥터포헤어 피토프레시 헤어쿨링 스프레이 150ml',
                'price' => '16000',
                'discount' => '1600',
                'delivery' => '2,500원 (20,000원 이상 무료배송)',
            ],

        ];

        foreach($goods as $g) {
            Product::create($g);
        }
    }
}
