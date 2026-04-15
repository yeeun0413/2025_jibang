let data = [
    {name: '행복신뢰', image: '신뢰혁신', text: '고객신뢰를 바탕으로 행복한 사회를 추구하는 글로벌 기업'},
    {name: '가치나눔', image: '나눔혁신', text: '기업의 가치 혁신의 출발은 나눔을 시작으로 고객 가치를 탐험한다.'},
    {name: '환경선도', image: '환경혁신', text: '세계 기후변화 대응을 위해 100% 재생에너지로 생산된 제품만 선별한다.'},
    {name: '미래혁신', image: '미래혁신', text: '다른 생각 다른 미래, 플랫폼 기반의 글로벌 미래 혁신을 선도한다.'},
    {name: '정보보안', image: '보안혁신', text: '글로벌 수준의 개인정보보호 및 보안 체계를 유지한다.'},
]

$(() => {
    init();
    event();
})

const init = () => {
    setImage();
}
const setImage = () => {
    data.forEach((e, i) => {
        // language=HTML
        $('.motto').append(`
            <div class="image-arr h-100 border" style="width: 275px;">
                ${data.map(e => `<img src="../../B-Module/${e.image}.jpg" alt="모토이미지" title="모토이미지">`)}
                <div class="image-title">${e.name}</div>
            </div>
        `);
    })
}


/*const over = () => {

}

const out = () => {

}*/

const play = ({currentTarget}) => {
    const tg = $(currentTarget)
    const video = $('video')[0];

    tg.data('type') === 'play' ? tg.data('type', 'stop') : tg.data('type', 'play');
    tg.data('type') === 'play' ? video.play() : video.pause();
    tg.data('type') === 'play' ? tg.removeClass('fa-play').addClass('fa-pause') : tg.removeClass('fa-pause').addClass('fa-play');
}

const stop = () => {
    const video = $('video')[0];
    video.currentTime = 0;
    video.playbackRate = 1;
    video.pause();
    $('.play').removeClass('fa-pause').addClass('fa-play');
    $('.play').data('type', 'stop');
}

const back = () => {
    const video = $('video')[0];
    const time = video.currentTime;
    video.currentTime = time - 10;
}

const go = () => {
    const video = $('video')[0];
    const time = video.currentTime;
    video.currentTime = time + 10;
}

const slow = () => {
    const video = $('video')[0];
    video.playbackRate -= 0.1
}

const fast = () => {
    const video = $('video')[0];
    video.playbackRate += 0.1
}

const original = () => {
    const video = $('video')[0];
    video.playbackRate = 1;
}

const repeat = ({currentTarget}) => {
    const tg = $(currentTarget);
    const video = $('video')[0];

    tg.data('type') === 'true' ? video.loop() : video.loop();
    tg.data('type') === 'true' ? tg.text('반복끄기') : tg.text('반복하기');
    tg.data('type') === 'true' ? tg.data('type', 'false') : tg.data('type', 'true');
}

const modal_open = () => {
    let text_arr = 'qwertyuiopoasdfghjklzxcvbnmm1234567890'.split('');
    let text = '';

    for (let i = 0; i < 6; i++) {
        const ran = Math.floor(Math.random() * text_arr.length);
        text += text_arr[ran];
    }

    $('.noUserId').text(text);
    $('#exampleModal').modal('show');
}

const modal_close = () => {
    $('#exampleModal').modal('hide');

    const name = $('.noUserId').text();
    const price = $('.noUserprice').text();

    $('.receipt-id').text(name);
    $('.receipt-price').text(price);

    $('#receiptModal').modal('show');

    setTimeout(() => {
        $('#receiptModal').modal('hide')
    }, 3000)
}

const event = () => {
    $(document)
        /*.on('mouseover', '.image-arr', over)
        .on('mouseout', '.image-arr', out)*/
        .on('click', '.play', play)
        .on('click', '.stop', stop)
        .on('click', '.back', back)
        .on('click', '.go', go)
        .on('click', '.slow', slow)
        .on('click', '.fast', fast)
        .on('click', '.origin', original)
        .on('click', '.repeat', repeat)
        // .on('click', '.autoplay', auto)
        .on('click', '.noUser', modal_open)
        .on('click', '.ordered', modal_close)
}
