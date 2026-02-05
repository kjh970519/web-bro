<!doctype html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>이메일 인증 완료</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            padding: 40px 30px;
            max-width: 400px;
            text-align: center;
        }

        .card h4 {
            color: #333;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .card p {
            color: #555;
            margin-bottom: 20px;
        }

        .btn-primary {
            border-radius: 10px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border: none;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #764ba2, #667eea);
        }
    </style>

    <script>
        // 3초 후 로그인 페이지로 이동
        setTimeout(function() {
            window.location.href = '/login';
        }, 3000);
    </script>
</head>
<body>

<div class="card">
    <h4>인증 완료!</h4>
    <p>이메일 인증이 완료되었습니다.<br>잠시 후 로그인 페이지로 이동합니다.</p>
    <a href="/login" class="btn btn-primary">지금 로그인</a>
</div>

</body>
</html>
