<!-- 이 뷰는 Bootstrap 또는 비슷한 CSS 프레임워크가 적용되어 있다고 가정합니다. -->
<style>
    .chat-box {
        max-height: 500px;
        overflow-y: auto;
        padding: 15px;
        border: 1px solid #ddd;
        background-color: #f9f9f9;
        border-radius: 8px;
        margin-bottom: 15px;
    }
    .chat-message {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 15px;
        max-width: 80%;
    }
    .user-message {
        background-color: #d1e7dd; /* Success/Greenish for User */
        margin-left: auto;
        text-align: right;
    }
    .admin-message {
        background-color: #cfe2ff; /* Info/Blueish for Admin */
        margin-right: auto;
        text-align: left;
    }
    .chat-header {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 5px;
    }
    .user-message .chat-header {
        text-align: right;
    }
    .admin-message .chat-header {
        text-align: left;
    }
</style>

<div style="max-width: 900px; margin: 2rem auto; padding: 1rem;">
    <h3 class="mb-3">문의 제목: <?= htmlspecialchars($inquiry['title']) ?></h3>

    <!-- 문의 상태 표시 -->
    <?php
    $status_class = ($inquiry['status'] == 'answered') ? 'success' : 'warning';
    $status_text = ($inquiry['status'] == 'answered') ? '답변 완료' : '답변 대기';
    ?>
    <p class="fs-6 mb-4">
        상태: <span class="badge bg-<?= $status_class ?> fs-6"><?= $status_text ?></span> |
        등록일: <?= date('Y-m-d H:i', strtotime($inquiry['created_at'])) ?>
        <?php if ($is_admin): ?>
            | 작성자 ID: <?= $inquiry['user_id'] ?>
        <?php endif; ?>
    </p>

    <!-- Flash Message -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success" role="alert"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <!-- 대화창 -->
    <div class="chat-box">
        <?php if (empty($chats)): ?>
            <div class="text-center text-muted py-5">아직 대화 내용이 없습니다.</div>
        <?php endif; ?>

        <?php foreach ($chats as $chat):
            $is_user = ($chat['sender_type'] == 'user');
            $message_class = $is_user ? 'user-message' : 'admin-message';
            $sender_label = $is_user ? '고객' : ($is_admin ? '나(관리자)' : '관리자');
            ?>
            <div class="d-flex <?= $is_user ? 'justify-content-end' : 'justify-content-start' ?>">
                <div class="chat-message <?= $message_class ?>">
                    <div class="chat-header">
                        <?= $sender_label ?> · <?= date('m-d H:i', strtotime($chat['created_at'])) ?>
                    </div>
                    <?= nl2br(htmlspecialchars($chat['content'])) ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- 새 메시지 입력 폼 (고객과 관리자 모두에게 표시) -->
    <?= form_open('inquiry/save_chat/' . $inquiry['id']) ?>
    <div class="mb-3">
        <textarea class="form-control" name="chat_content" rows="3" required placeholder="답변 또는 추가 메시지를 입력하세요. (<?= $is_admin ? '관리자 답변' : '추가 문의' ?>)"></textarea>
    </div>
    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-<?= $is_admin ? 'danger' : 'primary' ?> btn-lg">
            <?= $is_admin ? '관리자 답변 등록' : '메시지 보내기' ?>
        </button>
    </div>
    <?= form_close() ?>

    <div class="mt-4 text-center">
        <a href="<?= base_url('inquiry') ?>" class="btn btn-link">
            목록으로 돌아가기
        </a>
    </div>
</div>