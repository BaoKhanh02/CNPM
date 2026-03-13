<?php
require_once __DIR__ . '/../../models/TheoDoiSuKien.php';
$modelFollow = new TheoDoiSuKien();
$isFollowing = $modelFollow->isFollowing($_SESSION['user']['user_id'], $su_kien['su_kien_id']);
?>

<?php if ($isFollowing) : ?>
    <a href="/he_thong_quan_ly_clb/public/theo-doi/unfollow?id=<?= $su_kien['su_kien_id'] ?>">
        Bỏ theo dõi
    </a>
<?php else : ?>
    <a href="/he_thong_quan_ly_clb/public/theo-doi/follow?id=<?= $su_kien['su_kien_id'] ?>">
        Theo dõi sự kiện
    </a>
<?php endif; ?>