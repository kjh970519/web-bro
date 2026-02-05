<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Redis Connection Settings
|--------------------------------------------------------------------------
| Used by both Redis Cache driver and Redis Session driver (when config is not specified in config.php)
*/
$config['socket_type'] = 'tcp';
// 🚨 호스트 이름을 도커 서비스 이름 'redis'로 변경
$config['host'] = 'redis'; 
$config['password'] = NULL;
$config['port'] = 6379;
$config['timeout'] = 0;

// 세션 드라이버가 이 설정을 사용하도록 하려면 아래의 주석을 해제할 수 있습니다.
// $config['path'] = '';