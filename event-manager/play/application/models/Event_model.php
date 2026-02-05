<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event_model extends CI_Model {

    // 테이블 및 상수 정의
    const TBL_EVENT = 'tbl_event';
    const TBL_ADMIN_USER  = 'tbl_admin_user';
    const TBL_ADMIN_PLAN  = 'tbl_admin_plan';
    const TBL_EVENT_MEMBER = 'tbl_event_member';
    const TBL_EVENT_PRIZE = 'tbl_event_prize';
    const TBL_EVENT_RESULT = 'tbl_event_result';
    const TBL_EVENT_VISIT_LOG = 'tbl_event_visit_log';
    const TBL_EVENT_CALLBACK_LOG = 'tbl_event_callback_log'; // ✨ 새 테이블 상수 추가

    const USER_KEY_GUEST = 'none-user';
    const STATUS_USED = 'Y';
    const STATUS_NOT_USED = 'N';
    const STATUS_USER_CHECKED = 'Y'; // countMonthlyResults에서 사용할 상수
    const ITEM_COUNT_UNLIMITED = -1;

    public function __construct()
    {
        parent::__construct();
        // 🚀 CodeIgniter 캐싱 라이브러리 로드 (Redis 드라이버 사용 가정)
        $this->load->driver('cache', array('adapter' => 'redis', 'backup' => 'file'));
        $this->load->helper('url');
    }

    // --- [1. 공통 검증 함수] ---------------------------------------------

    /**
     * 활성화된 이벤트 데이터를 가져오면서, 관리자 정보 및 플랜 features를 조인합니다.
     * 이 함수는 캐시 미스 시에만 DB I/O를 발생시킵니다.
     *
     * @param string $eventKey 이벤트 고유 키
     * @return array 이벤트 데이터 (실패 시 ['status' => 'fail', ...])
     */
    private function checkEventPrerequisites($eventKey)
    {
        $cache_key = 'event_info_' . $eventKey;
        $current_time = date('Y-m-d H:i:s');

        // 1. 캐시 조회
        $event_data = $this->cache->get($cache_key);

        if ($event_data === FALSE) {
            // --- 2. DB 조회 (캐시 미스 발생) ---

            // 1. 필요한 필드 선택
            $this->db->select(self::TBL_EVENT . '.*');
            // ✨ 최종적으로 필요한 플랜 features 필드를 'plan_features'라는 별칭으로 선택
            $this->db->select(self::TBL_ADMIN_PLAN . '.features AS plan_features');

            // 2. 조인: tbl_event (event.admin_id) -> tbl_admin_user (user.id)
            $this->db->join(
                self::TBL_ADMIN_USER,
                self::TBL_ADMIN_USER . '.id = ' . self::TBL_EVENT . '.admin_id',
                'inner' // 관리자 없는 이벤트는 제외
            );

            // 3. 조인: tbl_admin_user (user.plan_id) -> tbl_admin_plan (plan.id)
            $this->db->join(
                self::TBL_ADMIN_PLAN,
                self::TBL_ADMIN_PLAN . '.id = ' . self::TBL_ADMIN_USER . '.plan_id',
                'inner' // 플랜 정보 없는 관리자는 제외
            );

            // 4. 이벤트 조건 (기존 쿼리 조건)
            $this->db->where(self::TBL_EVENT . '.event_key', $eventKey);
            $this->db->where(self::TBL_EVENT . '.use_yn', self::STATUS_USED);
            $this->db->where(self::TBL_EVENT . '.start_time <=', $current_time);
            $this->db->where(self::TBL_EVENT . '.end_time >', $current_time);

            // 5. 쿼리 실행
            $event_data = $this->db->get(self::TBL_EVENT)->row_array();

            if (!$event_data) {
                // DB에 데이터가 없을 경우
                return ['status' => 'fail', 'type' => 'end', 'msg' => '진행중인 이벤트가 아닙니다.'];
            }

            // --- 3. 캐시 저장 ---
            // 이벤트 종료 시간까지 TTL 설정
            $end_timestamp = strtotime($event_data['end_time']);
            $current_timestamp = time();

            // 최소 60초 또는 종료까지 남은 시간 중 큰 값으로 TTL 설정 (음수 방지 및 최소 캐싱 시간 보장)
            $ttl = max(60, $end_timestamp - $current_timestamp);
            $this->cache->save($cache_key, $event_data, $ttl);
        }

        // 4. 허용 도메인 체크 (캐시 데이터 사용)
        $is_allowed_domain = $this->checkAllowedDomains($event_data);
        if (!$is_allowed_domain) {
            return ['status' => 'fail', 'type' => 'domain', 'msg' => '허용되지 않은 도메인입니다.'];
        }

        // 5. ✨ 코스트 체크 (플랜 max_calls vs. 금월 호출 건수)
        $plan_features = json_decode($event_data['plan_features'], true);

        // JSON 디코딩에 실패하거나 max_calls 필드가 없는 경우 오류 방지
        $max_calls = isset($plan_features['max_calls']) ? (int)$plan_features['max_calls'] : self::ITEM_COUNT_UNLIMITED;

        if ($max_calls !== self::ITEM_COUNT_UNLIMITED) {
            // 최대 호출건수가 무한이 아닌 경우 금월 호출건수 비교

            // 이번 달 총 호출 건수 계산 (DB I/O 발생)
            $monthly_call_count = $this->countMonthlyResults($eventKey);

            if ($monthly_call_count >= $max_calls) {
                return ['status' => 'fail', 'type' => 'cost', 'msg' => '코스트가 모두 소진되었습니다. 이벤트 관리자에게 문의해주세요.'];
            }
        }

        // 6. 최종 이벤트 데이터 반환 (plan_features 필드 포함)
        return $event_data;
    }

    // --- [2. 메인 로직 함수] ---------------------------------------------

    /**
     * 이벤트 기본 정보 및 사용자 게임 정보 조회
     */
    public function getEventInfoData($eventKey, $userKey, $device)
    {
        $data = array('status' => 'success');

        $result = $this->checkEventPrerequisites($eventKey);

        if (isset($result['status']) && $result['status'] === 'fail') {
            return array_merge($data, $result);
        }

        $event_data = $result;

        // 유저 정보 처리
        if ($userKey === self::USER_KEY_GUEST) {
            $user_data = array(
                'user_key' => $userKey,
                'game_count' => $event_data['daily_reset_cnt']
            );
        }
        else {
            $this->record_visit($eventKey, $userKey);
            $user_data = $this->getUserData($eventKey, $userKey, $event_data['daily_reset_cnt']);
        }

        $data['user_info'] = array(
            'user_key' => $user_data['user_key'],
            'game_count' => $user_data['game_count'],
        );

        $data['game_info'] = array(
            'event_key' => $event_data['event_key'],
            'type' => $event_data['type'],
        );

        $data['is_check_login'] = json_decode($event_data['is_check_login'], true);

        // 경품 목록은 DB 조회
        if (in_array($event_data['type'], ['roulette', 'slot'])) {
            $data['prize_list'] = $this->db->where('event_key', $eventKey)
                ->select('image_path')
                ->order_by('item_idx')
                ->get(self::TBL_EVENT_PRIZE)->result_array();
        }

        $data['device'] = $device;
        $data['resources'] = json_decode($event_data['resources'], true);
        $data['game_ui'] = $this->getGameUi($data);

        switch ($data['game_info']['type']) {
            case "scratch":
                $data['resources'] = array(
                    "images" => array(
                        "cover-img" => $data['resources']['images']['cover-img']
                    ),
                );
                break;
        }

        return $data;
    }

    /**
     * 게임 실행 및 당첨 결과 확정 처리 (콜백 처리 포함)
     */
    public function prizeProcess($eventKey, $userKey) {
        $data = array('status' => 'success');

        if ($userKey === self::USER_KEY_GUEST) {
            return array('status' => 'fail', 'type' => 'login', 'msg' => '로그인이 필요합니다.');
        }

        $result = $this->checkEventPrerequisites($eventKey);
        if (isset($result['status']) && $result['status'] === 'fail') {
            return array_merge($data, $result);
        }
        $event_data = $result;

        // 2. 사용자 정보 조회 및 게임 횟수 체크
        $user_data = $this->getUserData($eventKey, $userKey, $event_data['daily_reset_cnt']);

        if ($user_data['game_count'] < 1) {
            return array('status' => 'fail', 'type' => 'gamecount', 'msg' => '남은 게임 횟수가 없습니다.');
        }

        // 3. 트랜잭션 시작
        $this->db->trans_start();

        // 횟수 차감 및 업데이트
        $this->db->where('event_key', $eventKey)
            ->where('user_key', $userKey)
            ->set('game_count', 'game_count - 1', false)
            ->set('play_count', 'play_count + 1', false)
            ->set('total_play_count', 'total_play_count + 1', false)
            ->update(self::TBL_EVENT_MEMBER);

        $prizeItem = [];
        $resultId = null; // 결과 ID 저장 변수

        if (!in_array($event_data['type'], ['scratch'])) {
            // 룰렛/슬롯: 게임 플레이 시점에 추첨 및 결과 저장
            $lottery_result = $this->lotteryProcess($eventKey, $userKey, $event_data['type'], $user_data['game_count']);
            $prizeItem = $lottery_result['prizeItem'];
            $resultId = $lottery_result['resultId'];
        } else {
            // 스크래치: 이미 선정된 결과를 확정 (user_checked = 'Y'로 변경)
            $row_data = $this->db->where('event_key', $eventKey)
                ->where('user_key', $userKey)
                ->where('user_checked', self::STATUS_NOT_USED)
                ->order_by('result_at', 'desc')
                ->get(self::TBL_EVENT_RESULT)->row_array();

            if ($row_data) {
                // PK가 id라고 가정하고 업데이트
                $this->db->where('id', $row_data['id'])
                    ->set('user_checked', self::STATUS_USED)
                    ->update(self::TBL_EVENT_RESULT);

                $prizeItem = $row_data;
                $resultId = $row_data['id']; // 확정된 결과의 ID 획득
            } else {
                $this->db->trans_rollback();
                return ['status' => 'fail', 'type' => 'error', 'msg' => '경품 정보 조회에 실패했습니다.'];
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return array('status' => 'fail', 'type' => 'db_error', 'msg' => '데이터베이스 처리 중 오류가 발생했습니다.');
        }

        // 5. 콜백 처리 (트랜잭션 성공 후, 경품 당첨이 최종 확정된 시점)
        if ($resultId > 0 &&
            $prizeItem['item_type'] === 'prize' &&
            !empty($prizeItem['item_content']) &&
            // 💡 스크래치는 user_checked가 Y로 변경된 시점(현재 위치)에만 콜백 호출
            (in_array($event_data['type'], ['scratch']) || in_array($event_data['type'], ['roulette', 'slot']))
        ) {
            // 콜백 성공 여부와 관계없이 게임은 성공으로 처리
            $this->processPrizeCallback($event_data, $prizeItem, $eventKey, $userKey, $resultId);
        }

        $data['item_idx'] = $prizeItem['item_idx'];
        $data['item_type'] = $prizeItem['item_type'];
        $data['item_content'] = $prizeItem['item_content'];
        $data['image_path'] = $prizeItem['image_path'];
        $data['game_count'] = max(0, $user_data['game_count'] - 1);

        return $data;
    }

    // --- [3. 헬퍼 함수] ---------------------------------------------

    /**
     * 특정 이벤트의 이번 달 결과 건수(user_checked='Y')를 계산합니다.
     * @param string $eventKey 이벤트 고유 키
     * @return int 이번 달 결과 건수
     */
    public function countMonthlyResults($eventKey)
    {
        // 이번 달의 시작일 (예: 2025-12-01 00:00:00)
        $start_of_month = date('Y-m-01 00:00:00');

        // 다음 달의 시작일 (이번 달의 종료 시점 직전까지)
        $start_of_next_month = date('Y-m-01 00:00:00', strtotime('+1 month'));

        $this->db->where('event_key', $eventKey);
        // user_checked = 'Y'로 확정된 결과만 카운트 (실제 소진된 호출로 간주)
        $this->db->where('user_checked', self::STATUS_USER_CHECKED);

        // result_at 필드를 기준으로 이번 달 범위 설정
        // result_at >= 이번 달 1일 0시 0분 0초
        $this->db->where('result_at >=', $start_of_month);
        // result_at < 다음 달 1일 0시 0분 0초 (이 달 말일까지 포함)
        $this->db->where('result_at <', $start_of_next_month);

        return $this->db->count_all_results(self::TBL_EVENT_RESULT);
    }

    /**
     * 사용자 데이터를 조회하고 일일 횟수를 초기화 (경쟁 조건 완화 적용)
     */
    public function getUserData($eventKey, $userKey, $game_count)
    {
        if ($userKey === self::USER_KEY_GUEST) {
            return array('user_key' => $userKey, 'game_count' => $game_count);
        }

        $today = date('Y-m-d');
        $this->db->trans_start();

        $sql = $this->db->where('event_key', $eventKey)
            ->where('user_key', $userKey)
            ->get_compiled_select(self::TBL_EVENT_MEMBER);
        $sql .= " FOR UPDATE";

        $result = $this->db->query($sql)->row_array();

        if ($result) {
            if ($result['connect_YMD'] < $today) {
                $update_data = array(
                    'game_count' => $game_count,
                    'play_count' => 0,
                    'connect_YMD' => $today,
                );

                $this->db->where('event_key', $eventKey)
                    ->where('user_key', $userKey)
                    ->where('connect_YMD <', $today)
                    ->update(self::TBL_EVENT_MEMBER, $update_data);

                $data = array(
                    'user_key' => $userKey,
                    'game_count' => $game_count,
                    'connect_YMD' => $today,
                );
            }
            else {
                $data = array(
                    'user_key' => $result['user_key'],
                    'game_count' => $result['game_count'],
                    'connect_YMD' => $result['connect_YMD'],
                );
            }
        }
        else {
            $data = array(
                'event_key' => $eventKey,
                'user_key' => $userKey,
                'game_count' => $game_count,
                'connect_YMD' => $today,
            );
            $this->db->insert(self::TBL_EVENT_MEMBER, $data);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            log_message('error', 'getUserData transaction failed for user: ' . $userKey);
            return array('user_key' => $userKey, 'game_count' => 0);
        }

        return $data;
    }

    private function getGameUi($data)
    {
        switch ($data['game_info']['type']) {
            case "scratch":
                // 스크래치의 경우, UI 생성에 필요한 리소스만 전달
                $prizeItem = $this->lotteryProcess($data['game_info']['event_key'], $data['user_info']['user_key'], $data['game_info']['type'], $data['user_info']['game_count'])['prizeItem'];
                return $this->getScratchUi($data, $prizeItem);
            case "roulette":
                return $this->getRouletteUi($data);
            case "slot":
                return $this->getSlotUi($data);
            default:
                return '';
        }
    }

    private function getScratchUi($data, $prizeItem) {
        $path = APPPATH . 'views/event/templates/scratch_template.html';
        $html = file_get_contents($path);
        $html .= file_get_contents(APPPATH . 'views/event/templates/popup_template.html');

        $replace = array(
            '{width}'               => $data['resources']['size'][$data['device']]['width'],
            '{background_image}'    => $data['resources']['images']["{$prizeItem['item_type']}-background-img"],
            '{result_image_src}'    => $prizeItem['image_path'],
            '{result_text}'         => $prizeItem['item_content'],
            '{game_count}'          => $data['user_info']['game_count'],
        );
        $html = strtr($html, $replace);

        return $html;
    }

    private function getRouletteUi($data) {
        $path = APPPATH . 'views/event/templates/roulette_template.html';
        $html = file_get_contents($path);
        $html .= file_get_contents(APPPATH . 'views/event/templates/popup_template.html');

        $replace = array(
            '{width}'               => $data['resources']['size'][$data['device']]['width'],
            '{frame_image_src}'     => $data['resources']['images']["frame-img"],
            '{board_image_src}'     => $data['resources']['images']["board-img"],
            '{pin_image_src}'       => $data['resources']['images']["pin-img"],
            '{game_count}'          => $data['user_info']['game_count'],
        );
        $html = strtr($html, $replace);

        return $html;
    }

    private function getSlotUi($data) {
        $path = APPPATH . 'views/event/templates/slot_template.html';
        $html = file_get_contents($path);
        $html .= file_get_contents(APPPATH . 'views/event/templates/popup_template.html');

        $replace = array(
            '{width}'               => $data['resources']['size'][$data['device']]['width'],
            '{game_count}'          => $data['user_info']['game_count'],
        );
        $html = strtr($html, $replace);

        return $html;
    }

    /**
     * 경품 추첨 로직 (룰렛/슬롯에서는 여기서 당첨 확정, 스크래치에서는 당첨 예측)
     */
    public function lotteryProcess($eventKey, $userKey, $type, $game_count) {
        $prizeArr = [];
        $percentArr = [];
        $sum_percent = 0;
        $today = date('Y-m-d');

        // scratch의 경우 당일 유저 미확인 데이터가 있을 경우 해당 데이터를 불러온다
        if (in_array($type, ['scratch'])) {
            $user_checked = ($game_count > 0) ? self::STATUS_NOT_USED : self::STATUS_USED;
            $prizeItem = $this->db->where('event_key', $eventKey)
                ->where('user_key', $userKey)
                ->where('user_checked', $user_checked)
                ->order_by('result_at', 'desc')
                ->get(self::TBL_EVENT_RESULT)->row_array();
            // ✨ 스크래치는 결과를 반환하고 끝냄 (추첨/결과 삽입은 아래 로직에서 처리됨)
            if ($prizeItem) return ['prizeItem' => $prizeItem, 'resultId' => $prizeItem['id'] ?? 0];
        }

        $this->db->trans_start();

        $this->db->select("T1.item_idx, T1.percent, T1.item_type, T1.item_content,
                          T1.image_path, T1.item_value, T1.daily_limit_cnt,
                          COALESCE(COUNT(T2.item_idx), 0) AS daily_issue_cnt", false);
        $this->db->from(self::TBL_EVENT_PRIZE . " T1");

        $this->db->join(self::TBL_EVENT_RESULT . " T2",
            "T2.event_key = T1.event_key AND T2.item_idx = T1.item_idx AND T2.connect_YMD = '{$today}'",
            "left", false);
        $this->db->where("T1.event_key", $eventKey);
        $this->db->where("(T1.item_cnt > 0 OR T1.item_cnt = " . self::ITEM_COUNT_UNLIMITED . ")", null, false);
        $this->db->group_by("T1.item_idx");
        $this->db->group_by("T1.percent");
        $this->db->group_by("T1.daily_limit_cnt");
        $this->db->having("T1.daily_limit_cnt > daily_issue_cnt", null, false);
        $this->db->or_having("T1.daily_limit_cnt", self::ITEM_COUNT_UNLIMITED);

        $sql = $this->db->get_compiled_select();
        $sql .= " FOR UPDATE";

        $result = $this->db->query($sql)->result_array();

        foreach ($result as $row) {
            $prizeArr[] = $row;
            $percentArr[] = $row['percent'];
            $sum_percent += $row['percent'];
        }

        if (empty($prizeArr)) {
            $this->db->trans_rollback();
            return ['prizeItem' => $this->getNoPrizeItem(), 'resultId' => 0];
        }

        // 비로그인 사용자 및 횟수 부족 시, 가장 높은 확률의 꽝을 반환 (실제 INSERT 안함)
        if ($userKey === self::USER_KEY_GUEST || $game_count < 1) {
            $max_index = 0;
            $max_percent = $prizeArr[0]['percent'];
            foreach ($prizeArr as $key => $value) {
                if ($value['percent'] > $max_percent) {
                    $max_percent = $value['percent'];
                    $max_index = $key;
                }
            }
            $this->db->trans_rollback();
            return ['prizeItem' => $prizeArr[$max_index], 'resultId' => 0];
        }

        $idx = $this->getPrizeProduct($percentArr);
        $prizeItem = $prizeArr[$idx];
        $item_idx = $prizeItem['item_idx'];

        $prizeItem['percent'] = ($sum_percent > 0) ? ($prizeArr[$idx]['percent'] / $sum_percent * 100) : 0;

        $this->subtractProduct($eventKey, $item_idx);

        $insertData = array(
            "event_key" => $eventKey,
            "user_key" => $userKey,
            "user_ip" => $this->input->ip_address(),
            "item_idx" => $item_idx,
            "percent" => $prizeItem['percent'],
            "item_type" => $prizeItem['item_type'],
            "item_content" => $prizeItem['item_content'],
            "item_value" => $prizeItem['item_value'],
            "image_path" => $prizeItem['image_path'],
            "user_checked" => (in_array($type, ['scratch'])) ? self::STATUS_NOT_USED : self::STATUS_USED,
            "connect_YMD" => $today,
        );
        $this->db->insert(self::TBL_EVENT_RESULT, $insertData);
        $resultId = $this->db->insert_id(); // ✨ 삽입된 행의 ID 획득

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            log_message('error', 'Lottery Process failed for event ' . $eventKey . ' and user ' . $userKey);
            return ['prizeItem' => $this->getSystemErrorPrize(), 'resultId' => 0];
        }

        $prizeItem['id'] = $resultId;

        return ['prizeItem' => $prizeItem, 'resultId' => $resultId]; // ✨ 반환 값에 ID 포함
    }

    /**
     * 당첨 정보를 외부 시스템에 콜백 처리 요청 (Redis 큐 발행)
     * (실제 콜백 실행은 별도의 Worker가 담당합니다.)
     */
    private function processPrizeCallback($event_data, $prizeItem, $eventKey, $userKey, $resultId)
    {
        // 1. 콜백 워커가 외부 시스템에 POST 요청 시 사용할 페이로드 구성
        // (어드민 테스트 Request Data 구조와 최대한 일치시키고 result_id 추가)
        $callback_data_for_worker = [
            'event_key'    => $eventKey,
            'user_key'     => $userKey,
            'item_value'   => $prizeItem['item_value'] ?? null,   // 콜백 URL 전송 값 (1000)
            'item_idx'     => $prizeItem['item_idx'] ?? null,     // 순번 (2)
            'item_type'    => $prizeItem['item_type'] ?? null,   // 타입 (prize)
            'result_id'    => $resultId,                         // 🚨 실제 당첨 시 필수 식별자
            'timestamp'    => time()
        ];

        // 선택 필드도 필요하다면 추가할 수 있습니다. (예: item_content)
        // if (!empty($prizeItem['item_content'])) {
        //     $callback_data_for_worker['item_content'] = $prizeItem['item_content'];
        // }

        // 2. 큐에 저장할 데이터 (Payload) 구성
        $callback_payload_for_queue = [
            'callback_url' => $event_data['callback_url'],
            'data'         => $callback_data_for_worker // 간소화된 콜백 전송 데이터
        ];

        $queue_name = 'event_prize_callback_queue';
        $message_json = json_encode($callback_payload_for_queue);

        try {
            // ✨ 순수 PHP의 Redis 클래스 사용
            $redis_conn = new Redis();

            // Docker 서비스 이름 'redis'와 내부 포트 6379로 연결 시도
            // 5초 타임아웃 적용
            $redis_conn->connect('redis', 6379, 5);

            // rpush 명령어 실행
            $is_queued = $redis_conn->rpush($queue_name, $message_json);

            $redis_conn->close(); // 연결 종료

            if ($is_queued === FALSE) {
                throw new \Exception("rpush returned FALSE.");
            }

            log_message('info', "Prize Callback Queued success: result_id: {$resultId}");
            return TRUE;

        } catch (\Exception $e) {
            log_message('error', "Redis push Exception (phpredis): " . $e->getMessage() . " for result_id: {$resultId}");
            return FALSE;
        }
    }

    private function getNoPrizeItem() {
        return [
            'item_idx' => 0,
            'percent' => 100,
            'item_type' => 'boom',
            'item_content' => '꽝',
            'image_path' => 'path/to/no_prize_image.png',
            'item_value' => '',
        ];
    }

    private function getSystemErrorPrize() {
        return [
            'item_idx' => 0,
            'percent' => 100,
            'item_type' => 'boom',
            'item_content' => '시스템 오류',
            'image_path' => 'path/to/error_image.png',
            'item_value' => '',
        ];
    }

    private function subtractProduct($eventKey, $itemIdx) {
        $this->db->set("item_cnt", "CASE WHEN item_cnt = " . self::ITEM_COUNT_UNLIMITED . " THEN item_cnt ELSE item_cnt - 1 END", false);
        $this->db->set("total_issue_cnt", "total_issue_cnt + 1", false);

        $this->db->where("event_key", $eventKey);
        $this->db->where("item_idx", $itemIdx);
        $this->db->where("(item_cnt > 0 OR item_cnt = " . self::ITEM_COUNT_UNLIMITED . ")", null, false);

        $this->db->update(self::TBL_EVENT_PRIZE);
    }

    private function getPrizeProduct($percentArr) {
        try {
            $r = random_int(1, array_sum($percentArr));
        } catch (\Exception $e) {
            $r = rand(1, array_sum($percentArr));
            log_message('error', 'random_int failed, falling back to rand() in getPrizeProduct: ' . $e->getMessage());
        }

        for($i=0; $i < count($percentArr); $i++) {
            $r -= $percentArr[$i];
            if($r < 1) return $i;
        }
        return false;
    }

    private function record_visit($eventKey, $userKey) {
        if (!$eventKey || !$userKey) {
            return FALSE;
        }

        $ip_address = $this->input->ip_address();
        $user_agent = $this->input->user_agent();

        $data = [
            'event_key' => $eventKey,
            'user_key' => $userKey,
            'ip_address' => $ip_address,
            'user_agent' => $user_agent,
        ];

        return $this->db->insert(self::TBL_EVENT_VISIT_LOG, $data);
    }

    private function checkAllowedDomains($event_data) {
        if (in_array($event_data['event_key'], ['10001', '10002', '10003'])) return true;
        $allowed_domains = $event_data['allowed_domains'];
        $allowed_domains = explode("\n", $allowed_domains);
        $clean_domains = array();

        foreach ($allowed_domains as $d) {
            $d = trim($d);
            if ($d !== "") {
                $clean_domains[] = rtrim(strtolower($d), '/');
            }
        }

        if (!isset($_SERVER['HTTP_REFERER'])) {
            return empty($clean_domains);
        }

        $referer = $_SERVER['HTTP_REFERER'];
        $p = parse_url($referer);

        if (!isset($p['scheme']) || !isset($p['host'])) {
            return false;
        }

        $base = strtolower($p['scheme'] . '://' . $p['host']);

        if (isset($p['port'])) {
            $base = $base . ':' . $p['port'];
        }

        return in_array($base, $clean_domains);
    }
}