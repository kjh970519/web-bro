<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event extends MY_Controller {
	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */

	 public function __construct() {
        parent::__construct();

//		header('Content-Type: application/json');

        $this->load->model('Event_model', 'event');
	 }


	public function index()
	{
		$this->output->set_status_header(403);
		$landing_url = getenv('LANDING_URL') ?: 'http://localhost:8081';
        header('Location: ' . $landing_url, true, 302);
        exit;
	}

	public function getEventInfo()
	{
		header("Access-Control-Allow-Origin: *");
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
		header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			// http_response_code(405); // Method Not Allowed
			echo json_encode(['status' => 'error', 'message' => 'POST 요청만 허용됩니다.']);
			exit;
		}

		$json_data = file_get_contents('php://input');

		$data = json_decode($json_data, true);

		if ($data === null) {
			http_response_code(400); // Bad Request
			echo json_encode(['status' => 'error', 'message' => '잘못된 JSON 형식입니다.']);
			exit;
		}

		$eventKey = $data['event_key'] ?? null;
        $userKey = !empty($data['user_key']) ? $data['user_key'] : 'none-user';
		$device = $data['device'] ?? "PC";
		$device = (in_array(strtoupper($device), ["PC", "MOBILE"]))? strtoupper($device):"PC";

		if (empty($eventKey) || empty($userKey)) {
			http_response_code(400); // Bad Request
			echo json_encode(['status' => 'error', 'message' => 'event_key 또는 user_key가 누락되었습니다.']);
			exit;
		}

        $response_data = $this->event->getEventInfoData($eventKey, $userKey, $device);

		echo json_encode($response_data);
    	exit;
	}

    public function prizeProcess()
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            // http_response_code(405); // Method Not Allowed
            echo json_encode(['status' => 'error', 'message' => 'POST 요청만 허용됩니다.']);
            exit;
        }

        $json_data = file_get_contents('php://input');

        $data = json_decode($json_data, true);

        if ($data === null) {
            http_response_code(400); // Bad Request
            echo json_encode(['status' => 'error', 'message' => '잘못된 JSON 형식입니다.']);
            exit;
        }

        $eventKey = $data['event_key'] ?? null;
        $userKey = $data['user_key'] ?? null;

        if (empty($eventKey) || empty($userKey)) {
            http_response_code(400); // Bad Request
            echo json_encode(['status' => 'error', 'message' => 'event_key 또는 user_key가 누락되었습니다.']);
            exit;
        }

        $response_data = $this->event->prizeProcess($eventKey, $userKey);

        echo json_encode($response_data);
        exit;
    }

    public function callback()
    {
        // 1. CORS 헤더 허용 (모든 요청에 대해)
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

        // ==========================================================
        // 🚨 핵심 수정: OPTIONS (Preflight) 요청 명시적 처리 🚨
        // ==========================================================
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            // OPTIONS 요청이 들어오면 CORS 헤더를 반환하고 즉시 200 OK로 성공 응답
            http_response_code(200);
            exit;
        }
        // ==========================================================

        // 2. POST 요청만 허용 (실제 데이터 전송 요청)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'fail', 'message' => 'Method Not Allowed']);
            exit;
        }

        // 3. JSON 데이터 수신
        $json_data = file_get_contents('php://input');
        $data = json_decode($json_data, true);

        // 4. 데이터 유효성 검사
        if ($data === null) {
            // log_message()는 사용자 환경에 따라 다를 수 있습니다.
            // log_message('error', 'Callback Test Received Invalid JSON: ' . $json_data);
            http_response_code(400);
            echo json_encode(['status' => 'fail', 'message' => 'Invalid JSON Format']);
            exit;
        }

        // 5. 로그 기록 및 처리 (실제 환경에서는 DB에 기록해야 함)
        // $log_message = 'Callback Test Success: Result ID ' . ($data['result_id'] ?? 'N/A') . ', User: ' . ($data['user_key'] ?? 'N/A');
        // log_message('info', $log_message);

        // 6. 성공 응답 반환 (HTTP 200)
        http_response_code(200);
        echo json_encode(['status' => 'success', 'message' => 'Callback Received', 'data_received' => $data]);
        exit;
    }

    public function health()
    {
        // 간단한 쿼리 실행 (MySQL 버전 확인 등 부하가 적은 쿼리 권장)
        try {
            // query() 또는 prepare()를 호출하여 예외 발생 여부 확인
            $status = $this->db->query('SELECT 1');

            if ($status !== false) {
                http_response_code(200);
                return true;
            }
        } catch (PDOException $e) {
            // 연결 실패 또는 쿼리 실행 실패 시
            http_response_code(500);
            return false;
        }
        return false;
    }

}