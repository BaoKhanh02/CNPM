<h2>Thông báo của bạn</h2>

<table border="1" width="100%">
    <tr>
        <th>Tiêu đề</th>
        <th>Nội dung</th>
        <th>Thời gian</th>
        <th>Trạng thái</th>
        <th></th>
    </tr>

    <?php foreach($list as $item): ?>
    <tr style="<?= $item['da_doc'] ? '' : 'background:#ffecec' ?>">
        <td><?= $item['tieu_de'] ?></td>
        <td><?= $item['noi_dung'] ?></td>
        <td><?= $item['thoi_gian'] ?></td>
        <td><?= $item['da_doc'] ? 'Đã đọc' : 'Chưa đọc' ?></td>
        <td>
            <?php if(!$item['da_doc']): ?>
                <a href="/thong-bao/read/<?= $item['thong_bao_id'] ?>">Đánh dấu đọc</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>