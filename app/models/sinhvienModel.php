<?php
    require_once '../app/core/DB.php';
    class sinhvienModel {
        private $conn;
        public function __construct() {
            $this -> conn = ConnectDB::Connect();
        }

        public function getAllSinhvien() {
            $query = "SELECT * FROM sinhvien";
            $stmt = $this -> conn -> prepare($query);
            $stmt -> execute();
            return $stmt -> fetchAll(PDO::FETCH_ASSOC);
        }
        public function create($HoTen, $GioiTinh, $MSSV, $id_lophoc = null) {
            $query = "INSERT INTO sinhvien (HoTen, GioiTinh, MSSV, id_lophoc) VALUES (:HoTen, :GioiTinh, :MSSV, :id_lophoc)";
            $stmt = $this -> conn -> prepare($query);
            $stmt -> bindParam(':HoTen', $HoTen);
            $stmt -> bindParam(':GioiTinh', $GioiTinh);
            $stmt -> bindParam(':MSSV', $MSSV);
            $stmt -> bindParam(':id_lophoc', $id_lophoc);
            try {
                return $stmt -> execute();
            } catch (PDOException $e) {
                return false;
            }
        }
        public function paging ($limit = 5, $offset = 0, $search = '', $orderBy = 'id', $orderDir = 'DESC'){
            $searchParam = '%' . $search . '%';
            
            // Validate orderBy and orderDir to prevent SQL injection
            $allowedOrderBy = ['id', 'MSSV', 'HoTen', 'TenLop'];
            if (!in_array($orderBy, $allowedOrderBy)) {
                $orderBy = 'id';
            }
            $orderDir = strtoupper($orderDir) === 'ASC' ? 'ASC' : 'DESC';

            $query = "SELECT sinhvien.*, lophoc.TenLop, lophoc.MaLop FROM sinhvien LEFT JOIN lophoc ON sinhvien.id_lophoc = lophoc.id ";
            if (!empty($search)) {
                $query .= "WHERE sinhvien.HoTen LIKE :search OR sinhvien.MSSV LIKE :search OR lophoc.TenLop LIKE :search OR lophoc.MaLop LIKE :search ";
            }
            $query .= "ORDER BY $orderBy $orderDir LIMIT :limit OFFSET :offset";
            
            $stmt = $this -> conn -> prepare($query);
            if (!empty($search)) {
                $stmt -> bindParam(':search', $searchParam, PDO::PARAM_STR);
            }
            $stmt -> bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt -> bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt -> execute();
            $result = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            
            //Tính tổng số bản ghi
            $countQuery = "SELECT COUNT(*) FROM sinhvien LEFT JOIN lophoc ON sinhvien.id_lophoc = lophoc.id ";
            if (!empty($search)) {
                $countQuery .= "WHERE sinhvien.HoTen LIKE :search OR sinhvien.MSSV LIKE :search OR lophoc.TenLop LIKE :search OR lophoc.MaLop LIKE :search ";
            }
            $stmtCount = $this->conn->prepare($countQuery);
            if (!empty($search)) {
                $stmtCount -> bindParam(':search', $searchParam, PDO::PARAM_STR);
            }
            $stmtCount->execute();
            $totalRecord = $stmtCount -> fetchColumn();

            $totalPage = ceil($totalRecord / $limit);
            
            return ['sinhvien' => $result, 'totalPage' => (int) $totalPage];
        }

        public function getSinhvienById($id) {
            $query = "SELECT * FROM sinhvien WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function update($id, $HoTen, $GioiTinh, $MSSV, $id_lophoc = null) {
            $query = "UPDATE sinhvien SET HoTen = :HoTen, GioiTinh = :GioiTinh, MSSV = :MSSV, id_lophoc = :id_lophoc WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':HoTen', $HoTen);
            $stmt->bindParam(':GioiTinh', $GioiTinh);
            $stmt->bindParam(':MSSV', $MSSV);
            $stmt->bindParam(':id_lophoc', $id_lophoc);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            try {
                return $stmt->execute();
            } catch (PDOException $e) {
                return false;
            }
        }

        public function delete($id) {
            $query = "DELETE FROM sinhvien WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        }
    }
    
?>