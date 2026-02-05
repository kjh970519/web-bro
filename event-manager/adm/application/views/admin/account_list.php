<div class="card shadow-lg border-0" style="max-width: 900px; margin: 40px auto;">
    <div class="card-body p-5">
        <h3 class="mb-4 text-center font-weight-bold text-primary">담당자 계정 관리 👥</h3>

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

        <?php
        $is_master_account = ($this->session->userdata('company_id') === null);
        $is_super_admin = ($this->session->userdata('admin_id') == 1);
        ?>

        <?php if($is_master_account) { ?>

            <h4 class="mt-4 mb-3 text-secondary">서브 담당자 목록</h4>
            <a href="/admin/add_sub_account" class="btn btn-sm btn-primary mb-3 float-end">담당자 추가 +</a>

            <table class="table table-bordered table-hover">
                <thead class="table-light">
                <tr>
                    <th style="width: 30%;">이름</th>
                    <th style="width: 40%;">아이디</th>
                    <th style="width: 30%;">관리</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($sub_list)): ?>
                    <?php foreach($sub_list as $row) { ?>
                        <tr>
                            <td><?php echo html_escape($row->staff_name); ?></td>
                            <td><?php echo html_escape($row->username); ?></td>
                            <td>
                                <button
                                        class="btn btn-sm btn-danger delete-btn"
                                        data-user-id="<?php echo $row->id; ?>"
                                        data-staff-name="<?php echo html_escape($row->staff_name); ?>">
                                    제거
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">등록된 서브 담당자가 없습니다.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

            <? if ($is_super_admin) { ?>
                <h4 class="mt-5 mb-3 text-secondary">마스터 계정 플랜 관리</h4>
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                    <tr>
                        <th style="width: 20%;">회사/마스터</th>
                        <th style="width: 15%;">현재 플랜</th>
                        <th style="width: 25%;">만료일</th>
                        <th style="width: 40%;">플랜 변경 / 연장</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($master_list)): ?>
                        <?php foreach($master_list as $row) {
                            // 만료일 포맷팅
                            $expiry_date = empty($row->plan_expiry_at) ? '없음' : date('Y-m-d', strtotime($row->plan_expiry_at));
                            $is_expired = (!empty($row->plan_expiry_at) && strtotime($row->plan_expiry_at) < time());
                            $expiry_class = $is_expired ? 'text-danger font-weight-bold' : 'text-success';
                            ?>
                            <tr data-admin-id="<?= $row->id; ?>">
                                <td>
                                    <strong><?php echo html_escape($row->staff_name); ?></strong>
                                    <small>(<?= html_escape($row->username); ?>)</small>
                                </td>
                                <td><span class="current-plan-name-<?= $row->id; ?>"><?= html_escape($row->plan_name); ?></span></td>

                                <td>
                                <span class="current-expiry-at-<?= $row->id; ?> <?= $expiry_class; ?>">
                                    <?= $expiry_date . ($is_expired ? ' (만료)' : ''); ?>
                                </span>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <select
                                                class="form-select form-select-sm plan-select me-2"
                                                data-admin-id="<?= $row->id; ?>"
                                                data-current-plan-id="<?= $row->plan_id; ?>"
                                                style="max-width: 130px;">

                                            <option value="" disabled selected>플랜 선택</option>

                                            <?php if (!empty($plan_list)): ?>
                                                <?php foreach($plan_list as $plan) { ?>
                                                    <option
                                                            value="<?= $plan->id; ?>"
                                                            data-plan-name="<?= html_escape($plan->plan_name); ?>"
                                                        <?= ($row->plan_id == $plan->id) ? 'selected' : ''; ?>>
                                                        <?= html_escape($plan->plan_name); ?>
                                                    </option>
                                                <?php } ?>
                                            <?php endif; ?>
                                        </select>

                                        <select
                                                class="form-select form-select-sm expiry-months-select me-2"
                                                data-admin-id="<?= $row->id; ?>"
                                                data-original-months="0"
                                                style="max-width: 90px;">
                                            <option value="0" selected>기간 선택</option>
                                            <?php for ($i = 1; $i <= 36; $i++): ?>
                                                <option value="<?= $i; ?>"><?= $i; ?>개월</option>
                                            <?php endfor; ?>
                                        </select>

                                        <button
                                                class="btn btn-sm btn-success plan-save-btn d-none"
                                                data-admin-id="<?= $row->id; ?>">
                                            저장
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">플랜 관리 대상 계정이 없습니다.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            <? } ?>

        <?php } else { ?>
            <div class="alert alert-info text-center font-weight-bold">
                서브 계정으로 로그인 중입니다. 서브 계정 목록 관리는 마스터 계정으로 로그인해야 합니다.
            </div>
        <?php } ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';

        // 1. 서브 계정 삭제 로직 (기존 로직 유지)
        const deleteButtons = document.querySelectorAll('.delete-btn');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const userId = this.getAttribute('data-user-id');
                const staffName = this.getAttribute('data-staff-name');

                if (confirm(staffName + ' 담당자를 정말로 삭제하시겠습니까? 이 작업은 되돌릴 수 없습니다.')) {
                    window.location.href = '/admin/delete_sub_account/' + userId;
                }
            });
        });

        // 2. 🔑 플랜 변경 로직
        const planSelects = document.querySelectorAll('.plan-select');

        planSelects.forEach(select => {
            const adminId = select.getAttribute('data-admin-id');
            const saveButton = document.querySelector('.plan-save-btn[data-admin-id="' + adminId + '"]');
            const expirySelect = document.querySelector('.expiry-months-select[data-admin-id="' + adminId + '"]');

            // 헬퍼 함수: 저장 버튼 활성화/비활성화
            const toggleSaveButton = () => {
                const currentPlanId = parseInt(select.getAttribute('data-current-plan-id'));
                const newPlanId = parseInt(select.value);

                const newExpiryMonths = expirySelect.value;

                let isChanged = false;

                // 1. 플랜 ID가 변경된 경우
                if (currentPlanId !== newPlanId) {
                    isChanged = true;
                }
                // 2. 플랜 ID는 동일하지만, 기간 선택 값이 '기간 선택(0개월)'이 아닌 다른 값으로 변경된 경우 (플랜 연장)
                else if (newExpiryMonths !== '0') {
                    isChanged = true;
                }

                if (isChanged) {
                    saveButton.classList.remove('d-none');
                } else {
                    saveButton.classList.add('d-none');
                }
            };

            // 이벤트 리스너: 플랜 또는 기간이 변경될 때
            select.addEventListener('change', toggleSaveButton);
            expirySelect.addEventListener('change', toggleSaveButton);

            // 저장 버튼 클릭 시 (AJAX 요청)
            saveButton.addEventListener('click', function() {
                const selectedOption = select.options[select.selectedIndex];
                const newPlanId = selectedOption.value;
                const newPlanName = selectedOption.getAttribute('data-plan-name');
                const newExpiryMonths = expirySelect.value;

                // 확인 메시지 구성
                let actionMessage = `[${newPlanName}] 플랜으로`;
                if (newExpiryMonths !== '0') {
                    actionMessage += ` ${newExpiryMonths}개월 연장`;
                    if (parseInt(newPlanId) !== parseInt(select.getAttribute('data-current-plan-id'))) {
                        actionMessage = `[${newPlanName}] 플랜으로 변경 및 ${newExpiryMonths}개월 연장`;
                    }
                } else if (parseInt(newPlanId) === parseInt(select.getAttribute('data-current-plan-id'))) {
                    // 이 경우 toggleSaveButton이 d-none을 했어야 하지만, 혹시 모르니 체크
                    alert('플랜이 변경되지 않았으며 연장 기간도 선택되지 않았습니다.');
                    return;
                }


                if (newPlanId && confirm(`${actionMessage}하시겠습니까?`)) {

                    saveButton.disabled = true;
                    saveButton.textContent = '처리 중...';

                    // 기간 선택을 '기간 선택(0)'이 아닌 경우에만 전달합니다.
                    const monthsToSend = newExpiryMonths !== '0' ? newExpiryMonths : '';

                    fetch('/admin/upgrade_plan_ajax', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams({
                            'target_admin_id': adminId,
                            'new_plan_id': newPlanId,
                            'new_plan_name': newPlanName,
                            'new_expiry_months': monthsToSend,
                            '<?php echo $this->security->get_csrf_token_name(); ?>': csrfToken
                        })
                    })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(error => { throw new Error(error.message || '서버 오류'); });
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                alert(data.message);

                                // 성공했으니 UI 상태 업데이트 및 페이지 새로고침
                                window.location.reload();

                            } else {
                                alert('업데이트 실패: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Fetch Error:', error);
                            alert('통신 오류: ' + error.message);
                        })
                        .finally(() => {
                            saveButton.disabled = false;
                            saveButton.textContent = '저장';
                        });
                }
            });
        });
    });
</script>

<style>
    /* 폰트 크기 및 스타일 조정 (이전 요청 반영) */
    .card {
        border-radius: 18px;
    }
    .card-body {
        padding: 30px !important;
    }
    .card-body h3 {
        font-size: 1.5rem;
    }
    .table th, .table td {
        vertical-align: middle;
        font-size: 0.95rem;
    }
    .btn-primary, .btn-danger, .btn-success {
        font-size: 0.9rem;
    }
    .alert {
        padding: 0.8rem;
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }
    .form-select-sm {
        height: calc(1.5em + 0.5rem + 2px);
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    /* 플랜 선택 영역 flexbox 사용 */
    .d-flex {
        display: flex !important;
        align-items: center;
    }
    .me-2 {
        margin-right: 0.5rem !important;
    }
</style>