<h2>Yêu cầu tham gia CLB</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Họ tên</th>
    <th>Hành động</th>
</tr>

<?php foreach($requests as $r): ?>
<tr>
    <td><?= $r['ho_ten'] ?></td>
    <td>
        <a href="index.php?url=approve_join&id=<?= $r['yc_id'] ?>">
            Duyệt
        </a>
    </td>
</tr>
<?php endforeach; ?>
</table>