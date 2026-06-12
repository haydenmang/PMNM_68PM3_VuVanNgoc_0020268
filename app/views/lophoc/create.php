<div class="container" style="max-width: 500px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2 class="page-title" style="text-align: center; margin-top: 0;">Thêm lớp học</h2>
    <form action="/lophoc/store" method="POST">
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="MaLop" style="display: block; margin-bottom: 5px; font-weight: 600;">Mã Lớp:</label>
            <input type="text" id="MaLop" name="MaLop" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
        </div>
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="TenLop" style="display: block; margin-bottom: 5px; font-weight: 600;">Tên Lớp:</label>
            <input type="text" id="TenLop" name="TenLop" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
        </div>
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="GhiChu" style="display: block; margin-bottom: 5px; font-weight: 600;">Ghi chú:</label>
            <textarea id="GhiChu" name="GhiChu" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; resize: vertical;"></textarea>
        </div>

        <button type="submit" class="btn btn-green" style="width: 100%; padding: 10px; margin-top: 10px; font-size: 16px;">Thêm lớp học</button>
        <a href="/lophoc/index" class="btn btn-white" style="display: block; width: 100%; text-align: center; margin-top: 10px; padding: 10px; box-sizing: border-box;">Quay lại danh sách</a>
    </form>
</div>
