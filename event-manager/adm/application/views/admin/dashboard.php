<div>
    <h3><?php echo $this->session->userdata('username'); ?> 님</h3>
    <a href="/admin/logout" class="btn btn-danger btn-sm">로그아웃</a>
    <hr>
    <?php if($this->session->userdata('company_id') === null) { ?>
        <a href="/admin/add_sub_account" class="btn btn-primary mb-3">담당자 추가</a>
        <table class="table table-bordered">
            <thead>
            <tr><th>이름</th><th>아이디</th></tr>
            </thead>
            <tbody>
            <?php foreach($sub_list as $row) { ?>
                <tr>
                    <td><?php echo $row->staff_name; ?></td>
                    <td><?php echo $row->username; ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p>서브 계정으로 로그인 중입니다.</p>
    <?php } ?>
</div>
