<h2>Duyệt sự kiện</h2>

<table border="1" width="100%">
<tr>
    <th>Tên sự kiện</th>
    <th>CLB</th>
    <th>Thời gian</th>
    <th>Hành động</th>
</tr>

<?php if (empty($events)): ?>
<tr>
    <td colspan="4">Không có sự kiện chờ duyệt</td>
</tr>
<?php endif; ?>

<?php foreach ($events as $e): ?>
<tr>
    <td><?= $e['ten_su_kien'] ?></td>
    <td><?= $e['ten_clb'] ?></td>
    <td><?= $e['thoi_gian_bat_dau'] ?></td>
    <td>
        <a style="color:green"
           href="index.php?controller=Admin&action=xuLyDuyetSuKien&id=<?= $e['su_kien_id'] ?>&action_type=approve">
           ✔ Duyệt
        </a> |

        <a style="color:red"
           href="index.php?controller=Admin&action=xuLyDuyetSuKien&id=<?= $e['su_kien_id'] ?>&action_type=reject">
           ✖ Từ chối
        </a>
    </td>
</tr>
<?php endforeach; ?>
</table>