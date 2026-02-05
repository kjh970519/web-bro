<div class="card mb-4 shadow-sm">
    <div class="card-header bg-info text-white fw-bold">리소스 이미지</div>
    <div class="card-body">

        <div class="resource-group mb-3" id="scratch-resources" style="display:none;">
            <?php
            $images = $event['resources']['images'] ?? [];
            $cover_img = $images['cover-img'] ?? '';
            $prize_bg_img = $images['prize-background-img'] ?? '';
            $boom_bg_img = $images['boom-background-img'] ?? '';
            ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">커버이미지</label>
                    <? if ($cover_img) { echo "<div class='mb-1'><img src='{$cover_img}' style='max-height: 40px; max-width: 100%; border: 1px solid #ccc;'></div>"; } ?>
                    <input type="file" class="form-control form-control-sm" name="images[cover-img]">
                </div>
                <div class="col-md-3">
                    <label class="form-label">당첨 배경이미지</label>
                    <? if ($prize_bg_img) { echo "<div class='mb-1'><img src='{$prize_bg_img}' style='max-height: 40px; max-width: 100%; border: 1px solid #ccc;'></div>"; } ?>
                    <input type="file" class="form-control form-control-sm" name="images[prize-background-img]">
                </div>
                <div class="col-md-3">
                    <label class="form-label">꽝 배경이미지</label>
                    <? if ($boom_bg_img) { echo "<div class='mb-1'><img src='{$boom_bg_img}' style='max-height: 40px; max-width: 100%; border: 1px solid #ccc;'></div>"; } ?>
                    <input type="file" class="form-control form-control-sm" name="images[boom-background-img]">
                </div>
            </div>
        </div>

        <div class="resource-group mb-3" id="roulette-resources" style="display:none;">
            <?php
            $frame_img = $images['frame-img'] ?? '';
            $board_img = $images['board-img'] ?? '';
            $pin_img = $images['pin-img'] ?? '';
            ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">프레임 이미지</label>
                    <? if ($frame_img) { echo "<div class='mb-1'><img src='{$frame_img}' style='max-height: 40px; max-width: 100%; border: 1px solid #ccc;'></div>"; } ?>
                    <input type="file" class="form-control form-control-sm" name="images[frame-img]">
                </div>
                <div class="col-md-3">
                    <label class="form-label">보드 이미지</label>
                    <? if ($board_img) { echo "<div class='mb-1'><img src='{$board_img}' style='max-height: 40px; max-width: 100%; border: 1px solid #ccc;'></div>"; } ?>
                    <input type="file" class="form-control form-control-sm" name="images[board-img]">
                </div>
                <div class="col-md-3">
                    <label class="form-label">핀 이미지</label>
                    <? if ($pin_img) { echo "<div class='mb-1'><img src='{$pin_img}' style='max-height: 40px; max-width: 100%; border: 1px solid #ccc;'></div>"; } ?>
                    <input type="file" class="form-control form-control-sm" name="images[button-img]">
                </div>
            </div>
        </div>

    </div>
</div>