<?php
$pc_width = $event['resources']['size']['PC']['width'] ?? '';
$mobile_width = $event['resources']['size']['MOBILE']['width'] ?? '';
?>
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-secondary text-white fw-bold">이벤트 사이즈</div>
    <div class="card-body">

        <div class="device-item mb-2 border rounded p-2" data-fixed="1">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">디바이스명</label>
                    <input type="text" class="form-control form-control-sm" value="PC" readonly>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Width</label>
                    <input type="text" class="form-control form-control-sm" name="size[PC][width]" placeholder="500px" required
                           value="<?= $pc_width ?>">
                </div>
                <div class="col-md-1">
                    <label class="form-label">삭제</label>
                    <button type="button" class="btn btn-secondary btn-sm w-100" disabled>고정</button>
                </div>
            </div>
        </div>

        <div class="device-item mb-2 border rounded p-2" data-fixed="1">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">디바이스명</label>
                    <input type="text" class="form-control form-control-sm" value="MOBILE" readonly>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Width</label>
                    <input type="text" class="form-control form-control-sm" name="size[MOBILE][width]" placeholder="250px" required
                           value="<?= $mobile_width ?>">
                </div>
                <div class="col-md-1">
                    <label class="form-label">삭제</label>
                    <button type="button" class="btn btn-secondary btn-sm w-100" disabled>고정</button>
                </div>
            </div>
        </div>

        <div id="device-wrapper">
            <?php
            if (isset($event['resources']['size'])) {
                foreach ($event['resources']['size'] as $device_name => $device_data) {
                    // PC와 MOBILE을 제외한 동적 디바이스만 출력
                    if ($device_name !== 'PC' && $device_name !== 'MOBILE' && isset($device_data['width'])) {
                        $width = $device_data['width'] ?? '';
                        ?>
                        <div class="device-item mb-2 border rounded p-2" data-fixed="0">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-2">
                                    <label class="form-label">디바이스명</label>
                                    <input type="text" class="form-control form-control-sm" name="size[<?= $device_name ?>][name]" value="<?= $device_name ?>" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Width</label>
                                    <input type="text" class="form-control form-control-sm" name="size[<?= $device_name ?>][width]" placeholder="Width (예: 500px)" required value="<?= $width ?>">
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">삭제</label>
                                    <button type="button" class="btn btn-danger btn-sm w-100 remove-device-btn">삭제</button>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                }
            }
            ?>
        </div>

        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addDevice()">디바이스 추가</button>

        <div class="mt-3" id="size-notes">
            <ul>
                <ol data-type="scratch">- 스크래치 쿠폰은 **5:3 비율 고정** (예: 500px * 300px)</ol>
                <ol data-type="roulette">- 룰렛은 **1:1 비율 고정** (예: 400px * 400px)</ol>
            </ul>
        </div>

    </div>
</div>