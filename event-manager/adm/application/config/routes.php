<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
// =========================================================================
// 1. Inquiry 컨트롤러 라우트 (최우선 순위)
// =========================================================================

// Inquiry 컨트롤러를 admin/$1 규칙보다 먼저 실행되도록 명시적으로 정의합니다.
$route['inquiry']                       = 'Inquiry/index';
$route['inquiry/detail/(:num)']         = 'Inquiry/detail/$1';
$route['inquiry/save_reply/(:num)']     = 'Inquiry/save_reply/$1';

// [신규 추가] 고객용 문의 등록 라우트
$route['inquiry/write']                 = 'Inquiry/write';
$route['inquiry/submit']                = 'Inquiry/submit';



// =========================================================================
// 2. 기존 Admin 컨트롤러 라우트
// =========================================================================

$route['default_controller'] = 'admin/list';
$route['stat/(:any)'] = 'admin/stat/$1';
$route['verify/(:any)'] = 'admin/verify/$1';
$route['register'] = 'admin/register';
$route['register_do'] = 'admin/register_do';
$route['register_wait'] = 'admin/register_wait';
$route['(:any)'] = 'admin/$1'; // Catch-all: Inquiry로 시작하지 않는 모든 경로는 admin으로 라우팅됩니다.


// =========================================================================
// 3. 기타 기본 설정
// =========================================================================

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;