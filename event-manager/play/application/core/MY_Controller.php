<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    public $data = array(); // 공통 데이터
    private $db_pool = array(); // DB 객체 저장소

    public function __construct() {
        parent::__construct();

//        // 공통 helper, library 로드
//        $this->load->helper(array('common', 'url'));
//
//        // 메뉴 config 로드
//        $this->data['current_path'] = uri_string();
//
//        // 뷰에서 전역 사용
//        $this->load->vars($this->data);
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
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer', $data);
    }

}
