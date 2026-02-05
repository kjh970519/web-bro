<style>
    /* ... (CSS 스타일은 여기에 유지) ... */
    .form-section-body { padding: 1.5rem; }
    .form-label { margin-bottom: 0.25rem; font-size: 0.85rem; font-weight: 500; }
    .form-control-sm, .form-select-sm { height: calc(1.5em + 0.5rem + 2px); font-size: 0.875rem; }
    .prize-item { background-color: #f8f9fa; border-color: #dee2e6 !important; margin-bottom: 0.75rem !important; }

    /* 체크박스 라벨의 수직 정렬을 맞추기 위해 높이 확보 */
    .prize-item .col-auto.text-center label.form-label {
        display: block;
        /* input 높이에 맞춤 */
        height: calc(1.5em + 0.5rem + 2px);
        line-height: calc(1.5em + 0.5rem + 2px - 0.25rem);
        padding-top: 0.25rem;
        margin-bottom: 0;
        font-size: 0.75rem;
    }
    /* 체크박스 위치 조정 */
    .prize-item .form-check-input {
        margin-top: 0.6rem;
        margin-left: 0.5rem;
    }
    .prize-item .row .col-md-1, .prize-item .row .col-auto {
        padding-left: 0.25rem;
        padding-right: 0.25rem;
    }
    /* ✅ 수정 */
    .login-option {
        display: block; /* !important 제거 */
    }
    /* 섹션 간의 여백 확보 */
    .card {
        margin-bottom: 2rem !important;
    }
    /* col-1 너비는 유지하되, 상품 설정 레이아웃을 위해 col-auto를 활용 */
    .col-1 {
        width:7%;
    }
    /* 💡 readonly 상태일 때 disabled와 유사한 배경색 적용 */
    .prize-item .total-cnt-field[readonly], .prize-item .daily-cnt-field[readonly] {
        background-color: #e9ecef;
    }
</style>

<div>
    <form action="<?= base_url('event/form_do') ?>" method="post" enctype="multipart/form-data">

        <? if ($event_key) { ?>
            <input type="hidden" name="event_key" value="<?= $event_key ?>">
        <? } ?>

        <?php
        // 💡 CodeIgniter의 뷰 파일 로딩 메서드를 사용하거나,
        // 단순 PHP include를 사용하여 변수를 공유합니다.

        // 1. 기본 정보
        include 'form/_basic_info.php';

        // 2. 로그인 체크 설정
        include 'form/_login_config.php';

        // 3. 이벤트 사이즈
        include 'form/_event_size.php';

        // 4. 리소스 이미지
        include 'form/_resource_images.php';

        // 5. 상품 설정
        include 'form/_prize_config.php';
        ?>

        <div class="d-flex justify-content-end mb-5">
            <button type="submit" class="btn btn-primary"><?= $event_key ? '이벤트 수정' : '이벤트 등록' ?></button>
            <a href="<?= base_url('/') ?>" class="btn btn-secondary ms-2">취소</a>
        </div>

    </form>

    <div class="modal fade" id="callbackTestModal" tabindex="-1" aria-labelledby="callbackTestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="callbackTestModalLabel">콜백 테스트</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="callbackTestForm">
                        <div class="mb-3">
                            <label for="callbackUrl" class="form-label">콜백 URL (POST)</label>
                            <input type="text" class="form-control" id="callbackUrl" name="callback_url" required>
                        </div>
                        <div class="mb-3">
                            <label for="requestData" class="form-label">Request Data (JSON)</label>
                            <textarea class="form-control" id="requestData" name="request_data" rows="8" required></textarea>
                        </div>
                        <button type="button" class="btn btn-success w-100" id="sendCallbackBtn">콜백 요청 전송</button>
                    </form>
                    <hr>
                    <h6>응답 결과</h6>
                    <pre id="callbackResult" class="bg-light p-2 border rounded" style="max-height: 200px; overflow-y: auto;">요청을 보내면 여기에 결과가 표시됩니다.</pre>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">닫기</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // prizeIndex 변수를 HTML 내에서 정의하고, form.js에서 이를 사용하도록 합니다.
    // count($prizes) 결과가 0보다 크면 그 값을 사용하고, 아니면 1을 사용합니다.
    let prizeIndex = <?= count($prizes) ?> > 0 ? <?= count($prizes) ?> : 1;
</script>
<script src="<?= base_url('assets/js/form.js')."?_=".date('YmdHis') ?>"></script>