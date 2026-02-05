<div class="card mb-4 shadow-sm">
    <div class="card-header bg-primary text-white fw-bold">기본 정보</div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label for="event_type" class="form-label">이벤트 유형</label>
                <? if ($event_key) { ?>
                    <input type="hidden" id="event_type" name="event_type" value="<?=$event['type']?>">
                    <select class="form-select form-select-sm" required disabled>
                        <option value="">선택</option>
                        <?php foreach ($event_type as $type => $name): ?>
                            <option value="<?= $type ?>" <?= (isset($event['type']) && $event['type'] == $type) ? 'selected' : '' ?>>
                                <?= $name ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <? } else { ?>
                    <select class="form-select form-select-sm" id="event_type" name="event_type" required>
                        <option value="">선택</option>
                        <?php foreach ($event_type as $type => $name): ?>
                            <option value="<?= $type ?>" <?= (isset($event['type']) && $event['type'] == $type) ? 'selected' : '' ?>>
                                <?= $name ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <? } ?>
            </div>
            <div class="col-md-3">
                <label for="event_name" class="form-label">이벤트 이름</label>
                <input type="text" class="form-control form-control-sm" id="event_name" name="event_name" required
                       value="<?= $event['title'] ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label for="admin_id" class="form-label">담당 관리자</label>
                <? if ($event_key) { ?>
                    <? if ($this->session->userdata('company_id')) { ?>
                        <input type="hidden" id="admin_id" name="admin_id" value="<?=$event['admin_id'] ?? '' ?>" required>
                        <input type="text" class="form-control form-control-sm" value="<?=$this->session->userdata('staff_name')?>" required disabled>
                    <? } else { ?>
                        <select class="form-select form-select-sm" id="admin_id" name="admin_id" required>
                            <? foreach ($admin_list as $admin) { ?>
                                <option value="<?= $admin['id'] ?>" <?= ($admin['id'] === $event['admin_id']) ? 'selected' : '' ?>>
                                    <?= $admin['staff_name'] ?>
                                </option>
                            <? } ?>
                        </select>
                    <? } ?>
                <? } else { ?>
                    <? if ($this->session->userdata('company_id')) { ?>
                        <input type="hidden" id="admin_id" name="admin_id" value="<?=$this->session->userdata('admin_id')?>" required>
                        <input type="text" class="form-control form-control-sm" value="<?=$this->session->userdata('staff_name')?>" required readonly>
                    <? } else { ?>
                        <select class="form-select form-select-sm" id="admin_id" name="admin_id" required>
                            <? foreach ($admin_list as $admin) { ?>
                                <option value="<?= $admin['id'] ?>">
                                    <?= $admin['staff_name'] ?>
                                </option>
                            <? } ?>
                        </select>
                    <? } ?>
                <? } ?>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label for="event_name" class="form-label">이벤트 주소(선택)</label>
                <input type="text" class="form-control form-control-sm" id="event_url" name="event_url"
                       value="<?= $event['event_url'] ?? '' ?>">
                <small class="text-muted">이벤트 주소 입력시 관리자에서 링크 기능 추가</small>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label for="start_time" class="form-label">시작일/시간</label>
                <input type="datetime-local" class="form-control form-control-sm" id="start_time" name="start_time" required
                       value="<?= $event['start_time'] ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label for="end_time" class="form-label">종료일/시간</label>
                <input type="datetime-local" class="form-control form-control-sm" id="end_time" name="end_time" required
                       value="<?= $event['end_time'] ?? '' ?>">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label for="daily_reset_cnt" class="form-label">일 제공 기회</label>
                <input type="number" class="form-control form-control-sm" id="daily_reset_cnt" name="daily_reset_cnt" placeholder="1" required
                       value="<?= $event['daily_reset_cnt'] ?? '' ?>">
            </div>
        </div>

        <div class="mb-3">
            <label for="allowed_domains" class="form-label">허용 도메인 (프로토콜 포함, 멀티라인)</label>
            <textarea class="form-control form-control-sm h-25" id="allowed_domains" name="allowed_domains" rows="5" placeholder="https://example.com"><?= $event['allowed_domains'] ?? '' ?></textarea>
            <small class="text-muted">각 줄마다 허용할 도메인을 입력하세요.(입력하지 않을 경우 이벤트 사용이 제한됩니다.)</small>
        </div>
    </div>
</div>