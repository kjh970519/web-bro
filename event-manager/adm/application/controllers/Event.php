<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event extends MY_Controller {

    public function form()
    {
        $event_key = $this->input->get('event_key');

        // 이벤트 타입 데이터 (뷰에서 select 옵션 생성을 위해 필요)
        $data['event_type'] = array(
            'scratch' => '스크래치',
            'roulette' => '룰렛',
            'slot' => '슬롯',
        );

        $data['event'] = null;
        $data['prizes'] = array();
        $data['event_key'] = $event_key;
        $data['admin_list'] = array(); // 초기화

        // -----------------------------------------------------
        // 담당자 정보 가져오는 로직 (회사 ID 기반 필터링)
        // -----------------------------------------------------
        $company_id = $this->session->userdata('company_id');
        $admin_id = $this->session->userdata('admin_id');

        if (empty($company_id)) {
            // Case 2: 최상위 관리자 (company_id가 NULL/비어있음) -> 모든 담당자 목록을 가져옴
            $data['admin_list'] = $this->db->where('company_id', $admin_id)->get('tbl_admin_user')->result_array();
        }
        // -----------------------------------------------------

        if ($event_key) {
            // 권한 체크: 현재 관리자에게 해당 이벤트 키에 대한 접근 권한이 있는지 확인
            if (!in_array($event_key, $this->data['event_key_list'])) {
                // 권한이 없으면 403 에러 페이지 출력
                $this->view('/errors/html/error_403');
                return;
            }

            $data['event']  = $this->db->get_where('tbl_event', array('event_key'=>$event_key))->row_array();
            // 상품 데이터는 item_idx 순서로 가져옴 (새로운 item_name 필드가 포함됩니다)
            $data['prizes'] = $this->db->order_by('item_idx', 'ASC')->get_where('tbl_event_prize', array('event_key'=>$event_key))->result_array();

            // JSON 필드 디코딩 (뷰에서 값을 채우기 위해 필수)
            if ($data['event']) {
                $data['event_key'] = $event_key;

                // resources 디코딩
                $data['event']['resources'] = json_decode($data['event']['resources'] ?? '[]', true);

                // is_check_login 디코딩
                $data['event']['is_check_login'] = json_decode($data['event']['is_check_login'] ?? '[]', true);

                // 시간을 HTML <input type="datetime-local"> 형식 (Y-m-d\TH:i)에 맞게 변환
                if (!empty($data['event']['start_time'])) {
                    $data['event']['start_time'] = date('Y-m-d\TH:i', strtotime($data['event']['start_time']));
                }
                if (!empty($data['event']['end_time'])) {
                    $data['event']['end_time'] = date('Y-m-d\TH:i', strtotime($data['event']['end_time']));
                }
            }
        }

        $this->view('/event/form', $data);
    }

    /**
     * 이벤트 등록/수정 처리
     */
    public function form_do()
    {
        $event_key = $this->input->post('event_key');
        $is_update = !empty($event_key); // $event_key가 존재하면 수정
        $event_type = $this->input->post('event_type');

        // ---------------------------------------------
        // 1) resources 초기화 및 기존 데이터 로드
        // ---------------------------------------------
        $resources = array(
            "size" => array(
                "PC"     => array("width" => ""),
                "MOBILE" => array("width" => "")
            ),
            "images" => array()
        );

        $old = array(); // 기존 이벤트 데이터 저장 변수
        if ($is_update) {
            $old = $this->db->get_where('tbl_event', array('event_key'=>$event_key))->row_array();
            if (!empty($old['resources'])) {
                // 기존 리소스 데이터를 디코딩하여 로드
                $resources = json_decode($old['resources'], true);
            }
        }

        $old_images = $resources['images'] ?? []; // 기존 이미지 경로 저장

        // ---------------------------------------------
        // 2) 사이즈 저장 (PC/MOBILE 및 동적 디바이스)
        // ---------------------------------------------
        $input_size = $this->input->post('size');
        $new_size_map = [];

        // POST된 데이터로 PC/MOBILE 및 동적 디바이스 업데이트/재구성
        foreach ($input_size as $device_key => $device_data) {
            if ($device_key === 'PC' || $device_key === 'MOBILE') {
                $new_size_map[$device_key] = array(
                    "width" => $device_data["width"]
                );
            } else if (!empty($device_data['name']) && !empty($device_data['width'])) {
                // 동적 디바이스는 name 필드를 키로 사용 (input name에서 넘어옴)
                $device_name = $device_data['name'];
                $new_size_map[$device_name] = array(
                    "width" => $device_data['width']
                );
            }
        }
        $resources["size"] = $new_size_map; // 새로운 사이즈 맵으로 resources['size'] 덮어쓰기

        // ---------------------------------------------
        // 3) 로그인 체크 설정 처리 (개선)
        // ---------------------------------------------
        $is_check_login_input = $this->input->post('is_check_login');
        $is_use = $is_check_login_input['is_use'] ?? 'N';

        $is_check_login_data = array(
            'is_use' => $is_use,
        );

        if ($is_use === 'Y') {
            $page_type = $is_check_login_input['page_type'] ?? 'href';

            $is_check_login_data['login_url'] = $is_check_login_input['login_url'] ?? '';
            $is_check_login_data['page_type'] = $page_type;

            // 페이지 이동 방식이 '전환(href)'일 때만 'target'을 저장
            if ($page_type === 'href') {
                $is_check_login_data['target'] = $is_check_login_input['target'] ?? '_blank';
            }
        }


        // ---------------------------------------------
        // 4) 이벤트 기본 데이터 및 admin_id 처리
        // ---------------------------------------------
        $admin_id = $this->input->post('admin_id');

        if (!$is_update && empty($admin_id)) {
            // 신규 등록이면서 admin_id가 넘어오지 않은 경우 세션 값 사용
            $admin_id = $this->session->userdata('admin_id');
        }

        $event_data = array(
            'type'            => $event_type,
            'title'           => $this->input->post('event_name'),
            'event_url'       => $this->input->post('event_url'),
            'daily_reset_cnt' => $this->input->post('daily_reset_cnt'),
            // start_time은 00초, end_time은 59초로 명확히 설정
            'start_time'      => date('Y-m-d H:i:00', strtotime($this->input->post('start_time'))),
            'end_time'        => date('Y-m-d H:i:59', strtotime($this->input->post('end_time'))),
            'allowed_domains' => trim($this->input->post('allowed_domains')),
            'is_check_login'  => json_encode($is_check_login_data, JSON_UNESCAPED_UNICODE),
            'admin_id'        => $admin_id,
            'callback_url'    => $this->input->post('callback_url'),
            'updated_at'      => date('Y-m-d H:i:s') // updated_at 필드를 항상 업데이트
        );

        // ---------------------------------------------
        // 5) 신규 / 수정 및 event_key 확정
        // ---------------------------------------------
        if ($is_update) {
            $this->db->where('event_key', $event_key)->update('tbl_event', $event_data);
        } else {
            $event_data['use_yn']     = 'N';
            $event_data['created_at'] = date('Y-m-d H:i:s');
            // resources 필드는 이미지 처리 후 나중에 업데이트하기 위해 임시로 제외
            unset($event_data['resources']);

            $this->db->insert('tbl_event', $event_data);
            $event_key = $this->db->insert_id(); // 새로 생성된 event_key 사용
        }

        // ---------------------------------------------
        // 6) 이미지 처리 및 resources 업데이트
        // ---------------------------------------------
        $image_base = getenv('IMAGE_BASE_URL') ?: 'http://localhost:8083';
        $base_url   = "{$image_base}/shared_images/{$event_key}/";
        $resource_upload_dir = "/var/www/html/shared_images/{$event_key}/";

        // 업로드 디렉토리 생성
        if (!is_dir($resource_upload_dir)) mkdir($resource_upload_dir, 0777, true);

        // 이미지 처리 (타입별 function 호출)
        switch ($event_type) {
            case "scratch":
                $resources = $this->process_scratch_images($resources, $resource_upload_dir, $base_url, $old_images);
                break;
            case "roulette":
                $resources = $this->process_roulette_images($resources, $resource_upload_dir, $base_url, $old_images);
                break;
            // 기타 타입 추가 예정
        }

        // resources 저장 (업로드된 이미지 경로 포함)
        $this->db->where('event_key', $event_key)
            ->update('tbl_event', array('resources' => json_encode($resources, JSON_UNESCAPED_UNICODE)));

        // ---------------------------------------------
        // 7) 상품 처리 (item_name 추가)
        // ---------------------------------------------
        $prizes = $this->input->post('prizes');
        $old_prizes = array();
        $current_item_idx = array();
        $create_prize_upload_dir = "/var/www/html/shared_images/{$event_key}/prize/";
        if (!is_dir($create_prize_upload_dir)) mkdir($create_prize_upload_dir, 0777, true);

        if ($is_update) {
            $query = $this->db->get_where('tbl_event_prize', array('event_key'=>$event_key));
            foreach ($query->result_array() as $p) {
                $old_prizes[$p['item_idx']] = $p;
            }
        }

        // 상품 데이터 처리 및 저장
        foreach ($prizes as $idx => $v) {
            $item_idx = $v['item_idx'];
            $current_item_idx[] = $item_idx;

            // 기존 이미지 경로 로드
            $image_path = $old_prizes[$item_idx]['image_path'] ?? '';

            // 상품 이미지 업로드 및 기존 파일 삭제를 별도의 헬퍼 함수로 분리
            $image_path = $this->process_prize_image(
                $event_key,
                $idx,
                $image_path,
                $create_prize_upload_dir,
                $base_url . 'prize/'
            );

            $data = array(
                'item_type'       => $v['item_type'],
                'item_content'    => $v['item_content'],
                'item_value'      => $v['item_value'],
                'percent'         => $v['percent'],
                'total_item_cnt'  => $v['total_item_cnt'],
                'daily_limit_cnt' => $v['daily_limit_cnt'],
                'image_path'      => $image_path,
                'updated_at'      => date('Y-m-d H:i:s')
            );

            $total_limit = (int)$v['total_item_cnt'];
            $issued_count = (int)($old_prizes[$item_idx]['total_issue_cnt'] ?? 0); // 신규 등록 시 0으로 처리

            if ($total_limit !== -1) {
                // total_item_cnt가 무제한(-1)이 아닐 경우, 잔여 수량으로 계산
                $remaining_count = $total_limit - $issued_count;

                // 잔여 수량이 0보다 작아지는 경우 (오류 방지 및 재고 0 처리)
                $data['item_cnt'] = max(0, $remaining_count);
            } else {
                // total_item_cnt가 -1 (무제한)일 경우, item_cnt도 동일하게 -1로 설정
                $data['item_cnt'] = $total_limit;
            }

            if (isset($old_prizes[$item_idx])) {
                $this->db->where(array('event_key'=>$event_key, 'item_idx'=>$item_idx))
                    ->update('tbl_event_prize', $data);
            } else {
                // INSERT: 신규 항목 추가
                $data['event_key'] = $event_key;
                $data['item_idx']  = $item_idx;
                $data['created_at'] = date('Y-m-d H:i:s');
                $this->db->insert('tbl_event_prize', $data);
            }
        }

        // ---------------------------------------------
        // 8) 삭제된 상품 처리 및 파일 정리
        // ---------------------------------------------
        if ($is_update) {
            $deleted_idx = array_diff(array_keys($old_prizes), $current_item_idx);
            if (!empty($deleted_idx)) {

                // 삭제된 상품 이미지 파일 제거 로직
                foreach ($deleted_idx as $idx_to_delete) {
                    $deleted_prize = $old_prizes[$idx_to_delete];
                    $image_path_to_delete = $deleted_prize['image_path'];

                    if (!empty($image_path_to_delete) && strpos($image_path_to_delete, $base_url . 'prize/') !== false) {
                        $old_filename = basename($image_path_to_delete);
                        $old_target = "{$create_prize_upload_dir}" . $old_filename;
                        if (file_exists($old_target) && is_file($old_target)) {
                            unlink($old_target); // 파일 시스템에서 삭제
                        }
                    }
                }

                $this->db->where('event_key', $event_key)
                    ->where_in('item_idx', $deleted_idx)
                    ->delete('tbl_event_prize');
            }
        }

        // ---------------------------------------------
        // 9) 💾 Redis 캐시 삭제 (DB 업데이트 완료 후 캐시 무효화)
        // ---------------------------------------------
        // Event_model에서 사용하는 캐시 키: 'event_info_[eventKey]'
        // Cache 드라이버 로드
        $this->load->driver('cache', array('adapter' => 'redis', 'backup' => 'file'));
        $cache_key = 'event_info_' . $event_key;
        $this->cache->delete($cache_key);

        // ---------------------------------------------
        // 10) 완료 후 리다이렉션
        // ---------------------------------------------
        redirect(base_url('list'));
    }


    // -------------------------------------------------
    // ★ 헬퍼 함수: 상품 이미지 업로드 처리 및 기존 파일 삭제
    // -------------------------------------------------
    private function process_prize_image($event_key, $input_index, $current_image_path, $upload_dir, $base_url)
    {
        // 1. 이미지 파일이 POST 되었는지 확인
        if (empty($_FILES['prizes']['name'][$input_index]['image'])) {
            return $current_image_path; // 새 파일이 없으면 기존 경로 유지
        }

        // 2. 기존 파일 삭제
        if (!empty($current_image_path) && strpos($current_image_path, $base_url) !== false) {
            $old_filename = basename($current_image_path);
            $old_target = "{$upload_dir}" . $old_filename;

            if (file_exists($old_target) && is_file($old_target)) {
                unlink($old_target); // 기존 파일 삭제
            }
        }

        // 3. 새 파일 업로드
        // $_FILES['prizes']['name'] 배열 구조가 다를 수 있으므로, 해당 인덱스에서 파일을 가져옵니다.
        $name = $_FILES['prizes']['name'][$input_index]['image'];
        $ext = pathinfo($name, PATHINFO_EXTENSION);
        $tmp  = $_FILES['prizes']['tmp_name'][$input_index]['image'];

        if ($name !== '') {
            $new_filename = uuid() . "." . $ext;
            $target = "{$upload_dir}" . $new_filename;

            if (move_uploaded_file($tmp, $target)) {
                // 새 URL 반환
                return $base_url . $new_filename;
            }
        }

        return $current_image_path; // 업로드 실패 시 기존 경로 유지
    }

    // -------------------------------------------------
    // ★ 스크래치 이미지 처리 함수 (업로드 및 기본 파일에 UUID 적용)
    // -------------------------------------------------
    private function process_scratch_images($resources, $upload_dir, $base_url, $old_images)
    {
        $default_src_dir = "/var/www/html/shared_images/sample_images/scratch/";

        $default_images = array(
            "cover-img"            => "default_001.png",
            "prize-background-img" => "default_002.png",
            "boom-background-img"  => "default_003.png"
        );

        // 업로드 처리 로직
        if (!empty($_FILES['images'])) {
            foreach ($_FILES['images']['name'] as $key => $filename) {

                if ($filename === "") continue;

                $tmp  = $_FILES['images']['tmp_name'][$key];

                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $new_filename = uuid() . "." . $ext;
                $target = $upload_dir . $new_filename;

                // 기존 파일 삭제 로직: 새 파일 업로드 전에 기존 파일을 삭제
                if (isset($old_images[$key]) && strpos($old_images[$key], $base_url) !== false) {
                    $old_filename = basename($old_images[$key]);
                    $old_target = $upload_dir . $old_filename;

                    // 기본 이미지 파일이 아닌 경우에만 삭제 (default_00X.png와 파일명이 일치하는지 확인)
                    if (file_exists($old_target) && is_file($old_target) && !in_array($old_filename, $default_images)) {
                        unlink($old_target);
                    }
                }

                move_uploaded_file($tmp, $target);
                $resources["images"][$key] = $base_url . $new_filename;
            }
        }

        // 기본 이미지 복사 로직 (UUID 적용)
        foreach ($default_images as $key => $file_name) {

            // 해당 키에 이미 URL이 설정되어 있고, 그 URL이 기본 이미지 URL이 아닌 경우 스킵 (사용자 지정 이미지 사용 중)
            if (isset($resources["images"][$key]) && $resources["images"][$key] !== "" && strpos($resources["images"][$key], $base_url . basename($file_name)) === false) {
                continue;
            }

            $src = $default_src_dir . $file_name;

            // 이미지를 UUID로 복사
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $new_filename = uuid() . "." . $ext;
            $dst = $upload_dir . $new_filename;

            // 기존에 URL이 없거나 기본 이미지 URL을 사용하고 있는 경우
            if (file_exists($src)) {
                // 신규 등록이거나, 이전 UUID 파일이 없는 경우 복사
                if (!isset($old_images[$key]) || !file_exists($upload_dir . basename($old_images[$key]))) {
                    if (copy($src, $dst)) {
                        $resources["images"][$key] = $base_url . $new_filename;
                    }
                }
                // 기존 UUID 파일이 있다면 해당 경로를 다시 사용
                elseif (!empty($old_images[$key])) {
                    $resources["images"][$key] = $old_images[$key];
                }
            }
        }

        return $resources;
    }

    // -------------------------------------------------
    // ★ 룰렛 이미지 처리 함수 (업로드 및 기본 파일에 UUID 적용)
    // -------------------------------------------------
    private function process_roulette_images($resources, $upload_dir, $base_url, $old_images)
    {
        $default_src_dir = "/var/www/html/shared_images/sample_images/roulette/";

        $default_images = array(
            "frame-img"   => "default_001.png",
            "board-img"   => "default_002.png",
            "pin-img"     => "default_003.png"
        );

        if (!is_dir($default_src_dir)) return $resources;

        // 업로드 처리 로직
        if (!empty($_FILES['images'])) {
            foreach ($_FILES['images']['name'] as $key => $filename) {

                if ($filename === "") continue;

                $tmp  = $_FILES['images']['tmp_name'][$key];

                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $new_filename = uuid() . "." . $ext;
                $target = $upload_dir . $new_filename;

                // 기존 파일 삭제 로직: 새 파일 업로드 전에 기존 파일을 삭제
                if (isset($old_images[$key]) && strpos($old_images[$key], $base_url) !== false) {
                    $old_filename = basename($old_images[$key]);
                    $old_target = $upload_dir . $old_filename;

                    // 기본 이미지 파일이 아닌 경우에만 삭제
                    if (file_exists($old_target) && is_file($old_target) && !in_array($old_filename, $default_images)) {
                        unlink($old_target);
                    }
                }

                move_uploaded_file($tmp, $target);
                $resources["images"][$key] = $base_url . $new_filename;
            }
        }

        // 기본 이미지 복사 로직 (UUID 적용)
        foreach ($default_images as $key => $file_name) {

            // 해당 키에 이미 URL이 설정되어 있고, 그 URL이 기본 이미지 URL이 아닌 경우 스킵 (사용자 지정 이미지 사용 중)
            if (isset($resources["images"][$key]) && $resources["images"][$key] !== "" && strpos($resources["images"][$key], $base_url . basename($file_name)) === false) {
                continue;
            }

            $src = $default_src_dir . $file_name;

            // 이미지를 UUID로 복사
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $new_filename = uuid() . "." . $ext;
            $dst = $upload_dir . $new_filename;

            // 기존에 URL이 없거나 기본 이미지 URL을 사용하고 있는 경우
            if (file_exists($src)) {
                // 신규 등록이거나, 이전 UUID 파일이 없는 경우 복사
                if (!isset($old_images[$key]) || !file_exists($upload_dir . basename($old_images[$key]))) {
                    if (copy($src, $dst)) {
                        $resources["images"][$key] = $base_url . $new_filename;
                    }
                }
                // 기존 UUID 파일이 있다면 해당 경로를 다시 사용
                elseif (!empty($old_images[$key])) {
                    $resources["images"][$key] = $old_images[$key];
                }
            }
        }

        return $resources;
    }

    // =======================================================
    // 1. [AJAX] 사용 유무 토글 액션
    // =======================================================
    public function toggle_use_yn()
    {
        $event_key = $this->input->post('event_key');
        $use_yn    = $this->input->post('use_yn'); // 'Y' 또는 'N'

        header('Content-Type: application/json');

        if (!$event_key || !in_array($use_yn, ['Y', 'N'])) {
            echo json_encode(array('success' => false, 'message' => '유효하지 않은 파라미터입니다.'));
            return;
        }

        $result = $this->db->where('event_key', $event_key)
            ->update('tbl_event', array('use_yn' => $use_yn));

        // 💾 Redis 캐시 삭제
        $this->load->driver('cache', array('adapter' => 'redis', 'backup' => 'file'));
        $cache_key = 'event_info_' . $event_key;
        $this->cache->delete($cache_key);

        if ($result) {
            echo json_encode(array('success' => true, 'message' => '상태 변경 성공'));
        } else {
            echo json_encode(array('success' => false, 'message' => 'DB 업데이트 실패'));
        }
    }

    // =======================================================
    // 2. 이벤트 삭제 액션
    // =======================================================
    public function delete_event()
    {
        // GET 요청으로 event_key를 받는다고 가정
        $event_key = $this->input->get('event_key');

        if (!$event_key) {
            redirect(base_url('list'));
            return;
        }

        // 트랜잭션 시작 (이벤트와 상품 테이블 모두 삭제)
        $this->db->trans_start();

        // ----------------------------------------------------
        // 파일 시스템 정리 로직 (DB 삭제 전에 수행)
        // ----------------------------------------------------
        $upload_dir = "/var/www/html/shared_images/{$event_key}/";

        // 해당 이벤트 키의 전체 디렉토리 삭제 (리소스 및 상품 이미지 포함)
        if (is_dir($upload_dir)) {
            $this->rrmdir($upload_dir);
        }
        // ----------------------------------------------------

        // 1. 이벤트 상품 데이터 삭제 (tbl_event_prize)
        $this->db->where('event_key', $event_key)->delete('tbl_event_prize');

        // 2. 이벤트 기본 데이터 삭제 (tbl_event)
        $this->db->where('event_key', $event_key)->delete('tbl_event');

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE)
        {
            log_message('error', '이벤트 삭제 실패: ' . $event_key);
            $this->session->set_flashdata('error', '이벤트 삭제에 실패했습니다.');
            redirect(base_url('list'));
        }
        else
        {
            // 💾 Redis 캐시 삭제
            $this->load->driver('cache', array('adapter' => 'redis', 'backup' => 'file'));
            $cache_key = 'event_info_' . $event_key;
            $this->cache->delete($cache_key);

            // 삭제 성공 후 리스트 페이지로 리다이렉트
            $this->session->set_flashdata('success', '이벤트가 성공적으로 삭제되었습니다.');
            redirect(base_url('list'));
        }
    }

    // ----------------------------------------------------
    // ★ 디렉토리와 파일 모두 재귀적으로 삭제하는 헬퍼 함수
    // ----------------------------------------------------
    private function rrmdir($dir) {
        if (is_dir($dir)) {
            $objects = scandir($dir);
            foreach ($objects as $object) {
                if ($object != "." && $object != "..") {
                    if (is_dir($dir. DIRECTORY_SEPARATOR .$object) && !is_link($dir. DIRECTORY_SEPARATOR .$object))
                        $this->rrmdir($dir. DIRECTORY_SEPARATOR .$object);
                    else
                        unlink($dir. DIRECTORY_SEPARATOR .$object);
                }
            }
            rmdir($dir);
        }
    }
}