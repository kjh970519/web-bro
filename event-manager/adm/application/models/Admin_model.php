<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->driver('cache', array('adapter' => 'redis', 'backup' => 'file'));
    }

    public function get_user($username) {
        $this->db->where('username', $username);
        return $this->db->get('tbl_admin_user')->row();
    }

    public function update_token($user_id, $token) {
        $this->db->where('id', $user_id);
        $this->db->update('tbl_admin_user', array('remember_token' => $token));
    }

    public function get_user_by_token($token) {
        $this->db->where('remember_token', $token);
        return $this->db->get('tbl_admin_user')->row();
    }

    public function is_username_exist($username) {
        $this->db->where('username', $username);
        return $this->db->count_all_results('tbl_admin_user') > 0;
    }

    public function is_email_exist($email) {
        $this->db->where('email', $email);
        return $this->db->count_all_results('tbl_admin_user') > 0;
    }

    public function create_company($data) {
        // 회사 계정 (마스터 계정) 생성
        $this->db->insert('tbl_admin_user', $data);
        return $this->db->insert_id();
    }

    public function get_user_by_email_token($token) {
        $this->db->where('email_token', $token);
        return $this->db->get('tbl_admin_user')->row();
    }

    public function verify_user($user_id) {
        $this->db->where('id', $user_id);
        $this->db->update('tbl_admin_user', array('is_verified' => 1, 'email_token' => null));
    }

    public function create_user($data) {
        // 서브 계정 생성
        $this->db->insert('tbl_admin_user', $data);
        return $this->db->insert_id();
    }

    public function list_sub_accounts($master_id) {
        // 마스터 계정의 서브 계정 목록
        $this->db->where('company_id', $master_id);
        return $this->db->get('tbl_admin_user')->result();
    }

    public function get_user_by_id($user_id) {
        $this->db->where('id', $user_id);
        return $this->db->get('tbl_admin_user')->row();
    }

    public function delete_user($user_id) {
        $this->db->where('id', $user_id);
        $this->db->delete('tbl_admin_user');
    }

    // =========================================================================
    // 🔑 신규 함수: 플랜/계정 관리 영역
    // =========================================================================

    /**
     * 슈퍼 관리자(ID 1)를 제외한 마스터 계정 목록을 조회합니다.
     */
    public function list_master_accounts() {
        $this->db->where('company_id IS NULL');
        $this->db->where('id !=', 1); // ID 1 제외
        return $this->db->get('tbl_admin_user')->result();
    }

    /**
     * 모든 플랜 목록을 조회합니다.
     */
    public function list_all_plans() {
        // tbl_admin_plan 테이블이 있다고 가정
        return $this->db->get('tbl_admin_plan')->result();
    }

    /**
     * 특정 관리자 계정의 플랜 정보 (plan_id, plan_name)를 업데이트합니다.
     */
    public function update_admin_plan($admin_id, $new_plan_id, $new_plan_name, $executor_id, $new_expiry_months = null) {

        // 1. 현재 플랜 정보 조회 (plan_expiry_at 포함 조회)
        $current_user = $this->db->select('plan_id, plan_name, plan_expiry_at')
            ->get_where('tbl_admin_user', ['id' => $admin_id])
            ->row_array();

        if (!$current_user) {
            return ['success' => FALSE, 'message' => '대상 관리자 계정(마스터)을 찾을 수 없습니다.'];
        }

        $current_plan_id = (int)$current_user['plan_id'];
        $new_plan_id = (int)$new_plan_id;

        // 2. 만료일 계산 로직
        $new_expiry_at = null;
        $is_plan_changed = ($current_plan_id !== $new_plan_id);

        if ($new_expiry_months && is_numeric($new_expiry_months) && $new_expiry_months > 0) {

            $base_time = time();

            // 만료일이 설정되어 있고, 플랜 변경이 없으며, 만료일이 아직 남은 경우
            if ($current_user['plan_expiry_at'] !== NULL) {
                $expiry_timestamp = strtotime($current_user['plan_expiry_at']);

                // 플랜 변경이 없고, 기존 만료일이 현재보다 미래일 경우, 남은 만료일로부터 가산
                if (!$is_plan_changed && $expiry_timestamp > $base_time) {
                    $base_time = $expiry_timestamp;
                }
                // 만료되었거나 플랜이 변경된 경우: 현재 시간($base_time)부터 가산
            }

            // N개월 후의 날짜 계산
            $new_expiry_at = date('Y-m-d 23:59:59', strtotime("+$new_expiry_months months", $base_time));
        }

        // 3. 변경 사항이 없는 경우 (플랜 ID 동일, 기간도 가산할 값이 없는 경우)
        if (!$is_plan_changed && $new_expiry_at === null) {
            return ['success' => TRUE, 'message' => "현재 플랜이 이미 '{$new_plan_name}'이며, 연장 기간이 지정되지 않았습니다."];
        }

        // 4. 업데이트할 데이터 설정
        $master_data = [
            'plan_id' => $new_plan_id,
            'plan_name' => $new_plan_name,
        ];

        if ($new_expiry_at !== null) {
            $master_data['plan_expiry_at'] = $new_expiry_at;
        }

        // 5. 플랜 업데이트 실행 (트랜잭션 시작)
        $this->db->trans_start();

        // 5-1. 마스터 계정 본인 업데이트 (plan_expiry_at 포함)
        $this->db->where('id', $admin_id);
        $this->db->update('tbl_admin_user', $master_data);

        // 5-2. 하위 계정 업데이트 (plan_expiry_at 제외)
        $sub_account_data = [
            'plan_id' => $new_plan_id,
            'plan_name' => $new_plan_name,
        ];
        $this->db->where('company_id', $admin_id);
        $this->db->update('tbl_admin_user', $sub_account_data);

        // 6. 로그 기록
        $log_data = [
            'admin_id' => $admin_id,
            'executor_id' => $executor_id,
            'old_plan_id' => $current_user['plan_id'],
            'old_plan_name' => $current_user['plan_name'],
            'new_plan_id' => $new_plan_id,
            'new_plan_name' => $new_plan_name,
            'log_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('tbl_admin_plan_log', $log_data);

        $this->db->trans_complete();

        // 7. 트랜잭션 성공 여부 확인
        if ($this->db->trans_status() === FALSE) {
            return ['success' => FALSE, 'message' => '데이터베이스 트랜잭션 오류 발생. 플랜 업데이트가 롤백되었습니다.'];
        }

        // 8. 캐시 삭제 로직
        $this->_delete_event_cache_by_admin($admin_id);

        // 9. 성공 메시지 반환
        $expiry_msg = $new_expiry_at ? " (만료일: {$new_expiry_at})" : "";

        return [
            'success' => TRUE,
            'message' => "'{$admin_id}' 마스터 계정의 플랜이 '{$new_plan_name}'으로 업데이트/연장되었습니다.{$expiry_msg}"
        ];
    }

    /**
     * 특정 관리자 및 하위 계정 소유의 모든 이벤트 캐시를 삭제합니다.
     */
    private function _delete_event_cache_by_admin($master_admin_id) {
        // 1. 해당 마스터 계정 및 하위 계정 ID 목록 조회
        $sub_ids_result = $this->db->select('id')
            ->where('company_id', $master_admin_id)
            ->get('tbl_admin_user')
            ->result_array();

        $admin_ids = array_column($sub_ids_result, 'id');
        $admin_ids[] = $master_admin_id; // 마스터 계정 본인 ID 추가

        if (empty($admin_ids)) {
            log_message('info', "Admin_id {$master_admin_id}: No accounts found for cache deletion.");
            return;
        }

        // 2. 해당 ID들이 소유한 모든 이벤트 키 조회
        $this->db->select('event_key');
        $this->db->where_in('admin_id', $admin_ids);
        $event_keys_result = $this->db->get('tbl_event')->result_array();

        $event_keys = array_column($event_keys_result, 'event_key');

        if (empty($event_keys)) {
            log_message('info', "Admin_id {$master_admin_id}: No events found for cache deletion.");
            return;
        }

        // 3. 각 이벤트 키에 대해 Redis 캐시 삭제
        $deleted_count = 0;
        foreach ($event_keys as $event_key) {
            $cache_key = 'event_info_' . $event_key;
            if ($this->cache->delete($cache_key)) {
                $deleted_count++;
            }
        }

        log_message('info', "Admin_id {$master_admin_id}: Deleted {$deleted_count} event caches.");
    }
}