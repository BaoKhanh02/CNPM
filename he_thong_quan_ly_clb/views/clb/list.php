<h2>Danh sách CLB</h2>

<a href="index.php?url=request_clb">Gửi yêu cầu tạo CLB</a>

<table border="1" cellpadding="8">
<tr>
    <th>Tên CLB</th>
    <th>Mô tả</th>
</tr>

<?php foreach($clbs as $clb): ?>
<tr>
    <td><?= $clb['ten_clb'] ?></td>
    <td><?= $clb['mo_ta'] ?></td>
</tr>
<?php endforeach; ?>
</table>