<?php
require_once '../app/core/Controller.php';
class sinhvien extends Controller {
    public function index($limit = 5, $offset = 0) {
        $search = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $orderBy = isset($_GET['sort']) ? $_GET['sort'] : 'id';
        $orderDir = isset($_GET['dir']) ? $_GET['dir'] : 'DESC';

        $sinhvienModel = $this->model('sinhvienModel');
        $result = $sinhvienModel -> paging($limit, $offset, $search, $orderBy, $orderDir);
        $sinhvien = $result['sinhvien'];
        $totalPage = $result['totalPage'];
        //gọi view và truyền dữ liệu
        $this -> view('sinhvien/index', [
            'sinhvien' => $sinhvien, 
            'totalPage' => $totalPage, 
            'search' => $search,
            'orderBy' => $orderBy,
            'orderDir' => $orderDir,
            'limit' => $limit
        ], 'Danh sách sinh viên');
    }

    public function create() {
        $lophocModel = $this->model('lophocModel');
        $dsLophoc = $lophocModel->getAllLophoc();
        $this->view('sinhvien/create', ['dsLophoc' => $dsLophoc], 'Thêm sinh viên');
    }

    public function store() {
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $HoTen = $_POST['HoTen'] ?? '';
            $GioiTinh = $_POST['GioiTinh'] ?? '';
            $MSSV = $_POST['MSSV'] ?? '';
            $id_lophoc = !empty($_POST['id_lophoc']) ? $_POST['id_lophoc'] : null;

            $sinhvienModel = $this->model('sinhvienModel');
            $result = $sinhvienModel->create($HoTen, $GioiTinh, $MSSV, $id_lophoc);
            if ($result) {
                header('Location: /sinhvien/index');
                exit();
            } else {
                echo "<script>alert('Lỗi: Thêm sinh viên thất bại! Có thể MSSV đã tồn tại.'); window.history.back();</script>";
            }
        }
    }

    public function edit($id) {
        $sinhvienModel = $this->model('sinhvienModel');
        $sinhvien = $sinhvienModel->getSinhvienById($id);
        if ($sinhvien) {
            $lophocModel = $this->model('lophocModel');
            $dsLophoc = $lophocModel->getAllLophoc();
            $this->view('sinhvien/edit', ['sinhvien' => $sinhvien, 'dsLophoc' => $dsLophoc], 'Sửa sinh viên');
        } else {
            echo "Không tìm thấy sinh viên!";
        }
    }

    public function update($id) {
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $HoTen = $_POST['HoTen'] ?? '';
            $GioiTinh = $_POST['GioiTinh'] ?? '';
            $MSSV = $_POST['MSSV'] ?? '';
            $id_lophoc = !empty($_POST['id_lophoc']) ? $_POST['id_lophoc'] : null;

            $sinhvienModel = $this->model('sinhvienModel');
            $result = $sinhvienModel->update($id, $HoTen, $GioiTinh, $MSSV, $id_lophoc);
            if ($result) {
                header('Location: /sinhvien/index');
                exit();
            } else {
                echo "<script>alert('Lỗi: Cập nhật thất bại! Có thể MSSV đã tồn tại.'); window.history.back();</script>";
            }
        }
    }

    public function delete($id) {
        $sinhvienModel = $this->model('sinhvienModel');
        $result = $sinhvienModel->delete($id);
        if ($result) {
            header('Location: /sinhvien/index');
            exit();
        } else {
            echo "Lỗi khi xóa sinh viên!";
        }
    }
}