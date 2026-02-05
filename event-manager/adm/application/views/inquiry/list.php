<div style="max-width: 1200px; margin: 0 1rem;">
    <h3 class="mb-4">고객 문의 관리 (최고 관리자)</h3>

    <table class="table table-hover align-middle">
        <thead>
        <tr>
            <th style="width: 5%;">번호</th>
            <th style="width: 10%;">고객 ID</th>
            <th style="width: 55%;">제목</th>
            <th style="width: 15%;">상태</th>
            <th style="width: 15%;">등록일</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($inquiries)) { ?>
            <tr>
                <td colspan="5" class="text-center text-muted py-4">등록된 문의가 없습니다.</td>
            </tr>
        <?php } else { ?>
            <?php foreach ($inquiries AS $inquiry) {
                $status_class = ($inquiry['status'] == 'answered') ? 'success' : 'warning';
                $status_text = ($inquiry['status'] == 'answered') ? '답변 완료' : '답변 대기';
                ?>
                <tr onclick="location.href='<?= base_url('inquiry/detail/' . $inquiry['id']) ?>'" style="cursor: pointer;">
                    <td><?= $inquiry['id'] ?></td>
                    <td><?= $inquiry['user_id'] ?></td>
                    <td><?= htmlspecialchars($inquiry['title']) ?></td>
                    <td>
                        <span class="badge bg-<?= $status_class ?>"><?= $status_text ?></span>
                    </td>
                    <td><?= $inquiry['created_at'] ?></td>
                </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
</div>