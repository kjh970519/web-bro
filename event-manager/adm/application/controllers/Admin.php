<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->library('session');
        $this->load->helper(array('url','form','cookie'));

        // Admin_model과 Event_model 로드 유지
        $this->load->model('Admin_model', 'admin');
        $this->load->model('Event_model', 'event');

        // 자동 로그인 처리 (기존 로직 유지)
        if(!$this->session->userdata('admin_logged_in')) {
            $token = get_cookie('remember_token');
            if($token) {
                $user = $this->admin->get_user_by_token($token);
                if($user) {
                    $this->session->set_userdata(array(
                        'admin_logged_in' => true,
                        'admin_id' => $user->id,
                        'company_id' => $user->company_id,
                        'plan_id' => $user->plan_id,
                        'plan_name' => $user->plan_name,
                        'username' => $user->username,
                        'staff_name' => $user->staff_name,
                    ));
                }
            }
        }
    }

    public function login() {
        if ($this->input->post()) {

            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $remember = $this->input->post('remember');

            $user = $this->admin->get_user($username);

            if ($user) {

                // 이메일 미인증 계정 로그인 차단
                if ($user->is_verified == 0) {
                    $this->session->set_flashdata('error', '이메일 인증 후 로그인할 수 있습니다.');
                    redirect('/login');
                    return;
                }

                if (password_verify($password, $user->password)) {

                    $this->session->set_userdata(array(
                        'admin_logged_in' => true,
                        'admin_id' => $user->id,
                        'company_id' => $user->company_id,
                        'plan_id' => $user->plan_id,
                        'plan_name' => $user->plan_name,
                        'username' => $user->username,
                        'staff_name' => $user->staff_name,
                    ));

                    if($remember) {
                        $token = bin2hex(random_bytes(32));
                        $this->admin->update_token($user->id, $token);
                        set_cookie('remember_token', $token, 60*60*24*30);
                    }

                    redirect('/');
                    return; // 로그인 성공 후 리턴
                }
            }

            $this->session->set_flashdata('error','로그인 실패');
            redirect('/login');

        } else {
            if ($this->session->userdata('admin_logged_in') === true) {
                redirect('/');
            }
            else {
                $this->load->view('admin/login');
            }
        }
    }

    public function logout() {
        $user_id = $this->session->userdata('admin_id');
        if($user_id) {
            $this->admin->update_token($user_id, null);
        }
        delete_cookie('remember_token');
        $this->session->sess_destroy();
        redirect('/login');
    }

    public function register() {
        if ($this->session->userdata('admin_logged_in') === true) {
            redirect('/');
        }
        $this->load->view('admin/register');
    }

    public function register_do() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $staff_name = $this->input->post('staff_name');
        $email = $this->input->post('email');

        // 아이디 중복 체크 추가
        if ($this->admin->is_username_exist($username)) {
            $this->session->set_flashdata('error', '이미 사용 중인 아이디입니다.');
            redirect('/register');
            return;
        }

        // 이메일 중복 체크 추가 (선택 사항)
        if ($this->admin->is_email_exist($email)) {
            $this->session->set_flashdata('error', '이미 등록된 이메일 주소입니다.');
            redirect('/register');
            return;
        }

        $token = md5(uniqid().time());

        $data = array(
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'staff_name' => $staff_name,
            'email' => $email,
            'email_token' => $token,
            'is_verified' => 0
        );

        $this->admin->create_company($data);

        $verify_link = base_url('verify/'.$token);

        // 이메일 전송
        $this->load->library('email');
        $this->email->from(getenv('SMTP_USER') ?: 'noreply@web-bro.com', 'WinPlug');
        $this->email->to($email);
        $this->email->subject('[WinPlug] 회원가입 이메일 인증');

        $email_body = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
</head>
<body style='margin:0;padding:0;background-color:#f4f4f5;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif;'>
    <table width='100%' cellpadding='0' cellspacing='0' style='background-color:#f4f4f5;padding:40px 20px;'>
        <tr>
            <td align='center'>
                <table width='100%' style='max-width:480px;background:#ffffff;border-radius:16px;box-shadow:0 4px 6px rgba(0,0,0,0.05);'>
                    <!-- Header -->
                    <tr>
                        <td style='padding:40px 40px 30px;text-align:center;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:16px 16px 0 0;'>
                            <h1 style='margin:0;color:#ffffff;font-size:28px;font-weight:700;'>WinPlug</h1>
                            <p style='margin:10px 0 0;color:rgba(255,255,255,0.9);font-size:14px;'>이벤트 마케팅 플랫폼</p>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style='padding:40px;'>
                            <h2 style='margin:0 0 16px;color:#1f2937;font-size:22px;font-weight:700;text-align:center;'>회원가입을 환영합니다!</h2>
                            <p style='margin:0 0 30px;color:#6b7280;font-size:15px;line-height:1.6;text-align:center;'>
                                {$staff_name}님, WinPlug에 가입해 주셔서 감사합니다.<br>
                                아래 버튼을 클릭하여 이메일 인증을 완료해주세요.
                            </p>

                            <!-- CTA Button -->
                            <table width='100%' cellpadding='0' cellspacing='0'>
                                <tr>
                                    <td align='center' style='padding:10px 0 30px;'>
                                        <a href='{$verify_link}' style='display:inline-block;padding:16px 40px;background:linear-gradient(135deg,#6366f1,#4f46e5);color:#ffffff;text-decoration:none;border-radius:12px;font-weight:600;font-size:16px;box-shadow:0 4px 14px rgba(99,102,241,0.4);'>
                                            이메일 인증하기
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style='margin:0 0 20px;color:#9ca3af;font-size:13px;text-align:center;'>
                                버튼이 작동하지 않으면 아래 링크를 복사하세요:
                            </p>
                            <p style='margin:0;padding:12px;background:#f4f4f5;border-radius:8px;word-break:break-all;color:#6366f1;font-size:12px;text-align:center;'>
                                {$verify_link}
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style='padding:30px 40px;background:#f9fafb;border-radius:0 0 16px 16px;border-top:1px solid #e5e7eb;'>
                            <p style='margin:0;color:#9ca3af;font-size:12px;text-align:center;line-height:1.5;'>
                                본 메일은 발신 전용입니다.<br>
                                © 2025 WinPlug. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>";

        $this->email->message($email_body);

        if(!$this->email->send()) {
            log_message('error', '메일 전송 실패: '.$this->email->print_debugger());
        }

        redirect('/register_wait');
    }

    public function register_wait() {
        // 뷰 파일이 존재하는지 확인합니다.
        $this->load->view('admin/register_wait');
    }


    public function verify($token) {
        $user = $this->admin->get_user_by_email_token($token);

        if(!$user) {
            echo "잘못된 인증 요청입니다.";
            return;
        }

        $this->admin->verify_user($user->id);

        // 인증 완료 페이지로 이동
        $this->load->view('admin/verify_complete');
    }


    public function add_sub_account() {
        if ($this->session->userdata('admin_logged_in') != true) redirect('/login');

        $company_id = $this->session->userdata('admin_id');

        // 마스터 계정만 서브 계정 리스트를 볼 수 있도록 합니다.
        if ($this->session->userdata('company_id') === null) {
            $sub_list = $this->admin->list_sub_accounts($company_id);
        } else {
            $sub_list = array();
        }

        // `add_sub` 뷰에서는 서브 계정 리스트와 입력 폼을 함께 보여줄 수 있습니다.
        $this->view('admin/add_sub', array('sub_list'=>$sub_list));
    }

    /**
     * 서브 계정 등록 처리 (아이디 중복 및 이메일 입력 추가)
     */
    public function add_sub_account_do() {

        // 마스터 계정 (company_id가 null인 경우)만 서브 계정 생성이 가능하도록 제한
        if ($this->session->userdata('company_id') !== null) {
            $this->session->set_flashdata('error', '서브 계정은 추가 담당자를 등록할 수 없습니다.');
            redirect('/');
            return;
        }

        $company_id = $this->session->userdata('admin_id');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $staff_name = $this->input->post('staff_name');
        $email = $this->input->post('email'); // 💡 이메일 입력 추가

        // 💡 아이디 중복 체크
        if ($this->admin->is_username_exist($username)) {
            $this->session->set_flashdata('error', '이미 사용 중인 아이디입니다.');
            redirect('/add_sub_account'); // 에러 메시지와 함께 폼으로 복귀
            return;
        }

        // 💡 이메일 중복 체크 (선택 사항)
        if ($this->admin->is_email_exist($email)) {
            $this->session->set_flashdata('error', '이미 등록된 이메일 주소입니다.');
            redirect('/add_sub_account');
            return;
        }

        // 비밀번호 해싱은 입력값이 있는지 확인 후 진행하는 것이 좋습니다.
        if (empty($password)) {
            $this->session->set_flashdata('error', '비밀번호를 입력해야 합니다.');
            redirect('/add_sub_account');
            return;
        }
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);


        $this->admin->create_user(array(
            'company_id' => $company_id, // 마스터 계정의 ID가 company_id로 설정됩니다.
            'username' => $username,
            'password' => $hashed_password,
            'staff_name' => $staff_name,
            'plan_id' => $this->session->userdata('plan_id'),
            'plan_name' => $this->session->userdata('plan_name'),
            'email' => $email, // 💡 이메일 추가
            'is_verified' => 1 // 서브 계정은 즉시 인증 완료 처리
        ));

        $this->session->set_flashdata('success', '담당자 계정이 성공적으로 추가되었습니다.');
        redirect('/account'); // 또는 `/add_sub_account`
    }

    public function account() {
        if ($this->session->userdata('admin_logged_in') != true) redirect('/login');

        $user_id = $this->session->userdata('admin_id');
        $company_id = $this->session->userdata('company_id');

        $data = [];
        $data['master_list'] = [];
        $data['sub_list'] = [];
        $data['plan_list'] = []; // 플랜 리스트 추가

        // company_id가 null인 경우 (마스터 계정)
        if ($company_id === null) {
            // 1. 서브 계정 목록 (기존 로직 유지)
            $data['sub_list'] = $this->admin->list_sub_accounts($user_id);

            // 2. 🔑 플랜 변경 대상: 슈퍼 관리자(ID 1)를 제외한 마스터 계정 목록 조회
            $data['master_list'] = $this->admin->list_master_accounts();

            // 3. 🔑 전체 플랜 목록 조회
            $data['plan_list'] = $this->admin->list_all_plans();

        } else {
            // company_id가 null이 아닌 경우 (서브 계정)
            $data['sub_list'] = array();
            $data['master_list'] = array();
            $data['plan_list'] = array();
        }

        $this->view('admin/account_list', $data); // 뷰에 $data 전달
    }

    /**
     * 서브 계정 삭제 처리
     * @param int $user_id 삭제할 서브 계정의 ID
     */
    public function delete_sub_account($user_id) {
        // 1. 로그인 및 권한 확인 (마스터 계정만 삭제 가능)
        if ($this->session->userdata('admin_logged_in') != true || $this->session->userdata('company_id') !== null) {
            $this->session->set_flashdata('error', '권한이 없습니다.');
            redirect('/account');
            return;
        }

        $master_id = $this->session->userdata('admin_id');

        // 2. 삭제 대상 사용자 정보 확인 (실제로 마스터 계정의 서브 계정인지 확인)
        $sub_account = $this->admin->get_user_by_id($user_id);

        if (!$sub_account) {
            $this->session->set_flashdata('error', '존재하지 않는 사용자입니다.');
            redirect('/account');
            return;
        }

        // 3. 서브 계정이 현재 마스터 계정에게 종속되어 있는지 확인
        if ($sub_account->company_id == $master_id && $sub_account->id != $master_id) {
            // 4. 삭제 실행
            $this->admin->delete_user($user_id);
            $this->session->set_flashdata('success', $sub_account->staff_name . ' 담당자를 삭제했습니다.');
        } else {
            $this->session->set_flashdata('error', '삭제할 권한이 없거나 잘못된 대상입니다.');
        }

        redirect('/account');
    }

    /**
     * 💡 신규 함수: 특정 관리자(혹은 마스터 계정)의 플랜을 수동으로 업그레이드합니다.
     * (tbl_admin_user의 plan_id, plan_name 업데이트)
     */
    public function upgrade_plan_ajax() {

        // 1. 관리자 로그인 확인
        if (!$this->session->userdata('admin_logged_in')) {
            $this->output
                ->set_status_header(403)
                ->set_output(json_encode(['success' => FALSE, 'message' => '로그인이 필요합니다.']));
            return;
        }

        $target_admin_id = (int)$this->input->post('target_admin_id');
        $new_plan_id = (int)$this->input->post('new_plan_id');
        $new_plan_name = $this->input->post('new_plan_name');

        // 만료 기간(개월 수)만 받아서 모델로 전달 ('0' 또는 빈 문자열이 올 수 있음)
        $new_expiry_months = (int)$this->input->post('new_expiry_months') ?: null;

        $executor_id = $this->session->userdata('admin_id');

        // 2. 필수 입력값 및 대상 ID 확인
        if (!$target_admin_id || !$new_plan_id || !$new_plan_name) {
            $this->output
                ->set_status_header(400)
                ->set_output(json_encode(['success' => FALSE, 'message' => '필수 값이 누락되었습니다. (target_admin_id, new_plan_id, new_plan_name)']));
            return;
        }

        // 3. 권한 확인 (마스터 계정(company_id = NULL)만 플랜 업데이트 권한을 가진다고 가정)
        if ($this->session->userdata('company_id') !== NULL) {
            $this->output
                ->set_status_header(403)
                ->set_output(json_encode(['success' => FALSE, 'message' => '플랜 업데이트 권한이 없습니다.']));
            return;
        }

        // 4. 플랜 업데이트 로직 호출 (Admin_model 사용)
        $result = $this->admin->update_admin_plan($target_admin_id, $new_plan_id, $new_plan_name, $executor_id, $new_expiry_months);

        if ($result['success']) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => TRUE, 'message' => $result['message']]));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(500)
                ->set_output(json_encode(['success' => FALSE, 'message' => '플랜 업그레이드 실패: ' . $result['message']]));
        }
    }


    // `list` 및 `stat` 메소드는 Event_model을 사용하는 기존 로직 유지
    public function list() {
        $data = [];

        $admin_id   = $this->session->userdata('admin_id');
        $company_id = $this->session->userdata('company_id');
        // Event_model 호출 유지
        $data['events'] = $this->event->get_events($admin_id, $company_id);

        $data['prize_summaries'] = [];
        $data['today_issue_counts'] = [];

        foreach ($data['events'] as $index => $event) {
            $event_key = $event['event_key'];

            // Event_model 호출 유지
            $prizes = $this->event->get_prize_summary($event_key);
            $today_counts = $this->event->get_today_issued_count($event_key);

            $total_weight = 0;
            foreach ($prizes as $prize) {
                $total_weight += $prize['percent'];
            }

            // 실제 확률 및 재고 계산 로직
            foreach ($prizes as &$prize) {
                $item_idx = $prize['item_idx'];
                $total_cnt = (int)$prize['total_item_cnt'];
                $issue_cnt = (int)$prize['total_issue_cnt'];
                $daily_limit = (int)$prize['daily_limit_cnt'];
                $today_issued = (int)($today_counts[$item_idx] ?? 0);

                if ($total_weight > 0) {
                    $prize['actual_percent'] = ($prize['percent'] / $total_weight) * 100;
                } else {
                    $prize['actual_percent'] = 0;
                }

                if ($total_cnt == -1) {
                    $prize['calculated_remaining_cnt'] = -1;
                } else {
                    $remaining = $total_cnt - $issue_cnt;
                    $prize['calculated_remaining_cnt'] = max(0, $remaining);
                }

                if ($daily_limit == -1) {
                    $prize['daily_remaining_cnt'] = -1;
                } else {
                    $daily_remaining = $daily_limit - $today_issued;
                    $prize['daily_remaining_cnt'] = max(0, $daily_remaining);
                }

                $prize['today_issued_cnt'] = $today_issued;
            }
            unset($prize);

            $data['prize_summaries'][$event_key] = $prizes;
            $data['today_issue_counts'][$event_key] = $today_counts;
        }

        $this->view('event/list', $data);
    }

    /**
     * 이벤트 통계 페이지를 표시하고 월별 데이터를 처리합니다.
     */
    public function stat($event_key = null) {
        if (!$event_key) {
            $this->view('/errors/html/error_403');
            return;
        }
        if (!isset($this->data['event_key_list']) || !in_array($event_key, $this->data['event_key_list'])) {
            $this->view('/errors/html/error_403');
            return;
        }

        $event = $this->db->get_where('tbl_event', array('event_key'=>$event_key))->row_array();
        if (!$event) {
            show_404();
            return;
        }

        $selected_month = $this->input->get('month') ?: date('Y-m');

        $data = [];
        $data['event'] = $event;
        $data['event_key'] = $event_key;
        $data['selected_month'] = $selected_month;

        // Event_model 호출 유지
        $data['kpi_summary'] = $this->event->get_kpi_summary($event_key);
        $data['daily_stats'] = $this->event->get_daily_stats_by_month($event_key, $selected_month);
        $data['failed_callbacks'] = $this->event->get_recent_failed_callbacks($event_key, 50);
        $data['prize_stats'] = $this->event->get_prize_issue_stats($event_key);

        // 월 선택을 위한 년월 리스트 생성
        $start_ts = strtotime($event['start_time']);
        $end_ts = time();
        $data['available_months'] = [];

        while ($start_ts <= $end_ts) {
            $data['available_months'][date('Y-m', $start_ts)] = date('Y년 m월', $start_ts);
            $start_ts = strtotime('+1 month', $start_ts);
        }

        $this->view('event/stat', $data);
    }

    // 당첨 상세 내역을 AJAX로 처리하고 JSON으로 반환
    public function get_result_details_ajax() {
        $event_key = $this->input->get('event_key');
        $page = (int)$this->input->get('page') ?: 1;
        $limit = 50;

        if (!isset($this->data['event_key_list']) || !in_array($event_key, $this->data['event_key_list'])) {
            $this->output->set_status_header('403');
            echo json_encode(['error' => '권한이 없습니다.']);
            return;
        }

        $total_count = $this->event->count_prize_result_details($event_key);
        $offset = ($page - 1) * $limit;
        $results = $this->event->get_prize_result_details($event_key, $limit, $offset);

        $response = [
            'total_count' => $total_count,
            'current_page' => $page,
            'total_pages' => ceil($total_count / $limit),
            'limit' => $limit,
            'data' => $results
        ];

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    // 모든 콜백 실패 내역을 AJAX로 조회
    public function get_failed_callbacks_ajax() {
        $event_key = $this->input->get('event_key');
        $page = (int)$this->input->get('page');
        $limit = 20;
        $offset = ($page - 1) * $limit;

        if (!$event_key) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode(['error' => 'event_key is required']));
            return;
        }

        $total_count = $this->event->count_all_failed_callbacks($event_key);
        $data = $this->event->get_all_failed_callbacks($event_key, $limit, $offset);

        $response = [
            'data' => $data,
            'total_count' => $total_count,
            'current_page' => $page,
            'total_pages' => ceil($total_count / $limit)
        ];

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    // 특정 실패 콜백을 재시도합니다. (AJAX POST - Redis 큐에 재전송)
    public function retry_callback_ajax() {
        if (!$this->session->userdata('admin_logged_in')) {
            $this->output
                ->set_status_header(403)
                ->set_output(json_encode(['success' => FALSE, 'message' => 'Invalid request or not logged in']));
            return;
        }

        $log_id = $this->input->post('log_id');

        if (!$log_id) {
            $this->output
                ->set_status_header(400)
                ->set_output(json_encode(['success' => FALSE, 'message' => 'log_id is missing']));
            return;
        }

        $result = $this->event->process_callback_retry($log_id);

        if ($result['success']) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => TRUE, 'message' => $result['message']]));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => FALSE, 'message' => '콜백 재시도 실패: ' . $result['message']]));
        }
    }
}