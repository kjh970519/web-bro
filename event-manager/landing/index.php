<?php
$isPc = true;
if(preg_match('/(iPhone|iPod|iPad|Android|Windows CE|BlackBerry|Symbian|Windows Phone|webOS|Opera Mini|Opera Mobi|POLARIS|IEMobile|lgtelecom|nokia|SonyEricsson|LG|SAMSUNG|Samsung)/i', $_SERVER['HTTP_USER_AGENT'] ?? '')){
    $isPc = false;
}
$playUrl = getenv('PLAY_URL') ?: 'https://event-play.web-bro.com';
$adminUrl = getenv('ADM_URL') ?: 'https://event-admin.web-bro.com';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WinPlug - 코드 2줄로 시작하는 이벤트 마케팅</title>
    <meta name="description" content="스크래치, 룰렛, 슬롯머신 이벤트를 코드 2줄로 웹사이트에 삽입하세요. 실시간 통계와 확률 관리까지.">
    <link rel="icon" type="image/x-icon" href="/assets/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #0ea5e9;
            --accent: #f59e0b;
            --dark: #0f172a;
            --gray: #64748b;
            --light: #f8fafc;
        }
        * { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
        body { color: var(--dark); background: var(--light); }

        .gradient-text {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .gradient-bg {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 14px 32px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(99, 102, 241, 0.4);
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        }
        .btn-outline-dark {
            border: 2px solid var(--dark);
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 12px;
        }
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.9) !important;
        }
        .hero-section {
            padding: 140px 0 100px;
            background: linear-gradient(180deg, #fff 0%, var(--light) 100%);
        }
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
        }
        .section-padding { padding: 100px 0; }

        .feature-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px 30px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-color: var(--primary);
        }
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 20px;
        }
        .icon-purple { background: rgba(99, 102, 241, 0.1); color: var(--primary); }
        .icon-blue { background: rgba(14, 165, 233, 0.1); color: var(--secondary); }
        .icon-amber { background: rgba(245, 158, 11, 0.1); color: var(--accent); }
        .icon-green { background: rgba(34, 197, 94, 0.1); color: #22c55e; }

        .pricing-card {
            background: #fff;
            border-radius: 24px;
            padding: 40px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .pricing-card:hover {
            border-color: var(--primary);
        }
        .pricing-card.featured {
            border-color: var(--primary);
            box-shadow: 0 20px 60px rgba(99, 102, 241, 0.2);
            transform: scale(1.02);
        }
        .pricing-card .badge {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .price { font-size: 3rem; font-weight: 800; }
        .price small { font-size: 1rem; font-weight: 400; color: var(--gray); }

        .demo-section { background: var(--dark); color: #fff; }
        .demo-tabs .nav-link {
            color: rgba(255,255,255,0.6);
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .demo-tabs .nav-link.active {
            background: var(--primary);
            color: #fff;
        }
        .demo-container {
            background: rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .code-block {
            background: #1e293b;
            border-radius: 12px;
            padding: 20px;
            font-family: 'Monaco', 'Consolas', monospace;
            font-size: 14px;
            color: #e2e8f0;
            position: relative;
        }
        .copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255,255,255,0.1);
            border: none;
            color: #fff;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .copy-btn:hover { background: var(--primary); }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        .stat-item {
            text-align: center;
            padding: 30px;
            background: rgba(255,255,255,0.05);
            border-radius: 16px;
        }
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--accent), #f97316);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .cta-section {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 30px;
            padding: 80px 40px;
            margin: 0 20px;
        }
        footer { background: var(--dark); color: rgba(255,255,255,0.6); }

        @media (max-width: 768px) {
            .hero-section h1 { font-size: 2.2rem; }
            .stats-grid { grid-template-columns: 1fr; }
            .pricing-card.featured { transform: none; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="#">Event<span class="gradient-text">Plug</span></a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="navbarNav" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#features">기능</a></li>
                <li class="nav-item"><a class="nav-link" href="#demo">데모</a></li>
                <li class="nav-item"><a class="nav-link" href="#pricing">요금제</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-primary" href="<?= $adminUrl ?>">시작하기</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="badge bg-dark text-white px-3 py-2 mb-4 rounded-pill">
                    <i class="bi bi-lightning-fill text-warning me-1"></i> 코드 2줄로 시작
                </div>
                <h1 class="mb-4">
                    이벤트 마케팅,<br>
                    <span class="gradient-text">더 쉽고 스마트하게</span>
                </h1>
                <p class="lead text-muted mb-5" style="font-size: 1.2rem;">
                    스크래치, 룰렛, 슬롯머신 이벤트를 웹사이트에 삽입하고<br>
                    실시간 통계로 마케팅 성과를 극대화하세요.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= $adminUrl ?>" class="btn btn-primary btn-lg">
                        무료로 시작하기 <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="#demo" class="btn btn-outline-dark btn-lg">데모 체험</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="/assets/images/stat_screenshot.png" class="img-fluid rounded-4 shadow-lg" alt="대시보드">
                </div>
            </div>
        </div>
    </div>
</section>

<section id="features" class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="font-size: 2.5rem;">왜 WinPlug인가요?</h2>
            <p class="text-muted" style="font-size: 1.1rem;">복잡한 개발 없이 강력한 이벤트 마케팅을 시작하세요</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card h-100">
                    <div class="feature-icon icon-purple"><i class="bi bi-code-slash"></i></div>
                    <h5 class="fw-bold mb-3">초간단 설치</h5>
                    <p class="text-muted mb-0">HTML 코드 2줄만 복사하면 끝. 개발자 없이도 누구나 설치 가능합니다.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card h-100">
                    <div class="feature-icon icon-blue"><i class="bi bi-pie-chart"></i></div>
                    <h5 class="fw-bold mb-3">실시간 통계</h5>
                    <p class="text-muted mb-0">참여율, 당첨 현황, 전환율을 실시간으로 확인하고 최적화하세요.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card h-100">
                    <div class="feature-icon icon-amber"><i class="bi bi-sliders"></i></div>
                    <h5 class="fw-bold mb-3">확률 커스텀</h5>
                    <p class="text-muted mb-0">경품별 당첨 확률과 수량을 자유롭게 설정하여 예산을 관리하세요.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card h-100">
                    <div class="feature-icon icon-green"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold mb-3">안정적 운영</h5>
                    <p class="text-muted mb-0">대용량 트래픽에도 안정적인 서버 인프라로 이벤트를 보장합니다.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="demo" class="demo-section section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="font-size: 2.5rem;">직접 체험해보세요</h2>
            <p class="opacity-75">스크래치, 룰렛, 슬롯머신 중 원하는 이벤트를 선택하세요</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <ul class="nav demo-tabs justify-content-center mb-4" id="demoTab">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#scratch" data-event-key="10001">스크래치</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#roulette" data-event-key="10002">룰렛</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#slot" data-event-key="10003">슬롯머신</button></li>
                </ul>

                <script>window.WINPLUG_DOMAIN = "<?= $playUrl ?>";</script>
                <script type="module" src="<?= $playUrl ?>/assets/js/widget.js"></script>

                <div class="demo-container">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="scratch">
                            <div class="winplug-root" data-event-key="10001" data-user-key="DEMO-USER" data-device="<?=($isPc)?"PC":"MOBILE"?>"></div>
                        </div>
                        <div class="tab-pane fade" id="roulette">
                            <div class="winplug-root" data-event-key="10002" data-user-key="DEMO-USER" data-device="<?=($isPc)?"PC":"MOBILE"?>"></div>
                        </div>
                        <div class="tab-pane fade" id="slot">
                            <div class="winplug-root" data-event-key="10003" data-user-key="DEMO-USER" data-device="<?=($isPc)?"PC":"MOBILE"?>"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <p class="text-center opacity-75 mb-3"><i class="bi bi-code-slash me-2"></i>아래 코드를 복사해서 사이트에 붙여넣기만 하세요</p>
                    <div class="code-block">
                        <button class="copy-btn" onclick="copyCode()"><i class="bi bi-clipboard"></i> 복사</button>
<pre class="mb-0" id="codeSnippet">&lt;div class="winplug-root" data-event-key="10001" data-user-key="YOUR_USER_KEY"&gt;&lt;/div&gt;
&lt;script src="<?= $playUrl ?>/assets/js/widget.js"&gt;&lt;/script&gt;</pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="pricing" class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="font-size: 2.5rem;">심플한 요금제</h2>
            <p class="text-muted" style="font-size: 1.1rem;">비즈니스 규모에 맞는 플랜을 선택하세요</p>
        </div>

        <div class="row justify-content-center g-4">
            <!-- Free -->
            <div class="col-md-6 col-lg-3">
                <div class="pricing-card h-100">
                    <h5 class="fw-bold text-muted mb-4">Free</h5>
                    <div class="price mb-4">₩0<small>/월</small></div>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>월 100회 호출</li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>이벤트 1개</li>
                        <li class="mb-3"><i class="bi bi-x text-muted me-2"></i><span class="text-muted">통계 미제공</span></li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>모든 게임 유형</li>
                    </ul>
                    <a href="<?= $adminUrl ?>" class="btn btn-outline-dark w-100 py-3">무료 시작</a>
                </div>
            </div>

            <!-- Basic -->
            <div class="col-md-6 col-lg-3">
                <div class="pricing-card h-100">
                    <h5 class="fw-bold text-muted mb-4">Basic</h5>
                    <div class="price mb-4">₩19,000<small>/월</small></div>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>월 5,000회 호출</li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>이벤트 3개</li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>실시간 통계</li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>모든 게임 유형</li>
                    </ul>
                    <a href="<?= $adminUrl ?>" class="btn btn-outline-dark w-100 py-3">Basic 시작</a>
                </div>
            </div>

            <!-- Pro -->
            <div class="col-md-6 col-lg-3">
                <div class="pricing-card featured h-100">
                    <span class="badge mb-3">추천</span>
                    <h5 class="fw-bold mb-4" style="color: var(--primary);">Pro</h5>
                    <div class="price mb-4">₩49,000<small>/월</small></div>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>월 30,000회 호출</li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>이벤트 10개</li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>상세 통계 분석</li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>우선 지원</li>
                    </ul>
                    <a href="<?= $adminUrl ?>" class="btn btn-primary w-100 py-3">Pro 시작</a>
                </div>
            </div>

            <!-- Enterprise -->
            <div class="col-md-6 col-lg-3">
                <div class="pricing-card h-100">
                    <h5 class="fw-bold text-muted mb-4">Enterprise</h5>
                    <div class="price mb-4">별도 문의</div>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>무제한 호출</li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>무제한 이벤트</li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>전용 서버</li>
                        <li class="mb-3"><i class="bi bi-check2 text-success me-2"></i>커스텀 개발</li>
                    </ul>
                    <a href="mailto:contact@web-bro.com" class="btn btn-outline-dark w-100 py-3">문의하기</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding pb-5">
    <div class="container">
        <div class="cta-section text-center text-white">
            <h2 class="fw-bold mb-4" style="font-size: 2.5rem;">지금 바로 시작하세요</h2>
            <p class="lead opacity-90 mb-5">무료 플랜으로 시작하고, 비즈니스 성장에 맞춰 업그레이드하세요.</p>
            <a href="<?= $adminUrl ?>" class="btn btn-light btn-lg px-5 py-3 fw-bold text-dark">
                무료로 시작하기 <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<footer class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <span class="fw-bold text-white">Event<span style="color: var(--primary);">Plug</span></span>
                <span class="ms-3">&copy; 2025 All rights reserved.</span>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="#" class="text-white-50 me-3">이용약관</a>
                <a href="#" class="text-white-50 me-3">개인정보처리방침</a>
                <a href="mailto:contact@web-bro.com" class="text-white-50">문의</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function copyCode() {
    const code = document.getElementById('codeSnippet').innerText;
    navigator.clipboard.writeText(code).then(() => {
        const btn = document.querySelector('.copy-btn');
        btn.innerHTML = '<i class="bi bi-check"></i> 복사됨';
        setTimeout(() => btn.innerHTML = '<i class="bi bi-clipboard"></i> 복사', 2000);
    });
}

document.querySelectorAll('#demoTab .nav-link').forEach(btn => {
    btn.addEventListener('shown.bs.tab', function() {
        const eventKey = this.getAttribute('data-event-key');
        document.getElementById('codeSnippet').innerHTML =
`&lt;div class="winplug-root" data-event-key="${eventKey}" data-user-key="YOUR_USER_KEY"&gt;&lt;/div&gt;
&lt;script src="<?= $playUrl ?>/assets/js/widget.js"&gt;&lt;/script&gt;`;
    });
});
</script>
</body>
</html>
