<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inquiry_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    // =========================================================================
    // 조회 기능
    // =========================================================================

    /**
     * 접속자 권한에 따라 문의 목록을 가져옵니다.
     * @param int|null $user_id (null이면 관리자, int면 고객)
     * @return array
     */
    public function get_inquiries($user_id = null)
    {
        $this->db->select('*');
        $this->db->from('tbl_inquiries');

        if ($user_id !== null) {
            // 고객일 경우: 본인이 작성한 글만 조회
            $this->db->where('user_id', $user_id);
        }

        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * 특정 문의의 상세 내용과 모든 대화 기록을 가져옵니다. (고객/관리자 공통)
     * @param int $inquiry_id
     * @return array
     */
    public function get_inquiry_with_chats($inquiry_id)
    {
        // 1. 문의 내용 가져오기
        $inquiry = $this->db->get_where('tbl_inquiries', ['id' => $inquiry_id])->row_array();

        // 2. 해당 문의에 연결된 모든 대화 내용 (Chat) 가져오기
        // *가정: chats 테이블에 inquiry_id, sender_id (user_id 또는 admin_id), sender_type ('user' or 'admin'), content, created_at 필드가 있다고 가정*
        $this->db->select('*');
        $this->db->from('tbl_chats');
        $this->db->where('inquiry_id', $inquiry_id);
        $this->db->order_by('created_at', 'ASC'); // 대화는 시간 순서대로 정렬
        $chats = $this->db->get()->result_array();

        return [
            'inquiry' => $inquiry,
            'chats' => $chats
        ];
    }

    // =========================================================================
    // 등록/수정 기능
    // =========================================================================

    /**
     * 고객 문의를 저장합니다.
     * @param string $title
     * @param string $content
     * @param int $user_id
     * @return bool
     */
    public function create_inquiry($title, $content, $user_id)
    {
        $this->db->trans_start();

        // 1. inquiries 테이블에 문의 생성
        $inquiry_data = [
            'user_id' => $user_id,
            'title' => $title,
            'status' => 'pending', // 답변 대기 상태
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('tbl_inquiries', $inquiry_data);
        $inquiry_id = $this->db->insert_id();

        // 2. chats 테이블에 첫 번째 고객 메시지 삽입 (대화의 시작)
        $chat_data = [
            'inquiry_id' => $inquiry_id,
            'sender_type' => 'user',
            'sender_id' => $user_id,
            'content' => $content,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('tbl_chats', $chat_data);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    /**
     * 대화형 답변/메시지를 저장하고 문의 상태를 업데이트합니다.
     * @param int $inquiry_id
     * @param string $content
     * @param string $sender_type 'user' or 'admin'
     * @param int $sender_id
     * @return bool
     */
    public function save_chat_reply($inquiry_id, $content, $sender_type, $sender_id)
    {
        $this->db->trans_start();

        // 1. chats 테이블에 새 대화 기록 삽입
        $chat_data = [
            'inquiry_id' => $inquiry_id,
            'sender_type' => $sender_type,
            'sender_id' => $sender_id,
            'content' => $content,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('tbl_chats', $chat_data);

        // 2. 문의 상태 업데이트 (상태를 'answered' 또는 'pending'으로 설정)
        // - 관리자가 답변하면 'answered'로, 고객이 답장하면 다시 'pending'으로 변경하는 것이 일반적입니다.
        $new_status = ($sender_type === 'admin') ? 'answered' : 'pending';

        $this->db->where('id', $inquiry_id);
        $this->db->update('tbl_inquiries', ['status' => $new_status]);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}