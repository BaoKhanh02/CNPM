<h2>Thêm khoản thu / chi</h2>

<form method="POST" action="/tai-chinh/store" enctype="multipart/form-data">
    <input type="hidden" name="clb_id" value="<?= $clb_id ?>">

    <label>Số tiền:</label>
    <input type="number" name="so_tien" required>

    <label>Loại:</label>
    <select name="loai">
        <option value="thu">Thu</option>
        <option value="chi">Chi</option>
    </select>

    <label>Mô tả:</label>
    <textarea name="mo_ta"></textarea>

    <label>Upload hóa đơn:</label>
    <input type="file" name="tep_hoa_don">

    <button type="submit">Lưu</button>
</form>