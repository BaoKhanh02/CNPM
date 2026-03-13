<h2>Duyệt yêu cầu tạo CLB</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Tên CLB</th>
    <th>Mô tả</th>
    <th>Hành động</th>
</tr>

<?php foreach($requests as $r): ?>
<tr>
    <td><?= $r['ten_clb'] ?></td>
    <td><?= $r['mo_ta'] ?></td>
    <td>
        <a href="index.php?url=approve_clb&id=<?= $r['yeu_cau_id'] ?>">
            Duyệt
        </a>
    </td>
</tr>
<?php endforeach; ?>
</table>