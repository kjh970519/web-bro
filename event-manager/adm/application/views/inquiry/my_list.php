<!-- 이 뷰는 Bootstrap 또는 비슷한 CSS 프레임워크가 적용되어 있다고 가정하며, Inquiry/index에서 고객 모드로 호출됩니다. -->
<div style="max-width: 900px; margin: 2rem auto; padding: 1rem;">
    <h3 class="mb-4">나의 문의 내역 (고객 ID: <?= $user_id ?>)</h3>

    <!-- Flash Message 표시 -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success" role="alert">
            <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-end mb-3">
        <a href="<?= base_url('inquiry/write') ?>" class="btn btn-primary">
            + 새 문의 작성
        </a>
    </div>

    <table class="table table-hover align-middle">
        <thead>
        <tr>
            <th style="width: 10%;">번호</th>
            <th style="width: 55%;">제목</th>
            <th style="width: 20%;">상태</th>
            <th style="width: 15%;">등록일</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($inquiries)) { ?>
            <tr>
                <td colspan="4" class="text-center text-muted py-4">아직 등록된 문의가 없습니다.</td>
            </tr>
        <?php } else { ?>
            <?php foreach ($inquiries AS $inquiry) {
                $status_class = ($inquiry['status'] == 'answered') ? 'success' : 'warning';
                $status_text = ($inquiry['status'] == 'answered') ? '답변 완료' : '답변 대기';
                ?>
                <tr style="cursor: pointer;">
                    <td><?= $inquiry['id'] ?></td>
                    <!-- [수정] 통합 상세 페이지로 이동 -->
                    <td><a href="<?= base_url('inquiry/detail/' . $inquiry['id']) ?>"><?= htmlspecialchars($inquiry['title']) ?></a></td>
                    <td>
                        <span class="badge bg-<?= $status_class ?>"><?= $status_text ?></span>
                    </td>
                    <td><?= date('Y-m-d', strtotime($inquiry['created_at'])) ?></td>
                </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>

    <div class="alert alert-info mt-4">
        **참고:** 문의 제목 클릭 시, 대화형으로 구현된 상세 페이지에서 관리자의 답변을 확인할 수 있습니다.
    </div>
</div>