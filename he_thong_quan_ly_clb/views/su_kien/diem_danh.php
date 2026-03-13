<h2>Điểm danh sự kiện</h2>

<table border="1" width="100%">
<tr>
    <th>Họ tên</th>
    <th>Trạng thái</th>
    <th>Hành động</th>
</tr>

<?php foreach ($list as $tv): ?>
<tr>
    <td><?= $tv['ho_ten'] ?></td>
    <td>
        <?= $tv['da_diem_danh'] ? "Đã điểm danh" : "Chưa điểm danh" ?>
    </td>
    <td>
        <?php if (!$tv['da_diem_danh']): ?>
        <form method="POST" action="index.php?controller=SuKien&action=xuLyDiemDanh">
            <input type="hidden" name="su_kien_id" value="<?= $su_kien_id ?>">
            <input type="hidden" name="tv_id" value="<?= $tv['tv_id'] ?>">
            <button type="submit">Điểm danh</button>
        </form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>