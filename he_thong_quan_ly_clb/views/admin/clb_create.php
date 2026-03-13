<h2>Thêm CLB</h2>

<form method="POST" action="index.php?url=admin&action=storeCLB">
    <label>Tên CLB</label><br>
    <input type="text" name="ten_clb" required><br><br>

    <label>Mô tả</label><br>
    <textarea name="mo_ta"></textarea><br><br>

    <label>Lĩnh vực</label><br>
    <input type="text" name="linh_vuc"><br><br>

    <label>Trạng thái</label><br>
    <select name="trang_thai">
        <option value="dang_hoat_dong">Đang hoạt động</option>
        <option value="tam_ngung">Tạm ngưng</option>
        <option value="cho_duyet">Chờ duyệt</option>
    </select><br><br>

    <button type="submit">Lưu</button>
</form>