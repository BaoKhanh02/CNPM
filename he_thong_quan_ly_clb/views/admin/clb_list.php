<h2>Danh sách CLB</h2>

<a href="index.php?url=admin&action=createCLB">➕ Thêm CLB</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Tên CLB</th>
        <th>Lĩnh vực</th>
        <th>Trạng thái</th>
        <th>Hành động</th>
    </tr>

    <?php foreach ($clbs as $clb): ?>
        <tr>
            <td><?= $clb['clb_id'] ?></td>
            <td><?= htmlspecialchars($clb['ten_clb']) ?></td>
            <td><?= htmlspecialchars($clb['linh_vuc']) ?></td>
            <td><?= $clb['trang_thai'] ?></td>
            <td>
                <a href="index.php?url=admin&action=editCLB&id=<?= $clb['clb_id'] ?>">Sửa</a> |
                <a href="index.php?url=admin&action=deleteCLB&id=<?= $clb['clb_id'] ?>"
                   onclick="return confirm('Bạn có chắc muốn xóa?')">
                   Xóa
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>