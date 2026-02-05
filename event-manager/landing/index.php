<?php
$isPc = true;
if(preg_match('/(iPhone|iPod|iPad|Android|Windows CE|BlackBerry|Symbian|Windows Phone|webOS|Opera Mni|Opera Mobi|POLARIS|IEMobile|lgtelecom|nokia|SonyEricsson|LG|SAMSUNG|Samsung)/i',$_SERVER['HTTP_USER_AGENT'])){
    $isPc = false;
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WinPlug 솔루션: 쉽고 빠른 이벤트 생성기</title>
    <link rel="icon" type="image/x-icon" href="/assets/favicon.ico">
    <link href="https://cdn.jsdelivr.net/gh/projectnoonnu/noonfonts_2001@1.1/GmarketSansMedium.woff" rel="stylesheet" type="font/woff">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .text-secondary-point { color:#667eea; }
        .copy-btn { cursor:pointer; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="#hero">Win<span class="text-secondary-point">Plug</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="navbarNav" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="#games">게임 유형</a></li>
                <li class="nav-item"><a class="nav-link" href="#analytics">실시간 분석</a></li>
                <li class="nav-item"><a class="nav-link" href="#demo">라이브 데모</a></li>
                <li class="nav-item"><a class="nav-link" href="#pricing">가격 플랜</a></li>
                <li class="nav-item"><a class="btn btn-secondary ms-lg-3 mt-2 mt-lg-0 py-2 px-3" href="#signup">무료 체험 시작</a></li>
            </ul>
        </div>
    </div>
</nav>

<section id="hero" class="hero-section pt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto text-center mt-5 pt-5">
                <h1 class="fw-bolder mb-4">
                    재미와 데이터, 두 마리 토끼를 잡는 <br><span class="text-secondary-point">고객 참여 극대화 & 성과 분석</span> 솔루션
                </h1>
                <p class="lead mb-5 opacity-75">
                    스크래치, 룰렛 등 인기 게임을 코딩 없이 삽입하고, <strong>실시간 데이터</strong>로 마케팅 성과를 최적화하세요.
                </p>
                <div class="d-grid gap-2 d-sm-inline-flex justify-content-center">
                    <a href="#signup" class="btn btn-warning btn-lg shadow px-5 py-3 fw-bold mb-3 mb-sm-0 me-sm-3">14일 무료 체험</a>
                    <a href="#analytics" class="btn btn-outline-dark btn-lg px-5 py-3 fw-bold">성과 분석 보기</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="games" class="section-padding">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">클릭 몇 번으로 고객을 사로잡는 다양한 이벤트</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card p-4 shadow-sm">
                    <i class="bi bi-gift-fill fs-2 text-warning mb-3"></i>
                    <h3 class="text-secondary-point fw-bold mt-3 fs-5">스크래치 쿠폰</h3>
                    <p class="text-muted small">즉각적인 보상 심리를 자극해 신규 고객의 참여율과 재방문율을 높입니다.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card p-4 shadow-sm">
                    <i class="bi bi-arrow-repeat fs-2 text-success mb-3"></i>
                    <h3 class="text-secondary-point fw-bold mt-3 fs-5">행운의 룰렛</h3>
                    <p class="text-muted small">다양한 경품과 시각적 재미로 체류 시간을 늘리고 회원가입을 유도합니다.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card p-4 shadow-sm">
                    <i class="bi bi-trophy-fill fs-2 text-danger mb-3"></i>
                    <h3 class="text-secondary-point fw-bold mt-3 fs-5">슬롯머신</h3>
                    <p class="text-muted small">고객의 몰입도를 극대화하는 고관여형 이벤트입니다.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card p-4 bg-light shadow-sm">
                    <i class="bi bi-sliders fs-2 text-dark mb-3"></i>
                    <h3 class="text-dark fw-bold mt-3 fs-5">정교한 확률 관리</h3>
                    <p class="text-muted small">경품별 확률과 수량을 자유롭게 설정해 마케팅 효율을 높이세요.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="analytics" class="section-padding bg-white border-top border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="p-5 border rounded-3 shadow-lg bg-light text-center">
                    <img src="assets/images/stat_screenshot.png" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="fw-bold mb-4">
                    🎉 핵심은 <strong>데이터</strong>: <br>마케팅 성과를 <strong>실시간</strong>으로 최적화하세요.
                </h2>
                <ul class="list-unstyled">
                    <li class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-secondary-point me-3 mt-1 fs-5"></i>
                        <div>
                            <h5 class="fw-bold fs-6">실시간 성과 확인</h5>
                            <p class="text-muted small mb-0">이벤트 노출 수, 참여율(CTR), 최종 전환까지 데이터를 바로 확인</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-secondary-point me-3 mt-1 fs-5"></i>
                        <div>
                            <h5 class="fw-bold fs-6">경품 예산 관리</h5>
                            <p class="text-muted small mb-0">남은 경품 수량과 소진 속도를 파악하여 예산 초과 없이 마케팅 유지</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-secondary-point me-3 mt-1 fs-5"></i>
                        <div>
                            <h5 class="fw-bold fs-6">A/B 테스트 기반 최적화</h5>
                            <p class="text-muted small mb-0">가장 반응이 좋은 게임과 경품을 데이터로 분석하여 최적 이벤트 제공</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section id="demo" class="section-padding bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">라이브 데모: 다양한 게임을 직접 경험하세요</h2>
        <div class="col-lg-10 mx-auto">
            <ul class="nav nav-tabs justify-content-center border-0 mb-4" id="demoTab" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#scratch" data-event-key="10001">스크래치</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#roulette" data-event-key="10002">룰렛</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#slot" data-event-key="10003">슬롯머신</button></li>
            </ul>

            <script>window.WINPLUG_DOMAIN = "<?= getenv('PLAY_URL') ?: 'http://localhost:8083' ?>";</script>
            <script type="module" src="<?= getenv('PLAY_URL') ?: 'http://localhost:8083' ?>/assets/js/widget.js"></script>
            <div class="tab-content p-4 bg-white rounded shadow-lg border">
                <div class="tab-pane fade show active" id="scratch">
                    <div class="demo-content">
                        <div class="winplug-root" data-event-key="10001" data-user-key="DEMO-USER" data-device="<?=($isPc)?"PC":"MOBILE"?>"></div>
                    </div>
                </div>
                <div class="tab-pane fade" id="roulette">
                    <div class="demo-content">
                        <div class="winplug-root" data-event-key="10002" data-user-key="DEMO-USER" data-device="<?=($isPc)?"PC":"MOBILE"?>"></div>
                    </div>
                </div>
                <div class="tab-pane fade" id="slot">
                    <div class="demo-content">
                        <div class="winplug-root" data-event-key="10003" data-user-key="DEMO-USER" data-device="<?=($isPc)?"PC":"MOBILE"?>"></div>
                    </div>
                </div>
            </div>

            <p class="text-center small fw-bold text-dark opacity-75 mt-5">아래 코드를 복사하여 사이트에 바로 삽입하세요.</p>
            <div class="bg-white p-3 rounded border shadow-sm col-md-8 mx-auto position-relative">
<pre class="mb-0 text-dark small" id="demoCode">
&lt;div class="winplug-root" data-event-key="10001" data-user-key="DEMO-USER" data-device="PC"&gt;&lt;/div&gt;
&lt;script type="module" src="https://play.winplug.com/assets/js/widget.js"&gt;&lt;/script&gt;
</pre>
                <i class="bi bi-clipboard-fill copy-btn position-absolute top-0 end-0 m-2 fs-5 text-secondary" title="복사" onclick="copyDemoCode()"></i>
            </div>
        </div>
    </div>
</section>

<section id="pricing" class="section-padding bg-white">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">요금제 안내</h2>
        <div class="row justify-content-center g-4 text-center">
            <!-- 무료 체험판 -->
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm p-3 h-100">
                    <div class="card-header bg-warning text-dark border-0 rounded-top p-3">
                        <h4>체험판</h4>
                    </div>
                    <div class="card-body">
                        <h1 class="card-title fw-bold">무료</h1>
                        <ul class="list-unstyled mt-3 mb-4 text-start mx-auto" style="max-width: 250px;">
                            <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i> 하루 500건 이벤트 제한</li>
                            <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i> 통계 기능 제한</li>
                            <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i> 모든 게임 체험 가능</li>
                        </ul>
                        <a href="#signup" class="btn btn-outline-warning w-100 mt-3 py-2">무료 시작</a>
                    </div>
                </div>
            </div>
            <!-- 유료 Pro -->
            <div class="col-md-6 col-lg-4">
                <div class="card shadow border-primary border-2 p-3 h-100">
                    <div class="card-header bg-primary text-white border-0 rounded-top p-3">
                        <h4>Pro</h4>
                    </div>
                    <div class="card-body">
                        <h1 class="card-title fw-bold">₩39,000<small class="text-muted fw-light fs-5">/월</small></h1>
                        <ul class="list-unstyled mt-3 mb-4 text-start mx-auto" style="max-width: 250px;">
                            <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i> 하루 무제한 이벤트</li>
                            <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i> 통계 기능 제공</li>
                            <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i> 모든 게임 유형 무제한</li>
                        </ul>
                        <a href="#signup" class="btn btn-primary w-100 mt-3 py-2">Pro 시작</a>
                    </div>
                </div>
            </div>
        </div>
        <p class="text-center small mt-4 text-muted">
            ※ 무료 체험판은 하루 500건 트래픽까지만 지원되며, 이후 Pro 요금제로 전환이 필요합니다.
        </p>
    </div>
</section>

<section id="signup" class="section-padding bg-primary text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-4">지금 바로 이벤트 마케팅을 시작하세요.</h2>
        <p class="lead mb-5 opacity-75">무료 체험판으로 시작하고 효과를 확인 후 Pro 요금제로 전환하세요.</p>
        <a href="#" class="btn btn-warning btn-lg shadow-lg px-5 py-3 fw-bold">무료 체험 시작하기</a>
    </div>
</section>

<footer class="py-4">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 WinPlug Solution. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function copyDemoCode() {
        const code = document.getElementById('demoCode').innerText;
        navigator.clipboard.writeText(code).then(() => {
            alert('코드가 클립보드에 복사되었습니다.');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const codeBox = document.getElementById('demoCode');
        const tabButtons = document.querySelectorAll('#demoTab .nav-link');

        tabButtons.forEach(btn => {
            btn.addEventListener('shown.bs.tab', function () {
                const eventKey = btn.getAttribute('data-event-key');
                const device = "<?=($isPc)?"PC":"MOBILE"?>";

                const newCode =
                    `<div id="winplug-root" data-site-key="${eventKey}" data-user-key="DEMO-USER" data-device="${device}"></div>
<script type="module" src="https://play.winplug.com/assets/js/widget.js"></` + `script>`;

                codeBox.textContent = newCode;
            });
        });
    });
</script>
</body>
</html>
