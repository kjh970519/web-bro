<div class="card shadow-lg border-0" style="max-width: 480px; margin: 40px auto;">
    <div class="card-body p-5">

        <h3 class="mb-4 text-center font-weight-bold text-primary">담당자 계정 추가 🧑‍💻</h3>

        <?php if ($this->session->flashdata('error')) : ?>
            <div class="alert alert-danger rounded-lg font-weight-bold" role="alert">
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')) : ?>
            <div class="alert alert-success rounded-lg font-weight-bold" role="alert">
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>
        <form method="post" action="/admin/add_sub_account_do">

            <div class="form-group">
                <label class="font-weight-bold text-secondary">담당자 이름</label>
                <input type="text" name="staff_name" class="form-control rounded-lg shadow-sm border-light" required>
            </div>

            <div class="form-group">
                <label class="font-weight-bold text-secondary">아이디 (로그인 ID)</label>
                <input type="text" name="username" class="form-control rounded-lg shadow-sm border-light" required>
            </div>

            <div class="form-group">
                <label class="font-weight-bold text-secondary">이메일 주소</label>
                <input type="email" name="email" class="form-control rounded-lg shadow-sm border-light" required>
            </div>

            <div class="form-group">
                <label class="font-weight-bold text-secondary">비밀번호</label>
                <input type="password" name="password" class="form-control rounded-lg shadow-sm border-light" required>
            </div>

            <button class="btn btn-primary btn-block py-2 mt-4 rounded-lg font-weight-bold shadow-sm">
                담당자 등록
            </button>

        </form>

    </div>
</div>

<style>
    /* 폰트 크기를 줄이기 위한 수정 */
    .card {
        border-radius: 18px;
    }
    .card-body {
        padding: 30px !important;
    }

    /* 💡 제목 크기 조정: h3 -> 1.5rem (약 24px) */
    .card-body h3 {
        font-size: 1.5rem;
    }

    /* 💡 폼 라벨 글자 크기 조정 */
    .form-group label {
        font-size: 0.95rem;
    }

    /* 💡 입력 필드 내부 텍스트 및 높이 조정 */
    .form-control {
        height: 45px;
        font-size: 15px; /* 15px */
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* 💡 버튼 텍스트 및 높이 조정 */
    button.btn-primary {
        font-size: 16px; /* 16px */
        height: 45px;
        background-color: #007bff;
        border-color: #007bff;
        transition: background-color 0.3s, border-color 0.3s;
    }
    button.btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }
    .alert {
        padding: 0.8rem;
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }
</style>