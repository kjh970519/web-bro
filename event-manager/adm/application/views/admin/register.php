<!doctype html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>회원가입 - WinPlug</title>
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
        .register-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
            padding: 48px 40px;
            width: 100%;
            max-width: 440px;
        }
        .register-card h2 {
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }
        .form-control {
            border-radius: 12px;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            font-size: 15px;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }
        .login-link {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }
        .login-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="text-center mb-4">
        <h2>WinPlug</h2>
        <p class="text-muted">무료로 시작하세요</p>
    </div>

    <?php if($this->session->flashdata('error')) { ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php } ?>

    <form method="post" action="/register_do">
        <div class="mb-3">
            <label class="form-label">회사명 / 담당자명</label>
            <input type="text" name="staff_name" class="form-control" placeholder="회사명 또는 이름" required>
        </div>

        <div class="mb-3">
            <label class="form-label">아이디</label>
            <input type="text" name="username" class="form-control" placeholder="영문, 숫자 조합" required>
        </div>

        <div class="mb-3">
            <label class="form-label">비밀번호</label>
            <input type="password" name="password" class="form-control" placeholder="8자 이상" required minlength="8">
        </div>

        <div class="mb-4">
            <label class="form-label">이메일</label>
            <input type="email" name="email" class="form-control" placeholder="인증 메일이 발송됩니다" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">
            <i class="bi bi-person-plus me-2"></i>회원가입
        </button>

        <p class="text-center text-muted mb-0">
            이미 계정이 있으신가요? <a href="/login" class="login-link">로그인</a>
        </p>
    </form>
</div>

</body>
</html>
