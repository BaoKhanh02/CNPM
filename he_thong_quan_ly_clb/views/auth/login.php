<?php require_once "../views/layouts_auth/auth_header.php"; ?>

<div class="auth-card">
    <h2>Đăng nhập</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" action="/he_thong_quan_ly_clb/public/auth/login">
        <input type="text" 
               name="ten_dang_nhap" 
               placeholder="Tên đăng nhập" 
               required>

        <input type="password" 
               name="mat_khau" 
               placeholder="Mật khẩu" 
               required>

        <button type="submit">Đăng nhập</button>
    </form>

    <div class="auth-link">
        <a href="/he_thong_quan_ly_clb/public/auth/register">Đăng ký</a>
    </div>
</div>

<?php require_once "../views/layouts_auth/auth_footer.php"; ?>