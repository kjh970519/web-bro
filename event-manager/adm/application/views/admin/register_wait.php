<!DOCTYPE html>
<html lang="ko" xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8">
    <title>인증 대기</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .wait-container {
            max-width: 500px;
            margin: 100px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
            text-align: center;
        }
        .wait-container h1 {
            color: #007bff;
            margin-bottom: 20px;
        }
        .wait-container p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="wait-container">
        <h1>회원가입 완료</h1>
        <p>
            <strong>이메일 인증</strong>이 필요합니다.
        </p>
        <p>
            회원가입 시 입력하신 이메일 주소로 <strong>인증 링크</strong>를 보내드렸습니다.
            이메일을 확인하시고 링크를 클릭하시면 로그인이 가능합니다.
        </p>
        <p class="text-muted small">
            (이메일이 오지 않았다면, 스팸함을 확인해 주시거나 잠시 후 다시 시도해 주세요.)
        </p>
        <div class="mt-4">
            <a href="/login" class="btn btn-primary btn-lg">로그인 페이지로 돌아가기</a>
        </div>
    </div>
</div>

</body>
</html>