<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// XSS 방지
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function xmp($vars) {
    echo "<xmp style='background-color: #ddd;'>";
    print_r($vars);
    echo "</xmp>";
}

// 디버깅 출력
function dd($var) {
    echo '<pre>';
    print_r($var);
    echo '</pre>';
    exit;
}

function check_active($item, $current_path) {
    $current_path = trim($current_path, '/');

    if (isset($item['url'])) {
        $item_url = trim($item['url'], '/');
        if ($item_url === $current_path) return true;
        if ($item_url !== '' && strpos($current_path, $item_url . '/') === 0) return true;
    }

    if (isset($item['children']) && is_array($item['children'])) {
        foreach ($item['children'] as $child) {
            if (check_active($child, $current_path)) return true;
        }
    }

    return false;
}

function getNearDate($date, $format = 'day') {  // format - day: Ymd, month: Ym, year: Y
    $data = array();

    if ($format == 'day') {
        $timestamp = strtotime($date);
        $data['prev_date'] = date('Y-m-d', strtotime('-1 day', $timestamp));
        $data['next_date'] = date('Y-m-d', strtotime('+1 day', $timestamp));
    }
    else if ($format == 'month') {
        $timestamp = strtotime($date . '-01'); // 일자를 붙여야 strtotime 가능
        $data['prev_date'] = date('Y-m', strtotime('-1 month', $timestamp));
        $data['next_date'] = date('Y-m', strtotime('+1 month', $timestamp));
    }
    else if ($format == 'year') {
        $timestamp = strtotime($date . '-01-01');
        $data['prev_date'] = date('Y', strtotime('-1 year', $timestamp));
        $data['next_date'] = date('Y', strtotime('+1 year', $timestamp));
    }

    return $data;
}

function get_korean_weekday($date) {
    $week = array('일', '월', '화', '수', '목', '금', '토');
    $day_index = date('w', strtotime($date)); // 0(일)~6(토)
    return $week[$day_index];
}

function get_day_color($date) {
    $weekday = get_korean_weekday($date);

    $CI = get_instance();

    $class = "";
    if ($weekday == '토') {
        $class = "saturday";
    }
    else if ($weekday == '일') {
        $class = "sunday";
    }
    else if (isset($CI->holidays[$date])) {
        $class = "sunday";
    }

    return $class;
}

function uuid() {
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}