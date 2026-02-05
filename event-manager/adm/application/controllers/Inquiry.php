<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// MY_Controller를 상속받습니다.
class Inquiry extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('inquiry_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('session'); // Flashdata 사용을 위해 세션 라이브러리를 로드합니다.
    }

    /**
     * 최고 관리자인지 확인하는 함수 (ID=1 가정).
     * @return bool
     */
    private function is_admin_id_one()
    {
        if ($this->session->userdata('admin_id') == 1) return true;
        return false;
    }

    /**
     * 로그인된 유저 ID를 가져오는 함수.
     * @return int|null
     */
    private function get_current_user_id()
    {
        // 실제 환경에서는 $this->session->userdata('user_id') 등으로 가져와야 합니다.
        // 현재는 테스트용으로 임시 ID를 사용합니다.
        // 관리자가 아닐 경우에만 유저 ID를 반환 (테스트 편의를 위해)
        if ($this->is_admin_id_one()) {
            return null;
        }
        // 테스트용 고객 ID: 101
        return $this->session->userdata('admin_id') ?: 101;
    }

    // =========================================================================
    // 통합 목록 및 상세 기능
    // =========================================================================

    // 통합 목록 페이지 (관리자: 전체, 고객: 본인 글만)
    public function index()
    {
        $is_admin = $this->is_admin_id_one();
        $user_id = $this->get_current_user_id();

        if ($is_admin) {
            // 관리자: 전체 문의 조회
            $data['inquiries'] = $this->inquiry_model->get_inquiries();
            $this->view('inquiry/list', $data); // 관리자용 list 뷰 (전체 목록)
        } else {
            // 고객: 본인 문의만 조회 (로그인 체크 필요)
            if (!$user_id) {
                $this->session->set_flashdata('error', '로그인이 필요합니다.');
                redirect('login');
                return;
            }
            $data['inquiries'] = $this->inquiry_model->get_inquiries($user_id);
            $data['user_id'] = $user_id;
            $this->view('inquiry/my_list', $data); // 고객용 my_list 뷰 (본인 목록)
        }
    }

    // 문의 상세 및 대화 페이지 (고객/관리자 공통)
    public function detail($inquiry_id)
    {
        $is_admin = $this->is_admin_id_one();
        $user_id = $this->get_current_user_id();

        $result = $this->inquiry_model->get_inquiry_with_chats($inquiry_id);

        if (empty($result['inquiry'])) {
            show_404();
        }

        // [보안 체크] 고객인 경우, 자신이 작성한 문의만 볼 수 있도록 확인
        if (!$is_admin && $result['inquiry']['user_id'] != $user_id) {
            $this->view('/errors/html/error_403');
            return;
        }

        $data['inquiry'] = $result['inquiry'];
        $data['chats'] = $result['chats'];
        $data['is_admin'] = $is_admin;
        $data['current_user_id'] = $user_id;

        // 상세 페이지 뷰는 하나로 통일하고 is_admin 값으로 폼 유무를 결정합니다.
        $this->view('inquiry/detail', $data);
    }

    // =========================================================================
    // 등록 및 대화 추가 기능
    // =========================================================================

    // 고객 문의 등록 폼 보기
    public function write()
    {
        $this->view('inquiry/write');
    }

    // 고객 문의 최초 등록 처리
    public function submit()
    {
        $user_id = $this->get_current_user_id();

        if (!$user_id) {
            $this->session->set_flashdata('error', '로그인이 필요합니다.');
            redirect('login');
            return;
        }

        $title = $this->input->post('title');
        $content = $this->input->post('content');

        if (empty($title) || empty($content)) {
            $this->session->set_flashdata('error', '제목과 내용을 모두 입력해 주세요.');
            redirect('inquiry/write');
        }

        if ($this->inquiry_model->create_inquiry($title, $content, $user_id)) {
            $this->session->set_flashdata('success', '문의가 성공적으로 접수되었습니다. 답변을 기다려주세요.');
            redirect('inquiry'); // 통합된 목록 페이지로 리다이렉트
        } else {
            $this->session->set_flashdata('error', '문의 접수 중 오류가 발생했습니다. 다시 시도해 주세요.');
            redirect('inquiry/write');
        }
    }

    // 대화형 답변/메시지 저장 처리 (고객/관리자 공통)
    public function save_chat($inquiry_id)
    {
        $is_admin = $this->is_admin_id_one();
        $user_id = $this->get_current_user_id();
        $chat_content = $this->input->post('chat_content');

        if (empty($chat_content)) {
            $this->session->set_flashdata('error', '내용을 입력해 주세요.');
            redirect('inquiry/detail/' . $inquiry_id);
            return;
        }

        if ($is_admin) {
            $sender_type = 'admin';
            $sender_id = 1; // 관리자 ID = 1 가정
        } else {
            // 고객인 경우 로그인 체크 및 본인 ID 사용
            if (!$user_id) {
                $this->session->set_flashdata('error', '로그인이 필요합니다.');
                redirect('login');
                return;
            }
            $sender_type = 'user';
            $sender_id = $user_id;

            // 보안: 해당 문의의 소유자가 맞는지 확인하는 로직 추가 필요 (생략)
        }

        if ($this->inquiry_model->save_chat_reply($inquiry_id, $chat_content, $sender_type, $sender_id)) {
            $this->session->set_flashdata('success', '메시지가 전송되었습니다.');
        } else {
            $this->session->set_flashdata('error', '메시지 전송 중 오류가 발생했습니다.');
        }

        redirect('inquiry/detail/' . $inquiry_id);
    }
}