<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    public $data = array(); // 공통 데이터
    private $db_pool = array(); // DB 객체 저장소

    public function __construct() {
        parent::__construct();

        // 공통 helper, library 로드
        $this->load->library('session');
        $this->load->helper(array('common', 'url'));

        // 메뉴 config 로드
        $this->data['menu'] = $this->config->item('menu');
        $this->data['current_path'] = uri_string();

        // 보유하고있는 이벤트 리스트
        if ($this->session->userdata('company_id')) {
            $this->data['event_list'] = $this->db->select('title, event_key')->from('tbl_event')->where("admin_id", $this->session->userdata('admin_id'))->get()->result_array();
        }
        else {
            $subquery_sql = $this->db->select('id')->where('company_id', $this->session->userdata('admin_id'))->get_compiled_select('tbl_admin_user');
            $this->data['event_list'] = $this->db->select('title, event_key')->from('tbl_event')->where("admin_id IN ({$subquery_sql})", NULL, FALSE)->get()->result_array();
        }

        $this->data['event_key_list'] = [];
        foreach ($this->data['event_list'] AS $event) {
            $this->data['event_key_list'][] = $event['event_key'];
        }

        if (count($this->data['event_list']) > 0) {
            foreach ($this->data['menu'] AS $k => $menu) {
                if (isset($menu['children'])) {
                    foreach ($menu['children'] AS $kk => $submenu) {
                        if ($submenu['title'] === '통계') {
                            foreach ($this->data['event_list'] AS $evnet) {
                                $this->data['menu'][$k]['children'][$kk]['children'][] = array(
                                    'title' => $evnet['title'],
                                    'url' => "stat/{$evnet['event_key']}"
                                );
                            }
                        }
                    }
                }
            }
        }
        else {
            foreach ($this->data['menu'] AS $k => $menu) {
                if (isset($menu['children'])) {
                    foreach ($menu['children'] AS $kk => $submenu) {
                        if ($submenu['title'] === '통계') {
                            unset($this->data['menu'][$k]['children'][$kk]);
                        }
                    }
                }
            }
        }

        // 이벤트 타입 로드
        $this->data['event_type'] = $this->config->item('event_type');

        // 통합계정인지 관리자계정인지 체크하기 위해 추가
        $this->data['is_admin'] = ($this->session->userdata('company_id') === NULL)? false:true;
        
        // 기본 site_title
        $raw_title = $this->get_title_from_menu($this->data['menu'], $this->data['current_path']);
        
        $this->data['site_title'] = preg_replace('/<br\s*\/?>/i', ' / ', strip_tags($raw_title, '<br>'));

        // 뷰에서 전역 사용
        $this->load->vars($this->data);
    }

    public function db($name) {
        if (isset($this->db_pool[$name])) {
            return $this->db_pool[$name]; // 이미 연결된 객체 반환
        }

        // DB 연결 후 저장
        $this->db_pool[$name] = $this->load->database($name, TRUE);
        return $this->db_pool[$name];
    }

    /**
     * layout_view
     * header + view + footer
     */
    protected function view($view, $data = array()) {
        $data = array_merge($this->data, $data);

        if ($this->session->userdata('admin_logged_in') != true) redirect('/login');
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer', $data);
    }

    private function get_title_from_menu($menu, $current_path) {
        if (!$current_path) $current_path = 'list';
        foreach ($menu as $item) {
            // 1단 메뉴
            if (isset($item['url']) && $item['url'] === $current_path) {
                return $item['title'];
            }

            // 2단 메뉴
            if (isset($item['children'])) {
                foreach ($item['children'] as $child) {
                    if (isset($child['url']) && $child['url'] === $current_path) {
                        return $child['title'];
                    }

                    // 3단 메뉴
                    if (isset($child['children'])) {
                        foreach ($child['children'] as $subchild) {
                            if (isset($subchild['url']) && $subchild['url'] === $current_path) {
                                return $subchild['title'];
                            }
                        }
                    }
                }
            }
        }

        // 기본값
        return 'My Dashboard';
    }

}
