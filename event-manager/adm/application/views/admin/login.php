<!doctype html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>Admin 로그인</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            padding: 40px 30px;
            width: 100%;
            max-width: 400px;
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .login-card h4 {
            font-weight: 700;
            color: #333;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #ccc;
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

        .link-btn {
            margin-top: 15px;
            text-align: center;
        }

        .link-btn a {
            color: #333;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="login-card">

    <h4 class="text-center mb-4">Admin 로그인</h4>

    <?php if($this->session->flashdata('error')) { ?>
        <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
    <?php } ?>

    <form method="post" action="/admin/login">
        <div class="form-group">
            <label>아이디</label>
            <input type="text" name="username" class="form-control" placeholder="아이디 입력">
        </div>
        <div class="form-group">
            <label>비밀번호</label>
            <input type="password" name="password" class="form-control" placeholder="비밀번호 입력">
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="remember" value="1" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">자동 로그인</label>
        </div>
        <button class="btn btn-primary btn-block">로그인</button>
    </form>

    <div class="link-btn">
        <a data-toggle="modal" data-target="#registerModal">회원가입</a>
    </div>
</div>

<div class="modal fade" id="registerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px;">

            <div class="modal-header">
                <h5 class="modal-title">회원가입</h5>
                <button type="button" class="close" data-dismiss="modal">×</button>
            </div>

            <form method="post" action="/admin/register_do">
                <div class="modal-body">

                    <div class="form-group">
                        <label>회사명</label>
                        <input type="text" name="staff_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>아이디</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>비밀번호</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>이메일</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">가입하기</button>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
