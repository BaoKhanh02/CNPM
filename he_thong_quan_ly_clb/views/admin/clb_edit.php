<h2>Sửa CLB</h2>

<form method="POST" action="index.php?url=admin&action=updateCLB">
    <input type="hidden" name="clb_id" value="<?= $clb['clb_id'] ?>">

    <label>Tên CLB</label><br>
    <input type="text" name="ten_clb"
           value="<?= htmlspecialchars($clb['ten_clb']) ?>" required><br><br>

    <label>Mô tả</label><br>
    <textarea name="mo_ta"><?= htmlspecialchars($clb['mo_ta']) ?></textarea><br><br>

    <label>Lĩnh vực</label><br>
    <input type="text" name="linh_vuc"
           value="<?= htmlspecialchars($clb['linh_vuc']) ?>"><br><br>

    <label>Trạng thái</label><br>
    <select name="trang_thai">
        <option value="dang_hoat_dong" <?= $clb['trang_thai']=='dang_hoat_dong'?'selected':'' ?>>Đang hoạt động</option>
        <option value="tam_ngung" <?= $clb['trang_thai']=='tam_ngung'?'selected':'' ?>>Tạm ngưng</option>
        <option value="cho_duyet" <?= $clb['trang_thai']=='cho_duyet'?'selected':'' ?>>Chờ duyệt</option>
    </select><br><br>

    <button type="submit">Cập nhật</button>
</form>