<div style="max-width: 700px; margin: 2rem auto; padding: 1rem;">
    <h3 class="mb-4">1:1 문의하기</h3>

    <div class="alert alert-info mb-4">
        문의하신 내용은 관리자 검토 후 답변이 달립니다. 빠른 답변을 위해 구체적인 정보를 기재해 주십시오.
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- form_open 함수는 CodeIgniter의 Form Helper가 로드되어 있어야 사용 가능합니다. -->
    <?= form_open('inquiry/submit') ?>

    <div class="mb-3">
        <label for="inquiryTitle" class="form-label fw-bold">제목</label>
        <input type="text" class="form-control" id="inquiryTitle" name="title" required placeholder="문의 제목을 입력하세요" value="<?= set_value('title') ?>">
    </div>

    <div class="mb-3">
        <label for="inquiryContent" class="form-label fw-bold">문의 내용</label>
        <textarea class="form-control" id="inquiryContent" name="content" rows="10" required placeholder="상세 내용을 입력하세요. (최소 10자)"><?= set_value('content') ?></textarea>
    </div>

    <!--
        실제 환경에서는 user_id를 Hidden 필드 대신 세션에서 가져와야 합니다.
        현재는 컨트롤러에서 user_id를 임시로 설정하고 있습니다.
    -->

    <div class="d-grid gap-2 mt-4">
        <button type="submit" class="btn btn-primary btn-lg">문의 등록</button>
    </div>

    <?= form_close() ?>

    <div class="mt-4 text-center">
        <a href="<?= base_url('/') ?>" class="btn btn-link">메인 페이지로 돌아가기</a>
    </div>
</div>