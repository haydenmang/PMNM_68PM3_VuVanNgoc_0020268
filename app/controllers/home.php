<?php
class home{
    public function index(){
        $viewname = 'home/index';
        $title = 'Trang chủ';
        require_once '../app/views/layout/masterlayout.php';
    }
    public function login(){
        require_once '../app/views/home/login.php';
    }
}

?>