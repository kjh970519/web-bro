<?php
$config['protocol'] = 'smtp';
$config['smtp_host'] = 'ssl://smtp.gmail.com';
$config['smtp_port'] = 465;
$config['smtp_user'] = 'winplug.no.reply@gmail.com';   // Gmail 주소
$config['smtp_pass'] = 'sjghkehsrytpkmvg'; // 16자리 앱 비밀번호
$config['charset'] = 'utf-8';
$config['mailtype'] = 'html';
$config['newline'] = "\r\n";
$config['smtp_timeout'] = 10;

$config['smtp_conn_options'] = array(
    'ssl' => array(
        'verify_peer'      => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
    )
);