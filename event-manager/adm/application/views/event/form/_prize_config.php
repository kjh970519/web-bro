<div class="mb-3">
    <label for="callback_url" class="form-label">경품 콜백 URL</label>
    <input type="url" class="form-control form-control-sm" id="callback_url" name="callback_url" placeholder="https://example.com/callback"
           value="<?= $event['callback_url'] ?? '' ?>" required>
</div>
<input type="hidden" id="event_key" value="<?= $event_key ?? '10001' ?>">

<div class="card mb-4 shadow-sm">
    <div class="card-header bg-success text-white fw-bold">상품 설정</div>
    <div class="card-body">

        <div id="prizes-wrapper" class="sortable-area">
            <?php if (!empty($prizes)): ?>
                <?php foreach ($prizes as $i => $prize):
                    $is_total_unlimited = ($prize['total_item_cnt'] == -1);
                    $is_daily_unlimited = ($prize['daily_limit_cnt'] == -1);
                    // 💡 disabled 대신 readonly를 사용하여 서버 전송 보장
                    $readonly_total = $is_total_unlimited ? 'readonly style="background-color: #e9ecef;"' : '';
                    $readonly_daily = $is_daily_unlimited ? 'readonly style="background-color: #e9ecef;"' : '';
                    ?>
                    <div class="prize-item mb-3 border rounded p-2">
                        <div class="row g-2 align-items-end">
                            <div class="col-1">
                                <label class="form-label">순번</label>
                                <input type="number" class="form-control form-control-sm idx-field text-end" name="prizes[<?= $i ?>][item_idx]" value="<?= $prize['item_idx'] ?>" required>
                            </div>
                            <div class="col-1">
                                <label class="form-label">타입</label>
                                <select class="form-select form-select-sm" name="prizes[<?= $i ?>][item_type]" required>
                                    <option value="prize" <?= ($prize['item_type'] == 'prize') ? 'selected' : '' ?>>상품</option>
                                    <option value="boom" <?= ($prize['item_type'] == 'boom') ? 'selected' : '' ?>>꽝</option>
                                </select>
                            </div>
                            <div class="col-2">
                                <label class="form-label">당첨문구</label>
                                <input type="text" class="form-control form-control-sm" name="prizes[<?= $i ?>][item_content]" required value="<?= $prize['item_content'] ?>">
                            </div>
                            <div class="col-2">
                                <label class="form-label">콜백 URL 전송값</label>
                                <input type="text" class="form-control form-control-sm" name="prizes[<?= $i ?>][item_value]" required value="<?= $prize['item_value'] ?>">
                            </div>

                            <div class="col-1">
                                <label class="form-label">총 수량</label>
                                <input type="number" class="form-control form-control-sm total-cnt-field text-end" name="prizes[<?= $i ?>][total_item_cnt]"
                                       value="<?= $prize['total_item_cnt'] ?>" required
                                    <?= $readonly_total ?>>
                            </div>
                            <div class="col-auto text-center">
                                <label class="form-label">무제한</label>
                                <input type="checkbox" class="form-check-input unlimited-total-check" <?= $is_total_unlimited ? 'checked' : '' ?>>
                            </div>

                            <div class="col-1">
                                <label class="form-label">일 제한</label>
                                <input type="number" class="form-control form-control-sm daily-cnt-field text-end" name="prizes[<?= $i ?>][daily_limit_cnt]"
                                       value="<?= $prize['daily_limit_cnt'] ?>" required
                                    <?= $readonly_daily ?>>
                            </div>
                            <div class="col-auto text-center">
                                <label class="form-label">무제한</label>
                                <input type="checkbox" class="form-check-input unlimited-daily-check" <?= $is_daily_unlimited ? 'checked' : '' ?>>
                            </div>

                            <div class="col-1">
                                <label class="form-label">확률(가중치)</label>
                                <input type="number" class="form-control form-control-sm text-end" name="prizes[<?= $i ?>][percent]" value="<?= $prize['percent'] ?>" required>
                            </div>
                            <div class="col-2">
                                <label class="form-label">이미지</label>
                                <?php if (!empty($prize['image_path'])): ?>
                                    <div class="mb-1">
                                        <img src="<?= $prize['image_path'] ?>" style="max-height: 40px; max-width: 100%; border: 1px solid #ccc;">
                                    </div>
                                    <input type="file" class="form-control form-control-sm" name="prizes[<?= $i ?>][image]">
                                <?php else: ?>
                                    <input type="file" class="form-control form-control-sm" name="prizes[<?= $i ?>][image]" required>
                                <?php endif; ?>
                            </div>

                            <div class="col-1 d-flex align-items-end">
                                <div class="row g-1 w-100">
                                    <div class="col-6">
                                        <button type="button" class="btn btn-primary btn-sm w-100 callback-btn">콜백</button>
                                    </div>
                                    <div class="col-6">
                                        <button type="button" class="btn btn-danger btn-sm w-100 remove-btn">삭제</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="prize-item mb-3 border rounded p-2">
                    <div class="row g-2 align-items-end">
                        <div class="col-1">
                            <label class="form-label">순번</label>
                            <input type="number" class="form-control form-control-sm idx-field text-end" name="prizes[0][item_idx]" value="1" required>
                        </div>
                        <div class="col-1">
                            <label class="form-label">타입</label>
                            <select class="form-select form-select-sm" name="prizes[0][item_type]" required>
                                <option value="prize">상품</option>
                                <option value="boom">꽝</option>
                            </select>
                        </div>
                        <div class="col-2">
                            <label class="form-label">당첨문구</label>
                            <input type="text" class="form-control form-control-sm" name="prizes[0][item_content]" required>
                        </div>
                        <div class="col-2">
                            <label class="form-label">콜백 URL 전송값</label>
                            <input type="text" class="form-control form-control-sm" name="prizes[0][item_value]" required>
                        </div>

                        <div class="col-1">
                            <label class="form-label">총 수량</label>
                            <input type="number" class="form-control form-control-sm total-cnt-field text-end" name="prizes[0][total_item_cnt]" value="-1" required readonly style="background-color: #e9ecef;">
                        </div>
                        <div class="col-auto text-center">
                            <label class="form-label">무제한</label>
                            <input type="checkbox" class="form-check-input unlimited-total-check" checked>
                        </div>

                        <div class="col-1">
                            <label class="form-label">일 제한</label>
                            <input type="number" class="form-control form-control-sm daily-cnt-field text-end" name="prizes[0][daily_limit_cnt]" value="-1" required readonly style="background-color: #e9ecef;">
                        </div>
                        <div class="col-auto text-center">
                            <label class="form-label">무제한</label>
                            <input type="checkbox" class="form-check-input unlimited-daily-check" checked>
                        </div>

                        <div class="col-1">
                            <label class="form-label">확률(가중치)</label>
                            <input type="number" class="form-control form-control-sm text-end" name="prizes[0][percent]" value="25" required>
                        </div>
                        <div class="col-2">
                            <label class="form-label">이미지</label>
                            <input type="file" class="form-control form-control-sm" name="prizes[0][image]" required>
                        </div>

                        <div class="col-1 d-flex align-items-end">
                            <div class="row g-1 w-100">
                                <div class="col-6">
                                    <button type="button" class="btn btn-primary btn-sm w-100 callback-btn">콜백</button>
                                </div>
                                <div class="col-6">
                                    <button type="button" class="btn btn-danger btn-sm w-100 remove-btn">삭제</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addPrize()">상품 추가</button>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>