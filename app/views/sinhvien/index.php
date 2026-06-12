        <h2 class="page-title">Danh sách sinh viên</h2>
        
        <div class="toolbar">
            <div class="search-form">
                <input type="text" class="search-input" placeholder="Tìm theo mã sinh viên hoặc tên sinh viên...">
                <button class="btn btn-blue">Tìm kiếm</button>
                <button class="btn btn-white">Đặt lại</button>
            </div>
            <a href="/sinhvien/create" class="btn btn-green">+ Thêm sinh viên</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Lớp học</th>
                    <th>Giới tính</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($sinhvien as $index => $sv): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><span class="badge"><?php echo htmlspecialchars($sv['MSSV']); ?></span></td>
                        <td><?php echo htmlspecialchars($sv['HoTen']); ?></td>
                        <td><?php echo htmlspecialchars($sv['TenLop'] ?? 'Chưa xếp lớp'); ?></td>
                        <td><?php echo htmlspecialchars($sv['GioiTinh']); ?></td>
                        <td> 
                            <div class="action-btns">
                                <a href="/sinhvien/edit/<?php echo $sv['id']; ?>" class="btn-edit">Sửa</a>
                                <a href="/sinhvien/delete/<?php echo $sv['id']; ?>" class="btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?');">Xoá</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="pagination">
            <?php
                $pageSize = 5;
                for($i = 1; $i <= $totalPage; $i++){
                    $offset = ($i - 1) * $pageSize;
                    echo "<a href='/sinhvien/index/$pageSize/$offset'>$i</a>";
                }
            ?>
        </div>