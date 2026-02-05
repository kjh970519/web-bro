<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
    }

    // =========================================================================
    // A. 통계/리포트 영역
    // =========================================================================

    /**
     * 관리자가 접근 가능한 이벤트 목록을 조회합니다.
     */
    public function get_events($admin_id, $company_id)
    {
        // 💡 1. SELECT 절을 명확하게 정의: 'T1.*'만 사용하고, 'T2.staff_name'을 명시합니다.
        // T1(tbl_event)의 ID를 가져오므로 id 컬럼 모호성 문제가 발생하지 않습니다.
        $this->db->select('T1.*, T2.staff_name');
        $this->db->from('tbl_event AS T1');
        $this->db->join('tbl_admin_user AS T2', 'T1.admin_id = T2.id', 'left');

        if ($company_id === NULL) {
            // 마스터 계정: 자신의 ID로 된 이벤트 + 자신의 서브 계정 ID로 된 이벤트

            // 💡 2. 서브 계정 ID를 조회할 때, DB 인스턴스를 직접 복제하거나 새로 구성하는 것이 가장 안전하지만,
            // CodeIgniter에서는 안전하게 서브 계정 ID만 배열로 먼저 조회합니다.

            // **새로운 쿼리 빌더 인스턴스를 사용하여 서브 ID 조회 (안전한 방법)**
            $sub_ids_result = $this->db->query("SELECT id FROM tbl_admin_user WHERE company_id = ?", array($admin_id))->result_array();

            // 3. 허용된 ID 목록 생성
            $allowed_ids = array_column($sub_ids_result, 'id');
            $allowed_ids[] = $admin_id; // 자신의 이벤트 포함

            // 4. where_in 적용
            $this->db->where_in('T1.admin_id', $allowed_ids);
        } else {
            // 서브 계정: 자신의 ID로 된 이벤트만
            $this->db->where('T1.admin_id', $admin_id);
        }

        // 5. 최종 쿼리 실행 (Line 27)
        return $this->db->get()->result_array();
    }

    /**
     * 특정 이벤트의 핵심 통계 지표(KPI)를 조회합니다. (전체 누적)
     */
    public function get_kpi_summary($event_key) {
        // 총 참여 횟수
        $this->db->select_sum('total_play_count', 'total_plays');
        $this->db->where('event_key', $event_key);
        $plays_result = $this->db->get('tbl_event_member')->row_array();

        // 총 참여 유저 수
        $this->db->select('COUNT(DISTINCT user_key) as total_users');
        $this->db->where('event_key', $event_key);
        $users_result = $this->db->get('tbl_event_member')->row_array();

        // 당첨/꽝 횟수
        $this->db->select('item_type, COUNT(*) as result_count');
        $this->db->where('event_key', $event_key);
        $this->db->group_by('item_type');
        $results = $this->db->get('tbl_event_result')->result_array();

        $summary = [
            'total_plays' => (int)($plays_result['total_plays'] ?? 0),
            'total_users' => (int)($users_result['total_users'] ?? 0),
            'total_prize' => 0,
            'total_boom' => 0,
            'win_rate' => 0
        ];

        $total_results = 0;
        foreach ($results as $row) {
            $total_results += (int)$row['result_count'];
            if ($row['item_type'] === 'prize') {
                $summary['total_prize'] = (int)$row['result_count'];
            } else if ($row['item_type'] === 'boom') {
                $summary['total_boom'] = (int)$row['result_count'];
            }
        }

        if ($total_results > 0) {
            $summary['win_rate'] = ($summary['total_prize'] / $total_results) * 100;
        }

        return $summary;
    }

    /**
     * 월별/일별 상세 통계를 조회합니다.
     */
    public function get_daily_stats_by_month($event_key, $year_month) {
        $stats = [];

        // 1. 일별 방문자 수 (Unique Visitors) 및 총 방문 횟수 (Total Hits) 집계
        $visit_sql = "
            SELECT 
                DATE_FORMAT(visit_at, '%Y-%m-%d') as date, 
                COUNT(DISTINCT user_key) as unique_visitors,
                COUNT(*) as total_hits
            FROM tbl_event_visit_log
            WHERE event_key = ?
            AND DATE_FORMAT(visit_at, '%Y-%m') = ?
            GROUP BY date
        ";
        $visitor_results = $this->db->query($visit_sql, array($event_key, $year_month))->result_array();

        foreach ($visitor_results as $row) {
            $date = $row['date'];
            $stats[$date] = [
                'date' => $date,
                'unique_visitors' => (int)$row['unique_visitors'],
                'total_hits' => (int)$row['total_hits'],
                'total_plays' => 0, 'prize' => 0, 'boom' => 0, 'new_users' => 0, 'unique_participants' => 0
            ];
        }

        // 2. 결과 데이터 (총 플레이, 고유 참여자, 당첨/꽝 횟수) 집계
        $this->db->select('DATE_FORMAT(result_at, "%Y-%m-%d") as date, item_type, user_key, COUNT(*) as count');
        $this->db->where('event_key', $event_key);
        $this->db->like('result_at', $year_month, 'after');
        $this->db->group_by('date, item_type, user_key');
        $results = $this->db->get('tbl_event_result')->result_array();

        $daily_unique_participants = [];

        foreach($results as $row) {
            $date = $row['date'];
            $count = (int)$row['count'];
            $user_key = $row['user_key'];

            if (!isset($stats[$date])) {
                $stats[$date] = [
                    'date' => $date, 'unique_visitors' => 0, 'total_hits' => 0,
                    'total_plays' => 0, 'prize' => 0, 'boom' => 0, 'new_users' => 0
                ];
            }

            $stats[$date]['total_plays'] += $count;
            $daily_unique_participants[$date][$user_key] = true;

            if ($row['item_type'] === 'prize') {
                $stats[$date]['prize'] += $count;
            } else if ($row['item_type'] === 'boom') {
                $stats[$date]['boom'] += $count;
            }
        }

        // 고유 참여자 수 최종 계산
        foreach ($daily_unique_participants as $date => $users) {
            $stats[$date]['unique_participants'] = count($users);
        }

        // 3. 신규 유저 생성 집계
        $signup_sql = "
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m-%d') as signup_date, 
                COUNT(*) as new_user_count
            FROM tbl_event_member 
            WHERE event_key = ?
            AND DATE_FORMAT(created_at, '%Y-%m') = ?
            GROUP BY signup_date
            ORDER BY signup_date ASC
        ";
        $new_user_results = $this->db->query($signup_sql, array($event_key, $year_month))->result_array();

        foreach ($new_user_results as $row) {
            $date = $row['signup_date'];
            if (!isset($stats[$date])) {
                $stats[$date] = [
                    'date' => $date, 'unique_visitors' => 0, 'total_hits' => 0,
                    'total_plays' => 0, 'prize' => 0, 'boom' => 0, 'unique_participants' => 0
                ];
            }
            $stats[$date]['new_users'] = (int)$row['new_user_count'];
        }

        // 4. 해당 월의 모든 날짜 포함 및 정렬
        $start_date = date('Y-m-01', strtotime($year_month));
        $end_date = date('Y-m-t', strtotime($year_month));
        $current = strtotime($start_date);

        $final_stats = [];
        while($current <= strtotime($end_date)) {
            $date = date('Y-m-d', $current);
            if (!isset($stats[$date])) {
                $stats[$date] = [
                    'date' => $date, 'unique_visitors' => 0, 'total_hits' => 0,
                    'total_plays' => 0, 'prize' => 0, 'boom' => 0, 'unique_participants' => 0, 'new_users' => 0
                ];
            }
            $final_stats[] = $stats[$date];
            $current = strtotime('+1 day', $current);
        }

        usort($final_stats, function($a, $b) {
            return strtotime($a['date']) - strtotime($b['date']);
        });

        return $final_stats;
    }


    // =========================================================================
    // B. 로그/상세 영역
    // =========================================================================

    /**
     * 특정 이벤트의 모든 상품 현황 요약을 가져옵니다.
     */
    public function get_prize_summary($event_key)
    {
        $this->db->select('item_idx, item_type, item_content, item_value, percent, item_cnt, total_item_cnt, total_issue_cnt, daily_limit_cnt');
        $this->db->from('tbl_event_prize');
        $this->db->where('event_key', $event_key);
        $this->db->order_by('item_idx', 'ASC');
        return $this->db->get()->result_array();
    }


    /**
     * 특정 이벤트의 오늘 발급된 상품별 수량을 가져옵니다.
     */
    public function get_today_issued_count($event_key)
    {
        $today = date('Y-m-d');
        $this->db->select('item_idx, COUNT(result_at) as today_issued_cnt');
        $this->db->from('tbl_event_result');
        $this->db->where('event_key', $event_key);
        $this->db->where('DATE(result_at)', $today);
        $this->db->group_by('item_idx');

        $query = $this->db->get();
        $results = [];
        foreach ($query->result_array() as $row) {
            $results[$row['item_idx']] = $row['today_issued_cnt'];
        }
        return $results;
    }

    /**
     * 특정 이벤트에 대한 최근 콜백 실패 로그를 조회합니다.
     */
    public function get_recent_failed_callbacks($event_key, $limit = 50) {
        $this->db->select('
            L.result_id, 
            L.callback_url, 
            L.response_code, 
            L.response_body, 
            L.attempt_at,
            R.item_idx, R.result_at, R.user_key
        ');
        $this->db->from('tbl_event_callback_log L');
        $this->db->join('tbl_event_result R', 'L.result_id = R.id', 'inner');
        $this->db->where('R.event_key', $event_key);
        $this->db->where('L.is_success', 0); // 실패 건만
        $this->db->where('L.is_retried', 0);
        $this->db->order_by('L.attempt_at', 'DESC');
        $this->db->limit($limit);

        return $this->db->get()->result_array();
    }

    /**
     * 당첨 상세 내역의 전체 카운트를 조회합니다.
     */
    public function count_prize_result_details($event_key) {
        $this->db->where('event_key', $event_key);
        return $this->db->count_all_results('tbl_event_result');
    }

    /**
     * 당첨 상세 내역을 페이징하여 조회합니다.
     */
    public function get_prize_result_details($event_key, $limit, $offset) {
        $this->db->select('
            R.id as result_id, R.user_key, R.result_at, R.item_idx, R.item_type,
            P.item_content, 
            L.attempt_at as callback_attempt_at, L.is_success as callback_success,
            L.response_code as callback_response_code, L.response_body as callback_response_body
        ');
        $this->db->from('tbl_event_result R');
        $this->db->join('tbl_event_prize P', 'R.event_key = P.event_key AND R.item_idx = P.item_idx', 'left');
        $this->db->join('tbl_event_callback_log L', 'R.id = L.result_id AND L.is_retried = 0', 'left');

        $this->db->where('R.event_key', $event_key);
        $this->db->order_by('R.result_at', 'DESC');
        $this->db->limit($limit, $offset);

        return $this->db->get()->result_array();
    }

    /**
     * 상품별 발급 현황을 조회합니다.
     */
    public function get_prize_issue_stats($event_key) {
        $this->db->select('
            p.item_idx, p.item_content, p.item_value, p.item_type,
            p.total_item_cnt, p.total_issue_cnt,
            COUNT(r.item_idx) as actual_issued_count 
        ');
        $this->db->from('tbl_event_prize p');
        $this->db->join('tbl_event_result r', 'p.event_key = r.event_key AND p.item_idx = r.item_idx', 'left');
        $this->db->where('p.event_key', $event_key);
        $this->db->group_by('p.item_idx, p.item_content, p.item_value, p.item_type, p.total_item_cnt, p.total_issue_cnt');
        $this->db->order_by('p.item_idx', 'ASC');

        return $this->db->get()->result_array();
    }

    /**
     * 특정 이벤트의 모든 실패 콜백 로그 카운트
     */
    public function count_all_failed_callbacks($event_key) {
        $this->db->from('tbl_event_callback_log L');
        $this->db->join('tbl_event_result R', 'L.result_id = R.id', 'inner');
        $this->db->where('R.event_key', $event_key);
        $this->db->where('L.is_success', 0);
        $this->db->where('L.is_retried', 0);
        return $this->db->count_all_results();
    }

    /**
     * 특정 이벤트의 모든 실패 콜백 로그를 페이징하여 조회
     */
    public function get_all_failed_callbacks($event_key, $limit, $offset) {
        $this->db->select('
            L.id as log_id, L.result_id, L.callback_url, L.response_code, 
            L.response_body, L.attempt_at, R.item_idx, R.result_at, R.user_key, P.item_content
        ');
        $this->db->from('tbl_event_callback_log L');
        $this->db->join('tbl_event_result R', 'L.result_id = R.id', 'inner');
        $this->db->join('tbl_event_prize P', 'R.event_key = P.event_key AND R.item_idx = P.item_idx', 'left');

        $this->db->where('R.event_key', $event_key);
        $this->db->where('L.is_success', 0);
        $this->db->where('L.is_retried', 0);
        $this->db->order_by('L.attempt_at', 'DESC');
        $this->db->limit($limit, $offset);

        return $this->db->get()->result_array();
    }


    // =========================================================================
    // C. 콜백 재처리/서비스 영역
    // =========================================================================

    /**
     * Private: Redis 큐에 메시지를 푸시합니다.
     */
    private function _requeue_callback_message($callback_payload_for_queue, $resultId) {
        $queue_name = 'event_prize_callback_queue';
        $message_json = json_encode($callback_payload_for_queue);

        try {
            // Redis 연결 설정 (CodeIgniter 환경에 맞게 수정 필요)
            $redis_conn = new Redis();
            $redis_conn->connect('redis', 6379, 5);

            $is_queued = $redis_conn->rpush($queue_name, $message_json);
            $redis_conn->close();

            if ($is_queued === FALSE) {
                throw new \Exception("rpush returned FALSE.");
            }
            log_message('info', "Prize Callback Re-Queued success: result_id: {$resultId}");
            return ['success' => TRUE, 'message' => 'Re-queued successfully.'];

        } catch (\Exception $e) {
            log_message('error', "Redis re-push Exception (phpredis): " . $e->getMessage() . " for result_id: {$resultId}");
            return ['success' => FALSE, 'message' => "Redis queuing failed: " . $e->getMessage()];
        }
    }

    /**
     * 실패한 콜백 로그를 조회하고, 페이로드를 구성하여 큐에 재전송합니다.
     */
    public function process_callback_retry($log_id) {

        $failed_log = $this->db->select('result_id')->get_where('tbl_event_callback_log', ['id' => $log_id])->row_array();
        if (!$failed_log) {
            return ['success' => FALSE, 'message' => 'Log not found.'];
        }
        $result_id = $failed_log['result_id'];

        $result_data = $this->db->get_where('tbl_event_result', ['id' => $result_id])->row_array();
        if (!$result_data) {
            return ['success' => FALSE, 'message' => 'Result data not found.'];
        }

        $event_data = $this->db->select('callback_url')->get_where('tbl_event', ['event_key' => $result_data['event_key']])->row_array();
        $prize_data = $this->db->get_where('tbl_event_prize', [
            'event_key' => $result_data['event_key'], 'item_idx' => $result_data['item_idx']
        ])->row_array();

        if (!$event_data || empty($event_data['callback_url'])) {
            return ['success' => FALSE, 'message' => 'Callback URL not configured.'];
        }
        if (!$prize_data) {
            return ['success' => FALSE, 'message' => 'Prize data not found.'];
        }

        $callback_payload_for_queue = [
            'callback_url' => $event_data['callback_url'],
            'data'         => [
                'event_key'    => $result_data['event_key'],
                'user_key'     => $result_data['user_key'],
                'item_value'   => $prize_data['item_value'] ?? null,
                'item_idx'     => $prize_data['item_idx'] ?? null,
                'item_type'    => $prize_data['item_type'] ?? null,
                'result_id'    => $result_data['id'],
                'timestamp'    => time()
            ]
        ];

        // 5. 큐에 재전송 및 DB 업데이트
        $queue_result = $this->_requeue_callback_message($callback_payload_for_queue, $result_id);

        if ($queue_result['success']) {
            $this->db->where('id', $log_id)
                ->update('tbl_event_callback_log', ['is_retried' => 1]);
        }

        return [
            'success' => $queue_result['success'],
            'message' => $queue_result['message']
        ];
    }
}