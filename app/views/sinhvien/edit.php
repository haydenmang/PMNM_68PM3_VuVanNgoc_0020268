<div class="container" style="max-width: 500px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2 class="page-title" style="text-align: center; margin-top: 0;">Sửa sinh viên</h2>
    <form action="/sinhvien/update/<?php echo $sinhvien['id']; ?>" method="POST">
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="MSSV" style="display: block; margin-bottom: 5px; font-weight: 600;">MSSV:</label>
            <input type="text" id="MSSV" name="MSSV" value="<?php echo htmlspecialchars($sinhvien['MSSV']); ?>" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
        </div>
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="HoTen" style="display: block; margin-bottom: 5px; font-weight: 600;">Họ tên:</label>
            <input type="text" id="HoTen" name="HoTen" value="<?php echo htmlspecialchars($sinhvien['HoTen']); ?>" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label for="id_lophoc" style="display: block; margin-bottom: 5px; font-weight: 600;">Lớp học:</label>
            <select id="id_lophoc" name="id_lophoc" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
                <option value="">Chọn lớp học</option>
                <?php foreach ($dsLophoc as $lop): ?>
                    <option value="<?php echo $lop['id']; ?>" <?php echo ($sinhvien['id_lophoc'] == $lop['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($lop['TenLop']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="GioiTinh" style="display: block; margin-bottom: 5px; font-weight: 600;">Giới tính:</label>
            <select id="GioiTinh" name="GioiTinh" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
                <option value="">Chọn giới tính</option>
                <option value="Nam" <?php echo ($sinhvien['GioiTinh'] === 'Nam') ? 'selected' : ''; ?>>Nam</option>
                <option value="Nữ" <?php echo ($sinhvien['GioiTinh'] === 'Nữ') ? 'selected' : ''; ?>>Nữ</option>
                <option value="Khác" <?php echo ($sinhvien['GioiTinh'] === 'Khác') ? 'selected' : ''; ?>>Khác</option>
            </select>
        </div>

        <button type="submit" class="btn btn-green" style="width: 100%; padding: 10px; margin-top: 10px; font-size: 16px;">Lưu thay đổi</button>
        <a href="/sinhvien/index" class="btn btn-white" style="display: block; width: 100%; text-align: center; margin-top: 10px; padding: 10px; box-sizing: border-box;">Quay lại danh sách</a>
    </form>
</div>
