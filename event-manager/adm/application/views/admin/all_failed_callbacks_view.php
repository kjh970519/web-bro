<div class="container-fluid" style="padding-top: 20px;">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h3 class="mb-0">
            <span class="badge bg-danger me-2">Key: <?= $event_key ?></span>
            "<?= htmlspecialchars($event['title']) ?>" 이벤트 콜백 실패 전체 내역
        </h3>
        <a href="<?= base_url('admin/stat_view/' . $event_key) ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> 통계 페이지로 돌아가기
        </a>
    </div>

    <p class="text-muted small">
        총 **<?= number_format($total_rows) ?>** 건의 콜백 실패 내역이 확인되었습니다. (페이지당 20개 표시)
    </p>

    <div class="table-responsive">
        <table class="table table-bordered table-sm table-striped">
            <thead class="table-danger">
            <tr>
                <th style="width: 8%;">Log ID</th>
                <th style="width: 8%;">Result ID</th>
                <th style="width: 15%;">실패 요청 시간</th>
                <th style="width: 15%;">당첨 시각</th>
                <th style="width: 15%;">유저 키 (Partial)</th>
                <th style="width: 15%;">상품명 (IDX)</th>
                <th style="width: 8%;">응답 코드</th>
                <th style="width: 16%;">관리</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($failed_logs)): ?>
                <tr><td colspan="8" class="text-center text-muted py-3">실패 내역이 없습니다.</td></tr>
            <?php else: ?>
                <?php foreach ($failed_logs as $log): ?>
                    <tr>
                        <td class="small"><?= $log['log_id'] ?></td>
                        <td><?= $log['result_id'] ?></td>
                        <td><?= date('Y-m-d H:i:s', strtotime($log['attempt_at'])) ?></td>
                        <td><?= date('Y-m-d H:i:s', strtotime($log['result_at'])) ?></td>
                        <td class="small"><?= substr($log['user_key'], 0, 10) ?>...</td>
                        <td class="small" title="<?= htmlspecialchars($log['item_content']) ?>"><?= htmlspecialchars($log['item_content']) ?> (<?= $log['item_idx'] ?>)</td>
                        <td class="fw-bold text-danger"><?= $log['response_code'] ?: 'N/A' ?></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-info me-1"
                                    onclick="showCallbackDetail(
                                        '<?= $log['result_id'] ?>',
                                        '<?= $log['response_code'] ?>',
                                        `<?= str_replace(array("\n", "\r"), ' ', addslashes(htmlspecialchars($log['response_body']))) ?>`
                                        )" title="응답 상세 보기">
                                <i class="fas fa-eye"></i> 응답
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="alert('TODO: 콜백 재시도 기능 구현 (Log ID: <?= $log['log_id'] ?>)')" title="콜백 재시도">
                                <i class="fas fa-redo"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        <?= $pagination_links ?>
    </div>
</div>

<div class="modal fade" id="CallbackDetailModal" tabindex="-1" aria-labelledby="CallbackDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="CallbackDetailModalLabel"><i class="fas fa-exclamation-triangle me-2"></i> 콜백 실패 상세 응답</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <strong class="me-2">Result ID:</strong> <span id="callback-result-id" class="text-primary fw-bold"></span>
                </div>
                <div class="mb-3">
                    <strong class="me-2">응답 코드:</strong> <span id="callback-response-code" class="text-danger fw-bold"></span>
                </div>
                <hr>
                <h6>응답 바디 (Response Body)</h6>
                <pre id="callback-response-body" class="bg-light p-3 border rounded" style="white-space: pre-wrap; word-wrap: break-word; font-size: 0.85rem; max-height: 400px; overflow-y: auto;"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">닫기</button>
            </div>
        </div>
    </div>
</div>

<script>
    // 💡 stat_view.php에 정의했던 showCallbackDetail 함수를 복사해와야 합니다.
    window.showCallbackDetail = function(resultId, responseCode, responseBody) {
        document.getElementById('callback-result-id').textContent = resultId;
        document.getElementById('callback-response-code').textContent = responseCode || 'N/A';

        const bodyPre = document.getElementById('callback-response-body');

        // JSON 형태인 경우, 보기 좋게 파싱 및 포맷팅 시도
        try {
            const jsonBody = JSON.parse(responseBody);
            bodyPre.textContent = JSON.stringify(jsonBody, null, 4);
        } catch (e) {
            // JSON이 아닌 경우, 원본 텍스트 그대로 표시
            bodyPre.textContent = responseBody;
        }

        const callbackModal = new bootstrap.Modal(document.getElementById('CallbackDetailModal'));
        callbackModal.show();
    };

    // (TODO: 재시도 기능 구현 시 해당 버튼의 AJAX 로직 추가)
</script>