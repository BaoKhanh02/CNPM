<h2>Sự kiện bạn đang theo dõi</h2>

<?php if (empty($events)) : ?>
    <p>Bạn chưa theo dõi sự kiện nào.</p>
<?php else : ?>
    <ul>
        <?php foreach ($events as $event) : ?>
            <li>
                <a href="/he_thong_quan_ly_clb/public/su-kien/detail?id=<?= $event['su_kien_id'] ?>">
                    <?= $event['ten_su_kien'] ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>