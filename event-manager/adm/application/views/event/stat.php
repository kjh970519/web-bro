<div class="container-fluid" style="padding-top: 20px;">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h3 class="mb-0">
            <span class="badge bg-primary me-2">Key: <?= $event_key ?></span>
            "<?= $event['title'] ?>" 이벤트 통계
        </h3>

        <form class="d-flex" method="GET">
            <label for="month-selector" class="col-form-label me-2">월별 보기:</label>
            <select name="month" id="month-selector" class="form-select" onchange="this.form.submit()">
                <?php foreach ($available_months as $value => $label): ?>
                    <option value="<?= $value ?>" <?= ($selected_month == $value) ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <h4 class="mb-3 text-secondary">📊 이벤트 핵심 지표 (KPIs)</h4>
    <div class="row mb-5">
        <div class="col-md-3">
            <div class="card shadow-sm text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">총 참여 유저 수</h5>
                    <p class="card-text fs-2 fw-bold"><?= number_format($kpi_summary['total_users']) ?> 명</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">총 참여 횟수</h5>
                    <p class="card-text fs-2 fw-bold"><?= number_format($kpi_summary['total_plays']) ?> 회</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">총 당첨 횟수</h5>
                    <p class="card-text fs-2 fw-bold"><?= number_format($kpi_summary['total_prize']) ?> 회</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-dark bg-light">
                <div class="card-body">
                    <h5 class="card-title">전체 당첨률</h5>
                    <p class="card-text fs-2 fw-bold"><?= number_format($kpi_summary['win_rate'], 2) ?> %</p>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-secondary mb-0">📈 <?= date('Y년 m월', strtotime($selected_month)) ?> 일별 추이</h4>
        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ResultDetailModal">
            <i class="fas fa-list-alt me-1"></i> 당첨 및 콜백 상세 내역 조회
        </button>
    </div>

    <p class="text-muted small">
        *고유 방문자(UV): `tbl_event_visit_log`를 기반으로 집계된, 해당 날짜에 이벤트 페이지를 방문한 고유 사용자 수입니다.<br>
        *총 방문 횟수(Hits): `tbl_event_visit_log`의 해당 날짜 총 레코드 수 (중복 접속 포함)입니다.<br>
        **참여율: (고유 참여자 / 고유 방문자) * 100 으로 계산됩니다.
    </p>
    <div class="card shadow-sm mb-5">
        <div class="card-body p-0">
            <table class="table table-hover table-sm mb-0">
                <thead class="table-dark">
                <tr>
                    <th style="width: 7%;">날짜</th>
                    <th style="width: 8%;">신규 유저</th>
                    <th style="width: 10%;">고유 방문자 (UV)</th>
                    <th style="width: 10%;">총 방문 횟수 (Hits)</th>
                    <th style="width: 10%;">고유 참여자 (UP)</th>
                    <th style="width: 10%;">참여율 (%) **</th>
                    <th style="width: 10%;">총 참여 횟수 (Play)</th>
                    <th style="width: 10%;">당첨 횟수</th>
                    <th style="width: 10%;">꽝 횟수</th>
                    <th style="width: 10%;">당첨률 (%)</th>
                </tr>
                </thead>
                <tbody>
                <?php
                // 월별 합계 변수 초기화
                $total_new_users = 0;
                $total_unique_visitors = 0;
                $total_hits = 0;
                $total_unique_participants = 0;
                $total_plays = 0;
                $total_prize = 0;
                $total_boom = 0;

                if (empty($daily_stats)): ?>
                    <tr><td colspan="10" class="text-center text-muted py-3">선택한 월에 데이터가 없습니다.</td></tr>
                <?php else: ?>
                    <?php foreach ($daily_stats as $stat):
                        $total_results = $stat['prize'] + $stat['boom'];
                        $win_rate = ($total_results > 0) ? ($stat['prize'] / $total_results * 100) : 0;

                        // 참여율 계산: (고유 참여자 / 고유 방문자)
                        $participation_rate = ($stat['unique_visitors'] > 0) ? ($stat['unique_participants'] / $stat['unique_visitors'] * 100) : 0;

                        // 월별 합계 누적
                        $total_new_users += $stat['new_users'];
                        $total_unique_visitors += $stat['unique_visitors'];
                        $total_hits += $stat['total_hits'];
                        $total_unique_participants += $stat['unique_participants'];
                        $total_plays += $stat['total_plays'];
                        $total_prize += $stat['prize'];
                        $total_boom += $stat['boom'];
                        ?>
                        <tr>
                            <td><?= $stat['date'] ?></td>
                            <td class="text-info fw-bold"><?= number_format($stat['new_users']) ?> 명</td>
                            <td class="text-secondary"><?= number_format($stat['unique_visitors']) ?> 명</td>
                            <td class="text-muted"><?= number_format($stat['total_hits']) ?> 회</td>
                            <td class="text-primary"><?= number_format($stat['unique_participants']) ?> 명</td>
                            <td class="fw-bold text-success"><?= number_format($participation_rate, 2) ?> %</td>
                            <td class="fw-bold"><?= number_format($stat['total_plays']) ?> 회</td>
                            <td class="text-success"><?= number_format($stat['prize']) ?> 회</td>
                            <td class="text-secondary"><?= number_format($stat['boom']) ?> 회</td>
                            <td class="fw-bold"><?= number_format($win_rate, 2) ?> %</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>

                <?php if (!empty($daily_stats)):
                    // 월별 평균 참여율 (전체 고유 참여자 / 전체 고유 방문자)
                    $monthly_participation_rate = ($total_unique_visitors > 0) ? ($total_unique_participants / $total_unique_visitors * 100) : 0;
                    // 월별 평균 당첨률 (전체 당첨 / 전체 (당첨+꽝))
                    $monthly_total_results = $total_prize + $total_boom;
                    $monthly_win_rate = ($monthly_total_results > 0) ? ($total_prize / $monthly_total_results * 100) : 0;
                    ?>
                    <tfoot class="table-active border-top border-2 border-dark">
                    <tr>
                        <th class="text-center fw-bolder">월별 합계</th>
                        <th class="text-info fw-bolder"><?= number_format($total_new_users) ?> 명</th>
                        <th class="text-secondary fw-bolder"><?= number_format($total_unique_visitors) ?> 명</th>
                        <th class="text-muted fw-bolder"><?= number_format($total_hits) ?> 회</th>
                        <th class="text-primary fw-bolder"><?= number_format($total_unique_participants) ?> 명</th>
                        <th class="fw-bolder text-success"><?= number_format($monthly_participation_rate, 2) ?> %</th>
                        <th class="fw-bolder"><?= number_format($total_plays) ?> 회</th>
                        <th class="text-success fw-bolder"><?= number_format($total_prize) ?> 회</th>
                        <th class="text-secondary fw-bolder"><?= number_format($total_boom) ?> 회</th>
                        <th class="fw-bolder"><?= number_format($monthly_win_rate, 2) ?> %</th>
                    </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <h4 class="mb-3 text-secondary">💔 콜백 실패 현황 (최근 50건)</h4>
    <div class="card shadow-sm mb-5">
        <div class="card-body p-0">
            <table class="table table-bordered table-sm mb-0">
                <thead class="table-danger">
                <tr>
                    <th style="width: 10%;">Result ID</th>
                    <th style="width: 15%;">실패 요청 시간</th>
                    <th style="width: 10%;">당첨 시간</th>
                    <th style="width: 15%;">유저 키 (앞 10자리)</th>
                    <th style="width: 10%;">상품 번호 (idx)</th>
                    <th style="width: 10%;">응답 코드</th>
                    <th style="width: 30%;">콜백 URL</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($failed_callbacks)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-3">최근 콜백 실패 내역이 없습니다. (Good!)</td></tr>
                <?php else: ?>
                    <?php foreach ($failed_callbacks as $log): ?>
                        <tr>
                            <td>
                                <a href="#" onclick="showCallbackDetail(
                                        '<?= $log['result_id'] ?>',
                                        '<?= $log['response_code'] ?>',
                                        `<?= str_replace(array("\n", "\r"), ' ', addslashes(htmlspecialchars($log['response_body']))) ?>`
                                        )" title="응답 상세 보기">
                                    <?= $log['result_id'] ?>
                                </a>
                            </td>
                            <td><?= date('Y-m-d H:i:s', strtotime($log['attempt_at'])) ?></td>
                            <td><?= date('Y-m-d H:i:s', strtotime($log['result_at'])) ?></td>
                            <td><?= substr($log['user_key'], 0, 10) ?>...</td>
                            <td class="fw-bold"><?= $log['item_idx'] ?></td>
                            <td class="fw-bold text-danger"><?= $log['response_code'] ?: 'N/A' ?></td>
                            <td class="small text-truncate" title="<?= $log['callback_url'] ?>"><?= $log['callback_url'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (!empty($failed_callbacks)): ?>
            <div class="card-footer text-end">
                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#FullFailedCallbacksModal" id="btn-open-all-failed">
                    <i class="fas fa-exclamation-triangle me-1"></i> 모든 실패 내역 보기
                </button>
            </div>
        <?php endif; ?>
    </div>

    <h4 class="mb-3 text-secondary">🎁 상품별 발급 및 재고 현황 (누적)</h4>
    <div class="card shadow-sm mb-5">
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-primary">
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 20%;">상품명 (가치)</th>
                    <th style="width: 15%;">타입</th>
                    <th style="width: 15%;">총 수량 (재고)</th>
                    <th style="width: 15%;">누적 발급</th>
                    <th style="width: 15%;">총 잔여 재고</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($prize_stats)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-3">등록된 상품 정보가 없습니다.</td></tr>
                <?php else: ?>
                    <?php foreach ($prize_stats as $stat):
                        $is_boom = ($stat['item_type'] === 'boom');
                        $total_cnt = (int)$stat['total_item_cnt'];
                        $issued_cnt = (int)$stat['actual_issued_count'];

                        $remaining = ($total_cnt == -1) ? -1 : max(0, $total_cnt - $issued_cnt);
                        ?>
                        <tr class="<?= $is_boom ? 'table-warning' : '' ?>">
                            <td><?= $stat['item_idx'] ?></td>
                            <td><?= $stat['item_content'] ?> (<?= $stat['item_value'] ?>)</td>
                            <td><span class="badge bg-<?= $is_boom ? 'secondary' : 'success' ?>"><?= $is_boom ? '꽝' : '당첨' ?></span></td>
                            <td class="<?= ($total_cnt == -1) ? 'text-primary fw-bold' : '' ?>">
                                <?= ($total_cnt == -1) ? '무제한' : number_format($total_cnt) ?>
                            </td>
                            <td><?= number_format($issued_cnt) ?></td>
                            <td class="<?= ($remaining !== -1 && $remaining < 1) ? 'text-danger fw-bold' : '' ?>">
                                <?= ($remaining == -1) ? '무제한' : number_format($remaining) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="ResultDetailModal" tabindex="-1" aria-labelledby="ResultDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="ResultDetailModalLabel"><i class="fas fa-search me-2"></i> 당첨 상세 내역 조회</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">
                    총 <strong id="detail-total-count">0</strong>건. 결과는 당첨 및 꽝 전체 기록을 포함하며, 콜백 로그는 당첨 결과(Result ID)와 연결된 최근 기록입니다.
                </p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                        <tr>
                            <th style="width: 5%;">R ID</th>
                            <th style="width: 18%;">유저 키 (Partial)</th>
                            <th style="width: 18%;">당첨/참여 시각</th>
                            <th style="width: 18%;">상품명 (IDX)</th>
                            <th style="width: 10%;">결과</th>
                            <th style="width: 16%;">콜백 시각</th>
                            <th style="width: 15%;">콜백 결과</th>
                        </tr>
                        </thead>
                        <tbody id="detail-table-body">
                        <tr><td colspan="7" class="text-center text-muted">데이터를 불러오는 중...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <div id="detail-pagination-info" class="text-muted small"></div>
                <nav aria-label="Page navigation example">
                    <ul class="pagination pagination-sm mb-0" id="detail-pagination">
                    </ul>
                </nav>
            </div>
        </div>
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

<div class="modal fade" id="FullFailedCallbacksModal" tabindex="-1" aria-labelledby="FullFailedCallbacksModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="FullFailedCallbacksModalLabel"><i class="fas fa-exclamation-triangle me-2"></i> 콜백 실패 전체 내역</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">
                    총 <strong id="failed-total-count">0</strong>건의 콜백 실패 내역이 있습니다. (페이지당 20개 표시)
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
                        <tbody id="failed-table-body">
                        <tr><td colspan="8" class="text-center text-muted">데이터를 불러오는 중...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <div id="failed-pagination-info" class="text-muted small"></div>
                <nav aria-label="Page navigation example">
                    <ul class="pagination pagination-sm mb-0" id="failed-pagination">
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<style>
    #CallbackDetailModal {
        z-index: 1056;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // --- 1. 당첨 상세 내역 모달 (ResultDetailModal) 관련 변수 ---
        const resultDetailModalElement = document.getElementById('ResultDetailModal');
        const detailTableBody = document.getElementById('detail-table-body');
        const detailPaginationUl = document.getElementById('detail-pagination');
        const detailTotalCountEl = document.getElementById('detail-total-count');
        const detailPaginationInfoEl = document.getElementById('detail-pagination-info');

        let detailCurrentPage = 1;
        const eventKey = '<?= $event_key ?>';
        // 💡 resultApiUrl 매핑은 정상입니다.
        const resultApiUrl = '<?= base_url("admin/get_result_details_ajax") ?>';
        const resultLimit = 50;
        const RESULT_COLSPAN_COUNT = 7;

        // --- 2. 콜백 실패 전체 목록 모달 (FullFailedCallbacksModal) 관련 변수 ---
        const failedModalElement = document.getElementById('FullFailedCallbacksModal');
        const failedTableBody = document.getElementById('failed-table-body');
        const failedPaginationUl = document.getElementById('failed-pagination');
        const failedTotalCountEl = document.getElementById('failed-total-count');
        const failedPaginationInfoEl = document.getElementById('failed-pagination-info');

        let failedCurrentPage = 1;
        const failedApiUrl = '<?= base_url("admin/get_failed_callbacks_ajax") ?>';
        const failedLimit = 20;
        const FAILED_COLSPAN_COUNT = 8;

        // ------------------------------------------------------------------
        // --- [A] 공통 함수 (콜백 상세 응답 모달 제어 및 Z-index 핸들링) ---
        // ------------------------------------------------------------------

        /**
         * 콜백 상세 내용(응답 코드, 응답 바디)을 모달에 띄웁니다.
         */
        window.showCallbackDetail = function(resultId, responseCode, responseBody) {

            // 💡 모달 중첩 문제 해결: 부모 모달의 backdrop을 숨겨서 뒤로 깔리는 현상을 막습니다.
            const openModals = document.querySelectorAll('.modal.show');
            openModals.forEach(modal => {
                if(modal.id !== 'CallbackDetailModal') {
                    modal.style.overflowY = 'hidden';
                    const backdrop = document.querySelector('.modal-backdrop.show');
                    if (backdrop) {
                        // Z-index 수정 CSS를 사용하고 있음을 가정하고, JS로 임시 숨김 처리
                        backdrop.style.opacity = 0;
                        backdrop.style.display = 'none';
                    }
                }
            });


            document.getElementById('callback-result-id').textContent = resultId;
            document.getElementById('callback-response-code').textContent = responseCode || 'N/A';

            const bodyPre = document.getElementById('callback-response-body');

            // 1. JS 문자열 이스케이프 복원 (따옴표 등)
            let cleanBody = responseBody.replace(/\\`/g, '`').replace(/\\'/g, "'");

            // 2. HTML 엔티티 디코딩 (DB에 &lt;p&gt; 형태로 저장된 것을 <p>로 변환)
            try {
                // <textarea>를 사용하여 안전하게 엔티티 디코딩
                const tempTextarea = document.createElement('textarea');
                tempTextarea.innerHTML = cleanBody;
                cleanBody = tempTextarea.value;
            } catch (e) {
                // 디코딩 실패 시 원본 사용
                console.warn("HTML Entity decoding failed:", e);
            }

            // 3. JSON 포맷인지 확인 후 예쁘게 출력
            try {
                const jsonBody = JSON.parse(cleanBody);
                bodyPre.textContent = JSON.stringify(jsonBody, null, 4);
            } catch (e) {
                // JSON이 아니면 디코딩된 텍스트 그대로 출력
                bodyPre.textContent = cleanBody;
            }

            // 두 번째 모달은 backdrop: false 옵션으로 띄웁니다.
            const callbackModal = new bootstrap.Modal(document.getElementById('CallbackDetailModal'), {
                backdrop: false,
                focus: true
            });
            callbackModal.show();
        };

        // 💡 CallbackDetailModal이 닫힐 때, 숨겼던 부모 모달의 backdrop과 스크롤 상태를 복원합니다.
        document.getElementById('CallbackDetailModal').addEventListener('hidden.bs.modal', function () {
            const openModals = document.querySelectorAll('.modal.show');
            if (openModals.length > 0) {
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) {
                    backdrop.style.opacity = '';
                    backdrop.style.display = '';
                }
                document.body.classList.add('modal-open');
                openModals.forEach(modal => {
                    modal.style.overflowY = 'auto';
                });
            }
        });


        // ------------------------------------------------------------------
        // --- [B] 당첨 상세 내역 모달 (ResultDetailModal) 로직 복원 ---
        // ------------------------------------------------------------------

        // 모달이 열릴 때 데이터를 로드합니다.
        resultDetailModalElement.addEventListener('show.bs.modal', function () {
            loadResultDetails(1);
        });

        // 모달이 닫힐 때 초기화
        resultDetailModalElement.addEventListener('hidden.bs.modal', function () {
            detailCurrentPage = 1;
            detailTableBody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">데이터를 불러오는 중...</td></tr>';
            detailPaginationUl.innerHTML = '';
            detailTotalCountEl.textContent = '0';
            detailPaginationInfoEl.textContent = '';
        });

        // 당첨 상세 목록 로드 함수
        function loadResultDetails(page) {
            detailCurrentPage = page;
            detailTableBody.innerHTML = `<tr><td colspan="${RESULT_COLSPAN_COUNT}" class="text-center text-primary"><i class="fas fa-spinner fa-spin me-2"></i> 상세 내역을 불러오는 중...</td></tr>`;

            const url = `${resultApiUrl}?event_key=${eventKey}&page=${page}`;

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP Error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    renderResultTable(data.data);
                    renderResultPagination(data.total_pages, data.current_page, data.total_count);
                })
                .catch(error => {
                    console.error('Error loading result detail data:', error);
                    detailTableBody.innerHTML = `<tr><td colspan="${RESULT_COLSPAN_COUNT}" class="text-center text-danger">데이터 로드 실패: ${error.message}</td></tr>`;
                });
        }

        // **수정**: 문자열 이스케이프 로직 보강
        function escapeJsString(str) {
            if (!str) return '';
            return str.toString()
                .replace(/`/g, '\\`') // 백틱 이스케이프
                .replace(/'/g, "\\'") // 작은따옴표 이스케이프
                .replace(/\n/g, ' ')
                .replace(/\r/g, '');
        }

        // 당첨 상세 테이블 렌더링 함수
        function renderResultTable(data) {
            let html = '';
            if (data.length === 0) {
                html = `<tr><td colspan="${RESULT_COLSPAN_COUNT}" class="text-center text-muted">당첨/참여 내역이 없습니다.</td></tr>`;
            } else {
                data.forEach(result => {
                    // 콜백 실패 내역이 있다면 빨간색으로 표시
                    const callbackClass = (result.callback_success === '0' && result.callback_attempt_at) ? 'text-danger fw-bold' : (result.callback_success === '1' ? 'text-success fw-bold' : 'text-muted');
                    const callbackText = result.callback_attempt_at ? (result.callback_success === '1' ? '성공 (200)' : `실패 (${result.callback_response_code || 'N/A'})`) : '미시도';
                    const resultBadge = result.is_prize == 1 ? 'badge bg-success' : 'badge bg-secondary';

                    // 🚨 수정된 부분: 응답 바디에 escapeJsString 함수 적용
                    const escapedBody = escapeJsString(result.callback_response_body);

                    html += `
                        <tr>
                            <td>${result.result_id}</td>
                            <td>${result.user_key.substring(0, 10)}...</td>
                            <td>${new Date(result.result_at).toLocaleString()}</td>
                            <td>${result.item_content} (${result.item_idx})</td>
                            <td><span class="${resultBadge}">${result.is_prize == 1 ? '당첨' : '꽝'}</span></td>
                            <td class="small">${result.callback_attempt_at || 'N/A'}</td>
                            <td class="${callbackClass}">
                                ${callbackText}
                                ${result.callback_success === '0' ?
                        `<a href="#" onclick='showCallbackDetail(
                                        "${result.result_id}",
                                        "${result.callback_response_code}",
                                        \`${escapedBody}\` // ✨ 보강된 이스케이프 함수 적용
                                    )' title="응답 상세 보기"><i class="fas fa-eye ms-1"></i></a>`
                        : ''
                    }
                            </td>
                        </tr>
                    `;
                });
            }
            detailTableBody.innerHTML = html;
        }

        // 당첨 상세 페이징 렌더링 함수
        function renderResultPagination(totalPages, currentPage, totalCount) {
            detailPaginationUl.innerHTML = '';
            detailTotalCountEl.textContent = totalCount.toLocaleString();

            const startItem = (currentPage - 1) * resultLimit + 1;
            const endItem = Math.min(currentPage * resultLimit, totalCount);
            detailPaginationInfoEl.textContent = `${startItem.toLocaleString()} - ${endItem.toLocaleString()} / 총 ${totalCount.toLocaleString()}건`;

            const maxPagesToShow = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxPagesToShow / 2));
            let endPage = Math.min(totalPages, startPage + maxPagesToShow - 1);

            if (endPage - startPage + 1 < maxPagesToShow) {
                startPage = Math.max(1, endPage - maxPagesToShow + 1);
            }

            // Previous button
            detailPaginationUl.innerHTML += `
                <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${currentPage - 1}" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            `;

            // Page numbers
            for (let i = startPage; i <= endPage; i++) {
                detailPaginationUl.innerHTML += `
                    <li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `;
            }

            // Next button
            detailPaginationUl.innerHTML += `
                <li class="page-item ${currentPage === totalPages || totalPages === 0 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${currentPage + 1}" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            `;

            // 페이지 클릭 이벤트 리스너
            detailPaginationUl.querySelectorAll('.page-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const page = parseInt(this.getAttribute('data-page'));
                    if (!isNaN(page) && page >= 1 && page <= totalPages && page !== currentPage) {
                        loadResultDetails(page);
                    }
                });
            });
        }


        // ------------------------------------------------------------------
        // --- [C] 콜백 실패 전체 목록 모달 (FullFailedCallbacksModal) 로직 ---
        // ------------------------------------------------------------------

        // 모달이 열릴 때 데이터를 로드합니다.
        failedModalElement.addEventListener('show.bs.modal', function () {
            loadFailedCallbackList(1);
        });

        // 모달이 닫힐 때 초기화
        failedModalElement.addEventListener('hidden.bs.modal', function () {
            failedCurrentPage = 1;
            failedTableBody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">데이터를 불러오는 중...</td></tr>';
            failedPaginationUl.innerHTML = '';
            failedTotalCountEl.textContent = '0';
            failedPaginationInfoEl.textContent = '';
        });

        // 콜백 실패 목록 로드 함수
        function loadFailedCallbackList(page) {
            failedCurrentPage = page;
            failedTableBody.innerHTML = `<tr><td colspan="${FAILED_COLSPAN_COUNT}" class="text-center text-danger"><i class="fas fa-spinner fa-spin me-2"></i> 실패 내역을 불러오는 중...</td></tr>`;

            const url = `${failedApiUrl}?event_key=${eventKey}&page=${page}`;

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP Error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    renderFailedCallbackTable(data.data);
                    renderFailedCallbackPagination(data.total_pages, data.current_page, data.total_count);
                })
                .catch(error => {
                    console.error('Error loading failed callback data:', error);
                    failedTableBody.innerHTML = `<tr><td colspan="${FAILED_COLSPAN_COUNT}" class="text-center text-danger">데이터 로드 실패: ${error.message}</td></tr>`;
                });
        }

        // 콜백 실패 테이블 렌더링 함수
        function renderFailedCallbackTable(data) {
            let html = '';
            if (data.length === 0) {
                html = `<tr><td colspan="${FAILED_COLSPAN_COUNT}" class="text-center text-muted">실패 내역이 없습니다. (Good!)</td></tr>`;
            } else {
                data.forEach(log => {

                    // 🚨 수정된 부분: 응답 바디에 escapeJsString 함수 적용
                    const escapedBody = escapeJsString(log.response_body);

                    html += `
                        <tr>
                            <td class="small">${log.log_id}</td>
                            <td>${log.result_id}</td>
                            <td>${new Date(log.attempt_at).toLocaleString()}</td>
                            <td>${new Date(log.result_at).toLocaleString()}</td>
                            <td class="small">${log.user_key.substring(0, 10)}...</td>
                            <td class="small" title="${log.item_content}">${log.item_content} (${log.item_idx})</td>
                            <td class="fw-bold text-danger">${log.response_code || 'N/A'}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-info me-1"
                                    onclick='showCallbackDetail(
                                        "${log.result_id}",
                                        "${log.response_code}",
                                        // 응답 바디를 따옴표 문제 없이 안전하게 전달
                                        \`${escapedBody}\` // ✨ 보강된 이스케이프 함수 적용
                                    )' title="응답 상세 보기">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-success btn-retry-callback" data-log-id="${log.log_id}" title="콜백 재시도">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }
            failedTableBody.innerHTML = html;
        }

        // 콜백 실패 페이징 렌더링 함수
        function renderFailedCallbackPagination(totalPages, currentPage, totalCount) {
            failedPaginationUl.innerHTML = '';
            failedTotalCountEl.textContent = totalCount.toLocaleString();

            const startItem = (currentPage - 1) * failedLimit + 1;
            const endItem = Math.min(currentPage * failedLimit, totalCount);
            failedPaginationInfoEl.textContent = `${startItem.toLocaleString()} - ${endItem.toLocaleString()} / 총 ${totalCount.toLocaleString()}건`;

            const maxPagesToShow = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxPagesToShow / 2));
            let endPage = Math.min(totalPages, startPage + maxPagesToShow - 1);

            if (endPage - startPage + 1 < maxPagesToShow) {
                startPage = Math.max(1, endPage - maxPagesToShow + 1);
            }

            // Previous button
            failedPaginationUl.innerHTML += `
                <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${currentPage - 1}" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            `;

            // Page numbers
            for (let i = startPage; i <= endPage; i++) {
                failedPaginationUl.innerHTML += `
                    <li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `;
            }

            // Next button
            failedPaginationUl.innerHTML += `
                <li class="page-item ${currentPage === totalPages || totalPages === 0 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${currentPage + 1}" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            `;

            // 페이지 클릭 이벤트 리스너
            failedPaginationUl.querySelectorAll('.page-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const page = parseInt(this.getAttribute('data-page'));
                    if (!isNaN(page) && page >= 1 && page <= totalPages && page !== currentPage) {
                        loadFailedCallbackList(page);
                    }
                });
            });
        }

        // ------------------------------------------------------------------
        // --- [D] 콜백 재시도 로직 (8082/adm -> Redis 큐) ---
        // ------------------------------------------------------------------

        // 재시도 버튼 클릭 이벤트 리스너 (DOM이 동적으로 생성되므로 버블링 사용)
        failedTableBody.addEventListener('click', function(e) {
            const retryButton = e.target.closest('.btn-retry-callback');
            if (retryButton) {
                e.preventDefault();
                const logId = retryButton.getAttribute('data-log-id');
                if (confirm(`로그 ID ${logId}에 대해 콜백 재시도 메시지를 Redis 큐에 다시 넣어 워커가 처리하도록 하시겠습니까?`)) {
                    processCallbackRetry(logId, retryButton);
                }
            }
        });

        /**
         * 콜백 재시도 AJAX 요청 처리 (Redis 큐에 재전송)
         */
        function processCallbackRetry(logId, buttonElement) {
            const originalHtml = buttonElement.innerHTML;
            const currentRetryPage = failedCurrentPage;

            // 버튼 비활성화 및 스피너 표시
            buttonElement.disabled = true;
            buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            fetch('<?= base_url("admin/retry_callback_ajax") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `log_id=${logId}`
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`✅ ${data.message} 목록을 새로 고칩니다. (워커가 곧 처리 예정)`);
                        // 성공 시 (DB 플래그 업데이트 성공 시) 현재 페이지 목록 새로 로드
                        loadFailedCallbackList(currentRetryPage);
                    } else {
                        alert(`❌ 콜백 재시도 실패: ${data.message}`);
                        buttonElement.disabled = false;
                        buttonElement.innerHTML = originalHtml;
                    }
                })
                .catch(error => {
                    console.error('Retry error:', error);
                    alert('🚨 서버 통신 오류가 발생했습니다.');
                    buttonElement.disabled = false;
                    buttonElement.innerHTML = originalHtml;
                });
        }
    });
</script>