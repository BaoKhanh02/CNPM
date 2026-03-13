<h2>Quản lý tài chính</h2>

<a href="/tai-chinh/create/<?= $clb_id ?>" class="btn btn-primary">Thêm khoản</a>

<h3>Tổng thu: <?= number_format($tong_thu) ?> đ</h3>
<h3>Tổng chi: <?= number_format($tong_chi) ?> đ</h3>
<h3>Số dư: <?= number_format($so_du) ?> đ</h3>

<table border="1" width="100%">
    <tr>
        <th>Loại</th>
        <th>Số tiền</th>
        <th>Mô tả</th>
        <th>Người tạo</th>
        <th>Thời gian</th>
        <th>Hóa đơn</th>
    </tr>

    <?php foreach($list as $item): ?>
    <tr>
        <td><?= strtoupper($item['loai']) ?></td>
        <td><?= number_format($item['so_tien']) ?> đ</td>
        <td><?= $item['mo_ta'] ?></td>
        <td><?= $item['ho_ten'] ?></td>
        <td><?= $item['thoi_gian'] ?></td>
        <td>
            <?php if($item['tep_hoa_don']): ?>
                <a href="/public/uploads/<?= $item['tep_hoa_don'] ?>" target="_blank">Xem</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>