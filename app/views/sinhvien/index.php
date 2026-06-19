<?php 
    // Helper function to generate sort URL
    function buildSortUrl($column, $currentOrderBy, $currentOrderDir, $search) {
        $dir = ($currentOrderBy === $column && $currentOrderDir === 'ASC') ? 'DESC' : 'ASC';
        $url = "?sort=$column&dir=$dir";
        if (!empty($search)) {
            $url .= "&keyword=" . urlencode($search);
        }
        return $url;
    }
?>
        <h2 class="page-title">Danh sách sinh viên</h2>
        
        <div class="toolbar">
            <form action="/sinhvien/index" method="GET" class="search-form">
                <input type="text" name="keyword" class="search-input" placeholder="Tìm mã, họ tên hoặc lớp..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
                <?php if(isset($orderBy)): ?>
                    <input type="hidden" name="sort" value="<?php echo htmlspecialchars($orderBy); ?>">
                    <input type="hidden" name="dir" value="<?php echo htmlspecialchars($orderDir); ?>">
                <?php endif; ?>
                <button type="submit" class="btn btn-blue">Tìm kiếm</button>
                <a href="/sinhvien/index" class="btn btn-white">Đặt lại</a>
            </form>
            <a href="/sinhvien/create" class="btn btn-green">+ Thêm sinh viên</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th><a href="/sinhvien/index<?php echo buildSortUrl('MSSV', $orderBy ?? 'id', $orderDir ?? 'DESC', $search ?? ''); ?>" style="color:white; text-decoration:none;">Mã SV <?php if(isset($orderBy) && $orderBy=='MSSV') echo $orderDir=='ASC'?'▲':'▼'; else echo '↕'; ?></a></th>
                    <th><a href="/sinhvien/index<?php echo buildSortUrl('HoTen', $orderBy ?? 'id', $orderDir ?? 'DESC', $search ?? ''); ?>" style="color:white; text-decoration:none;">Họ tên <?php if(isset($orderBy) && $orderBy=='HoTen') echo $orderDir=='ASC'?'▲':'▼'; else echo '↕'; ?></a></th>
                    <th>Lớp học</th>
                    <th>Giới tính</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($sinhvien)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #888;">
                            Không tìm thấy sinh viên nào phù hợp với từ khóa <strong>"<?php echo htmlspecialchars($search); ?>"</strong>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach($sinhvien as $index => $sv): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><span class="badge"><?php echo htmlspecialchars($sv['MSSV']); ?></span></td>
                            <td><?php echo htmlspecialchars($sv['HoTen']); ?></td>
                            <td><?php echo htmlspecialchars(isset($sv['TenLop']) ? $sv['MaLop'] . ' - ' . $sv['TenLop'] : 'Chưa xếp lớp'); ?></td>
                            <td><?php echo htmlspecialchars($sv['GioiTinh']); ?></td>
                            <td> 
                                <div class="action-btns">
                                    <a href="/sinhvien/edit/<?php echo $sv['id']; ?>" class="btn-edit">Sửa</a>
                                    <a href="/sinhvien/delete/<?php echo $sv['id']; ?>" class="btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?');">Xoá</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="pagination">
            <?php
                $pageSize = 5;
                $searchParam = !empty($search) ? '&keyword=' . urlencode($search) : '';
                $sortParam = isset($orderBy) ? "?sort=$orderBy&dir=$orderDir" : "?sort=id&dir=DESC";
                for($i = 1; $i <= $totalPage; $i++){
                    $offset = ($i - 1) * $pageSize;
                    echo "<a href='/sinhvien/index/$pageSize/$offset$sortParam$searchParam'>$i</a>";
                }
            ?>
        </div>