<div style="max-width: 1200px; margin: 0 1rem;">
    <table class="table table-hover align-middle">
        <colgroup>
            <col style="width: 5%;">
            <col style="width: 10%;">
            <col style="width: 20%;"> <!-- 이름 컬럼 너비 조정 -->
            <col style="width: 20%;"> <!-- 기간 컬럼 너비 조정 -->
            <col style="width: 8%;">
            <col style="width: 10%;">
            <col style="width: 27%;"> <!-- 관리 컬럼 너비 조정 -->
        </colgroup>
        <thead>
        <tr>
            <th>번호</th>
            <th>이벤트 타입</th>
            <th>이벤트 이름</th>
            <th>이벤트 기간</th>
            <th>사용유무</th>
            <th>담당자</th>
            <th>관리</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($events AS $no => $event) { // PHP 블록 시작: 반드시 'php'를 명시합니다.
            $event_key = $event['event_key'];
            $prizes = $prize_summaries[$event_key] ?? [];

            // resources 객체 전체를 JSON으로 인코딩하여 HTML data 속성에 저장합니다.
            $resource_data = htmlspecialchars(json_encode($event['resources'] ?? []), ENT_QUOTES, 'UTF-8');
            ?>
            <!-- 이벤트 행에 resource data 속성 추가 -->
            <tr data-event-key="<?= $event_key ?>" class="event-row" data-resources="<?= $resource_data ?>">
                <td><?= $no + 1 ?></td>
                <td><?= $event_type[$event['type']] ?></td>
                <td><?= $event['title'] ?></td>
                <td><?= $event['start_time'] ?> ~ <?= $event['end_time'] ?></td>

                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input use-yn-toggle" type="checkbox" role="switch" id="useYnSwitch_<?= $event_key ?>"
                               data-event-key="<?= $event_key ?>"
                            <?= ($event['use_yn'] == 'Y') ? 'checked' : '' ?>>
                        <label class="form-check-label visually-hidden" for="useYnSwitch_<?= $event_key ?>">사용유무</label>
                    </div>
                </td>

                <td><?= $event['staff_name'] ?></td>
                <td>
                    <? if ($event['event_url']) { ?>
                    <a href="<?= $event['event_url'] ?>" class="btn btn-primary btn-sm px-3 me-1" target="_blank">이벤트 바로가기</a>
                    <? } ?>
                    <button type="button" class="btn btn-success btn-sm px-3 install-code-btn me-1" data-bs-toggle="modal" data-event-key="<?= $event_key ?>" data-bs-target="#installCodeModal">설치 코드</button>
                    <button type="button" class="btn btn-info btn-sm px-3 view-prize-summary-btn me-1" data-event-key="<?= $event_key ?>">현황 보기</button>
                    <a href="/event/form?event_key=<?= $event_key ?>" class="btn btn-outline-secondary btn-sm px-3 me-1">수정</a>
                    <a href="#" class="btn btn-outline-danger btn-sm px-3 delete-event-btn" data-event-key="<?= $event_key ?>">삭제</a>
                </td>
            </tr>

            <tr class="prize-summary-row" id="prize-summary-<?= $event_key ?>" style="display: none;">
                <td colspan="7" class="p-0">
                    <div class="p-3 bg-light border-bottom">
                        <?php if (empty($prizes)) { ?>
                            <p class="text-muted m-0">등록된 상품이 없습니다.</p>
                        <?php } else { ?>
                            <table class="table table-sm table-bordered m-0 bg-white">
                                <colgroup>
                                    <col style="width: 5%;">
                                    <col style="width: 15%;">
                                    <col style="width: 10%;">
                                    <col style="width: 13%;">
                                    <col style="width: 13%;">
                                    <col style="width: 13%;">
                                    <col style="width: 13%;">
                                    <col style="width: 13%;">
                                </colgroup>
                                <thead class="table-secondary">
                                <tr>
                                    <th>순서</th>
                                    <th>상품 내용</th>
                                    <th>타입</th>
                                    <th>확률 (%)</th>
                                    <th>총 수량</th>
                                    <th>남은 수량</th>
                                    <th>발급 수량 (누적)</th>
                                    <th>일별 제한</th>
                                    <th>일별 발급 (오늘)</th>
                                    <th>일별 남은 수량</th> </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($prizes as $prize) {
                                    $item_idx = $prize['item_idx'];
                                    $is_boom = ($prize['item_type'] === 'boom');

                                    $actual_percent = $prize['actual_percent'] ?? 0;

                                    // 💡 새로운 계산 값 변수 설정
                                    $remaining_cnt = $prize['calculated_remaining_cnt'];
                                    $daily_limit_cnt = $prize['daily_limit_cnt'];
                                    $daily_remaining_cnt = $prize['daily_remaining_cnt'];
                                    $today_issued = $prize['today_issued_cnt'];
                                    ?>
                                    <tr class="<?= $is_boom ? 'table-warning' : '' ?>">
                                        <td><?= $item_idx ?></td>
                                        <td><?= $prize['item_content'] ?> (<?= $prize['item_value'] ?>)</td>
                                        <td>
                                                <span class="badge bg-<?= $is_boom ? 'secondary' : 'primary' ?>">
                                                    <?= $is_boom ? '꽝' : '당첨' ?>
                                                </span>
                                        </td>
                                        <td><?= number_format($actual_percent, 2) ?></td>
                                        <td class="<?= ($prize['total_item_cnt'] == -1) ? 'text-primary' : '' ?>">
                                            <?= ($prize['total_item_cnt'] == -1) ? '무제한' : number_format($prize['total_item_cnt']) ?>
                                        </td>

                                        <td class="<?= ($remaining_cnt !== -1 && $remaining_cnt < 1) ? 'text-danger fw-bold' : '' ?>">
                                            <?= ($remaining_cnt == -1) ? '무제한' : number_format($remaining_cnt) ?>
                                        </td>

                                        <td><?= number_format($prize['total_issue_cnt']) ?></td>

                                        <td>
                                            <?= ($daily_limit_cnt == -1) ? '무제한' : number_format($daily_limit_cnt) ?>
                                        </td>

                                        <td>
                                                <span class="<?= ($today_issued > 0) ? 'text-success fw-bold' : 'text-muted' ?>">
                                                    <?= number_format($today_issued) ?>
                                                </span>
                                        </td>

                                        <td class="<?= ($daily_remaining_cnt !== -1 && $daily_remaining_cnt < 1) ? 'text-danger fw-bold' : '' ?>">
                                            <?= ($daily_remaining_cnt == -1) ? '무제한' : number_format($daily_remaining_cnt) ?>
                                        </td>
                                    </tr>
                                <?php } // 내부 루프 닫기 ?>
                                </tbody>
                            </table>
                        <?php } // if empty($prizes) 닫기 ?>
                    </div>
                </td>
            </tr>
        <?php } // 메인 루프 닫기 ?>
        </tbody>
    </table>

    <div>
        <a href="/event/form" class="btn btn-outline-primary btn-sm px-3" style="float: right;">생성</a>
    </div>
</div>

<!-- 설치 코드 모달 (Bootstrap 5 가정) -->
<div class="modal fade" id="installCodeModal" tabindex="-1" aria-labelledby="installCodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="installCodeModalLabel">이벤트 위젯 설치 코드 복사</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><strong>[<span id="modal-event-title"></span>]</strong> 이벤트의 디바이스별 설치 코드를 선택해주세요.</p>

                <!-- 설치 코드 사용 방법 안내 (<code> 태그를 사용하여 명확하게 텍스트로 표시) -->
                <div class="alert alert-warning mb-4" role="alert">
                    <h6 class="alert-heading fw-bold">📢 설치 코드 사용 방법 안내 (매우 중요!)</h6>
                    <ul class="mb-0 ps-3" style="list-style-type: disc;">
                        <!-- 💡 <code> 태그 사용 및 엔티티 유지 -->
                        <li>1. **위젯 영역 (<code>&lt;div&gt;</code>)**: 복사한 <code>&lt;div&gt;</code> 태그는 **위젯을 표시하고 싶은 곳 어디든지** 삽입하세요. (예: 페이지 본문, 사이드바 등)</li>
                        <!-- 💡 <code> 태그 사용 및 엔티티 유지 -->
                        <li>2. **스크립트 코드 (<code>&lt;script&gt;</code>)**: 위젯 스크립트(<code>&lt;script&gt;</code> 태그 전체)는 **전체 페이지에서 단 한 번만** 선언해야 합니다. 여러 이벤트를 운영하더라도 이 스크립트 코드는 페이지당 한 번만 넣어주세요.</li>
                        <!-- 💡 <code> 태그 사용 및 엔티티 유지 -->
                        <li>3. **최적의 위치**: 스크립트 로딩으로 인한 성능 저하를 막기 위해, 스크립트 코드는 닫는 <code>&lt;/body&gt;</code> 태그 **바로 위**에 배치하는 것을 권장합니다.</li>
                    </ul>
                </div>

                <div id="device-buttons" class="d-flex flex-wrap gap-2 mb-4">
                    <!-- 디바이스 버튼들이 여기에 동적으로 삽입됩니다. -->
                </div>

                <div class="alert alert-info" role="alert">
                    <h6 class="alert-heading">복사할 코드 미리보기</h6>
                    <!-- `pre` 태그에 최소 높이를 주어 시각적으로 명확하게 구분 -->
                    <pre id="code-preview" class="p-2 bg-dark text-white rounded small" style="overflow-x: auto; min-height: 5em; white-space: pre-wrap;">
                    </pre>
                    <p class="mb-0 mt-2 text-warning fw-bold">
                        ⚠️ 주의: `data-user-key` 값을 **반드시** 회원 고유 식별값으로 변경해야 합니다.
                    </p>
                </div>

                <div id="copy-message" class="mt-3 text-success fw-bold" style="display: none;">
                    ✅ 설치 코드가 클립보드에 복사되었습니다.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">닫기</button>
            </div>
        </div>
    </div>
</div>

<script>
    // AppConfig는 PHP 변수를 사용하므로 인라인으로 유지합니다.
    window.AppConfig = window.AppConfig || {};
    window.AppConfig.toggleUseYnUrl = '<?= base_url('event/toggle_use_yn') ?>';
    window.AppConfig.deleteEventUrl = '<?= base_url('event/delete_event') ?>';
</script>
<!-- list.js 파일에 이제 모달 관련 로직이 모두 포함됩니다. -->
<script src="<?= base_url('assets/js/list.js')."?_=".date('YmdHis') ?>"></script>