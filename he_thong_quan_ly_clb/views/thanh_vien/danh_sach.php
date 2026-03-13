<h2>Danh sách thành viên</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Họ tên</th>
    <th>Vai trò</th>
    <th>Phân quyền</th>
</tr>

<?php foreach($members as $m): ?>
<tr>
    <td><?= $m['ho_ten'] ?></td>
    <td><?= $m['vai_tro'] ?></td>
    <td>
        <a href="index.php?url=phan_quyen&tv_id=<?= $m['tv_id'] ?>&role=pho_chu_nhiem">Phó CN</a> |
        <a href="index.php?url=phan_quyen&tv_id=<?= $m['tv_id'] ?>&role=thanh_vien">Thành viên</a>
    </td>
</tr>
<?php endforeach; ?>
</table>