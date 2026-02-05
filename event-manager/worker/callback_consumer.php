<?php
// worker/callback_consumer.php (순수 PHP 기반, CI 의존성 없음)

// 🚨 1. 워커 환경 설정 및 상수 정의
ob_implicit_flush(true);
set_time_limit(0);

define('QUEUE_NAME', 'event_prize_callback_queue');

// 🚨 2. 데이터베이스 설정 (Docker 서비스 이름 및 사용자 정보)
$db_host = 'db';          // Docker Compose 서비스 이름
$db_user = 'event_user';
$db_pass = 'xptmxm12';
$db_name = 'event';

// 🚨 3. MySQLi 연결 함수
function get_db_connection($host, $user, $pass, $name) {
    // 순수 PHP의 MySQLi 사용 (CI 인스턴스 필요 없음)
    $mysqli = new mysqli($host, $user, $pass, $name);
    if ($mysqli->connect_error) {
        // 연결 실패 시 예외 발생
        throw new Exception("MySQLi Connection Failed: " . $mysqli->connect_error);
    }
    $mysqli->set_charset("utf8mb4");
    return $mysqli;
}

// 4. Redis 및 DB 연결 초기화
$redis_conn = null;
$mysqli_conn = null;

/**
 * Redis 연결을 재시도합니다.
 */
function connect_redis() {
    global $redis_conn;
    try {
        if ($redis_conn && $redis_conn->isConnected()) {
            return true;
        }
        $redis_conn = new Redis();
        // 5초 타임아웃
        if ($redis_conn->connect('redis', 6379, 5)) {
            echo "Successfully (re)connected to Redis.\n";
            return true;
        }
        throw new Exception("Redis connection failed after retry.");
    } catch (Exception $e) {
        error_log("Redis Connection Error: " . $e->getMessage());
        return false;
    }
}

/**
 * MySQLi 연결을 재시도합니다.
 */
function connect_mysqli() {
    global $mysqli_conn, $db_host, $db_user, $db_pass, $db_name;
    try {
        // 기존 연결이 있으면 닫고 새로운 연결 시도
        if ($mysqli_conn) {
            $mysqli_conn->close();
        }
        $mysqli_conn = get_db_connection($db_host, $db_user, $db_pass, $db_name);
        echo "Successfully (re)connected to MySQL database.\n";
        return true;
    } catch (Exception $e) {
        error_log("MySQLi Connection Error: " . $e->getMessage());
        return false;
    }
}

// 초기 연결 시도
if (!connect_redis() || !connect_mysqli()) {
    error_log("Fatal Error: Worker Setup Failed. Exiting.");
    exit(1);
}

// -----------------------------------------------------------


// 5. 콜백 실행 및 로그 기록 함수 정의
// -----------------------------------------------------------

/**
 * 큐에서 가져온 데이터를 사용하여 외부 시스템에 콜백을 요청하고 결과를 DB에 기록합니다.
 * @param array $queue_data 큐 메시지 데이터 (callback_url, data 포함)
 * @param mysqli $mysqli MySQLi 연결 객체
 * @return int 성공 여부 (1 또는 0)
 */
function execute_callback_and_log($queue_data, $mysqli) {

    $callback_url = $queue_data['callback_url'];
    $request_data = $queue_data['data'];
    $request_data_json = json_encode($request_data);
    $resultId = $request_data['result_id'];

    // 💡 Max Packet 크기 초과 방지: Response Body 길이 제한
    $max_body_length = 65535; // TEXT 타입의 최대 길이 (64KB)

    // --- [1. cURL 실행 - POST 요청 강화] ---
    $ch = curl_init($callback_url);

    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $request_data_json);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($request_data_json)
    ]);

    $response_body = curl_exec($ch);
    $response_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);

    $is_success = ($response_code === 200 && empty($curl_error)) ? 1 : 0;

    if (!empty($curl_error)) {
        // cURL 오류는 response_body에 기록
        $response_body = "cURL Error ({$curl_error}) - " . $response_body;
    }

    // --------------------------------------------------
    // 🚨 핵심 수정: HTML 엔티티 변환 로직 추가
    // --------------------------------------------------
    // 응답 본문에 HTML이나 스크립트 코드가 있을 경우, DB에 저장하기 전에 안전한 엔티티로 변환
    $safe_response_body = htmlspecialchars($response_body, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // --- [2. DB 로그 기록 (순수 MySQLi)] ---

    // 💡 길이 제한 적용 (변환된 $safe_response_body에 적용)
    $response_body_logged = (strlen($safe_response_body) > $max_body_length)
        ? substr($safe_response_body, 0, $max_body_length)
        : $safe_response_body;

    // --------------------------------------------------


    $sql = "INSERT INTO tbl_event_callback_log 
            (result_id, callback_url, request_data, response_code, response_body, is_success, attempt_at) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())";

    $stmt = $mysqli->prepare($sql);

    if ($stmt) {
        $response_code_str = (string)$response_code; // int를 string으로 명시적 변환

        // 바인딩 매개변수: resultId(i), callback_url(s), request_data(s), response_code(s), response_body_logged(s), is_success(i)
        $stmt->bind_param("issssi",
            $resultId,
            $callback_url,
            $request_data_json,
            $response_code_str,
            $response_body_logged, // ✨ HTML 엔티티 변환 및 길이 제한된 변수 사용
            $is_success
        );

        if (!$stmt->execute()) {
            error_log("MySQLi Execute Failed for result_id {$resultId}: " . $stmt->error);
        }
        $stmt->close();
    } else {
        error_log("MySQLi Prepare Failed for result_id {$resultId}: " . $mysqli->error);
    }

    return $is_success;
}


// 6. Worker 무한 루프 시작
// -----------------------------------------------------------
echo "Callback Worker started. Monitoring queue: " . QUEUE_NAME . "\n";

while (true) {

    // 💡 1. MySQL 연결 유효성 검사 및 재접속 시도 (가장 중요)
    if (!$mysqli_conn->ping()) {
        error_log("MySQL server has gone away. Attempting to reconnect...");
        if (!connect_mysqli()) {
            error_log("Failed to reconnect to MySQL. Sleeping 10s and retrying loop.");
            sleep(10);
            continue; // 루프 재시작
        }
    }

    // 💡 2. Redis 연결 유효성 검사 및 재접속 시도
    try {
        $message = $redis_conn->blpop(QUEUE_NAME, 0); // 0은 무한정 블로킹
    } catch (\RedisException $e) {
        error_log("BLPOP/Redis Command Failed: " . $e->getMessage() . " Attempting Redis reconnect.");
        if (!connect_redis()) {
            // Redis 재연결 실패 시, 잠시 대기 후 루프 재시작
            sleep(5);
        }
        continue;
    }

    if (!empty($message) && count($message) === 2) {
        $data_json = $message[1];
        $queue_data = json_decode($data_json, true);

        // 유효성 검사 강화
        if ($queue_data === null || !isset($queue_data['data']['result_id']) || !isset($queue_data['callback_url'])) {
            error_log("Worker received invalid or incomplete message: " . $data_json);
            continue;
        }

        // DB 연결은 루프 시작 부분에서 이미 유효성을 검사했으므로 바로 사용
        $result = execute_callback_and_log($queue_data, $mysqli_conn);

        echo "Processed result_id: {$queue_data['data']['result_id']} (Success: {$result})\n";
    }
    // BLPOP은 블로킹 모드이므로 sleep이 필요 없으나, Redis 연결 오류 등에 대비해
    // 루프가 너무 빠르게 돌지 않도록 1초 간격으로 검사하는 방식도 고려할 수 있음.
    // 현재는 BLPOP이 0초 블로킹이므로 무한 루프를 효율적으로 사용합니다.
}