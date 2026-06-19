<h2 class="page-title">Danh sách lớp học</h2>

<div class="toolbar">
    <div class="search-form">
        <input type="text" class="search-input" placeholder="Tìm theo mã lớp hoặc tên lớp...">
        <button class="btn btn-blue">Tìm kiếm</button>
        <button class="btn btn-white">Đặt lại</button>
    </div>
    <div style="display: flex; align-items: center; gap: 15px;">
        <div>
            <label style="font-size: 14px;">Hiển thị: </label>
            <select onchange="window.location.href='/lophoc/index/' + this.value + '/0'" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
                <option value="5" <?php echo ($limit ?? 5) == 5 ? 'selected' : ''; ?>>5</option>
                <option value="10" <?php echo ($limit ?? 5) == 10 ? 'selected' : ''; ?>>10</option>
                <option value="20" <?php echo ($limit ?? 5) == 20 ? 'selected' : ''; ?>>20</option>
                <option value="50" <?php echo ($limit ?? 5) == 50 ? 'selected' : ''; ?>>50</option>
            </select>
        </div>
        <a href="/lophoc/create" class="btn btn-green">+ Thêm lớp học</a>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>STT</th>
            <th>Mã Lớp</th>
            <th>Tên Lớp</th>
            <th>Ghi chú</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($lophoc as $index => $lop): ?>
            <tr>
                <td><?php echo $index + 1; ?></td>
                <td><span class="badge"><?php echo htmlspecialchars($lop['MaLop']); ?></span></td>
                <td><?php echo htmlspecialchars($lop['TenLop']); ?></td>
                <td><?php echo htmlspecialchars($lop['GhiChu']); ?></td>
                <td> 
                    <div class="action-btns">
                        <a href="/lophoc/edit/<?php echo $lop['id']; ?>" class="btn-edit">Sửa</a>
                        <a href="/lophoc/delete/<?php echo $lop['id']; ?>" class="btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa lớp học này?');">Xoá</a>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="pagination">
    <?php
        $pageSize = $limit ?? 5;
        for($i = 1; $i <= $totalPage; $i++){
            $offset = ($i - 1) * $pageSize;
            echo "<a href='/lophoc/index/$pageSize/$offset'>$i</a>";
        }
    ?>
</div>
