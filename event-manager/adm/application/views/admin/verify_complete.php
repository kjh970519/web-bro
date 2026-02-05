<!doctype html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>이메일 인증 완료 - WinPlug</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
        }
        * { font-family: 'Inter', -apple-system, sans-serif; }
        body {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .verify-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
            padding: 48px 40px;
            width: 100%;
            max-width: 440px;
            text-align: center;
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 40px;
            color: #fff;
        }
        .verify-card h2 {
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 12px;
        }
        .verify-card p {
            color: #6b7280;
            margin-bottom: 24px;
            line-height: 1.6;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 12px;
            padding: 14px 32px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }
        .countdown {
            font-size: 14px;
            color: #9ca3af;
            margin-top: 16px;
        }
    </style>
</head>
<body>

<div class="verify-card">
    <div class="success-icon">
        <i class="bi bi-check-lg"></i>
    </div>
    <h2>인증 완료!</h2>
    <p>WinPlug 이메일 인증이 완료되었습니다.<br>이제 모든 기능을 사용하실 수 있습니다.</p>
    <a href="/login" class="btn btn-primary">
        <i class="bi bi-box-arrow-in-right me-2"></i>로그인하기
    </a>
    <p class="countdown"><span id="counter">3</span>초 후 자동으로 이동합니다...</p>
</div>

<script>
    let count = 3;
    const counter = document.getElementById('counter');
    const interval = setInterval(() => {
        count--;
        counter.textContent = count;
        if (count <= 0) {
            clearInterval(interval);
            window.location.href = '/login';
        }
    }, 1000);
</script>

</body>
</html>
