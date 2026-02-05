<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['menu'] = [
    [
        'title' => '계정관리',
        'url' => 'account'
    ],
    [
        'title' => '이벤트',
        'children' => [
            [
                'title' => '등록',
                'url' => 'event/form'
            ],
            [
                'title' => '리스트', 
                'url' => 'list'
            ],
            [
                'title' => '통계',
                'children' => [
                ]
            ],
        ]
    ],
    [
        'title' => '문의하기',
        'url' => 'inquiry'
    ]
];
