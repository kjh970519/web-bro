<?php
// PHP 초기화 로직 (컨트롤러나 뷰 상단에 위치)
$is_login_use = $event['is_check_login']['is_use'] ?? 'N';
$login_url = $event['is_check_login']['login_url'] ?? '';
$page_type = $event['is_check_login']['page_type'] ?? 'popup';
$target = $event['is_check_login']['target'] ?? '_blank';
$login_display = ($is_login_use == 'Y') ? 'block' : 'none';
$target_display = ($is_login_use == 'Y' && $page_type == 'href') ? 'block' : 'none';
?>
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-warning text-dark fw-bold">로그인 체크 설정</div>
    <div class="card-body">

        <div class="row g-3 mb-3">
            <div class="col-md-2">
                <label class="form-label">사용 여부</label>
                <select class="form-select form-select-sm" name="is_check_login[is_use]" id="is_use_select">
                    <option value="N" <?= ($is_login_use == 'N') ? 'selected' : '' ?>>사용 안함</option>
                    <option value="Y" <?= ($is_login_use == 'Y') ? 'selected' : '' ?>>사용</option>
                </select>
            </div>

            <div class="col-md-4 login-option login-url-field" style="display:<?= $login_display ?>;">
                <label class="form-label">로그인 URL</label>
                <input type="text" class="form-control form-control-sm" name="is_check_login[login_url]" placeholder="https://example.com/login"
                       value="<?= $login_url ?>">
            </div>
        </div>

        <div class="row g-3 login-option page-type-field" style="display:<?= $login_display ?>;">
            <div class="col-md-2">
                <label class="form-label">페이지 이동 방식</label>
                <select class="form-select form-select-sm" name="is_check_login[page_type]" id="page_type_select">
                    <option value="popup" <?= ($page_type == 'popup') ? 'selected' : '' ?>>팝업</option>
                    <option value="href" <?= ($page_type == 'href') ? 'selected' : '' ?>>전환</option>
                </select>
            </div>

            <div class="col-md-2 target-field" style="display:<?= $target_display ?>;">
                <label class="form-label">열기 방식</label>
                <select class="form-select form-select-sm" name="is_check_login[target]" id="target_select">
                    <option value="_blank" <?= ($target == '_blank') ? 'selected' : '' ?>>새 창</option>
                    <option value="current" <?= ($target == 'current') ? 'selected' : '' ?>>현재 페이지</option>
                </select>
            </div>
        </div>

    </div>
</div>