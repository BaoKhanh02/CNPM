<?php

$router = new Router();

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

$router->get('/', 'AuthController@login');

$router->get('/auth/login', 'AuthController@login');
$router->post('/auth/login', 'AuthController@login');

$router->get('/auth/register', 'AuthController@register');
$router->post('/auth/register', 'AuthController@register');

$router->get('/auth/logout', 'AuthController@logout', ['auth']);


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

$router->get('/dashboard', 'DashboardController@index', ['auth']);


/*
|--------------------------------------------------------------------------
| QUẢN LÝ CLB
|--------------------------------------------------------------------------
*/

$router->get('/clb', 'CLBController@index', ['auth']);
$router->get('/clb/create', 'CLBController@create', ['auth']);
$router->post('/clb/store', 'CLBController@store', ['auth']);
$router->get('/clb/detail/{id}', 'CLBController@detail', ['auth']);
$router->get('/clb/edit/{id}', 'CLBController@edit', ['auth']);
$router->post('/clb/update/{id}', 'CLBController@update', ['auth']);
$router->get('/clb/delete/{id}', 'CLBController@delete', ['auth']);


/*
|--------------------------------------------------------------------------
| THÀNH VIÊN CLB
|--------------------------------------------------------------------------
*/

$router->get('/thanh-vien/{id}', 'ThanhVienController@list', ['auth']);
$router->get('/thanh-vien/yeu-cau/{id}', 'ThanhVienController@yeuCau', ['auth']);
$router->post('/thanh-vien/duyet/{id}', 'ThanhVienController@duyet', ['auth']);
$router->get('/thanh-vien/xoa/{id}', 'ThanhVienController@xoa', ['auth']);


/*
|--------------------------------------------------------------------------
| SỰ KIỆN
|--------------------------------------------------------------------------
*/

$router->get('/su-kien', 'SuKienController@index', ['auth']);
$router->get('/su-kien/create', 'SuKienController@create', ['auth']);
$router->post('/su-kien/store', 'SuKienController@store', ['auth']);
$router->get('/su-kien/detail/{id}', 'SuKienController@detail', ['auth']);
$router->get('/su-kien/dangky/{id}', 'SuKienController@dangKy', ['auth']);
$router->post('/su-kien/luu-dang-ky/{id}', 'SuKienController@luuDangKy', ['auth']);
$router->get('/su-kien/delete/{id}', 'SuKienController@delete', ['auth']);


/*
|--------------------------------------------------------------------------
| TÀI CHÍNH
|--------------------------------------------------------------------------
*/

$router->get('/tai-chinh/{id}', 'TaiChinhController@list', ['auth']);
$router->get('/tai-chinh/create/{id}', 'TaiChinhController@create', ['auth']);
$router->post('/tai-chinh/store', 'TaiChinhController@store', ['auth']);
$router->get('/tai-chinh/delete/{id}', 'TaiChinhController@delete', ['auth']);


/*
|--------------------------------------------------------------------------
| THÔNG BÁO
|--------------------------------------------------------------------------
*/

$router->get('/thong-bao', 'ThongBaoController@list', ['auth']);
$router->post('/thong-bao/store', 'ThongBaoController@store', ['auth']);
$router->get('/thong-bao/read/{id}', 'ThongBaoController@read', ['auth']);
$router->get('/thong-bao/delete/{id}', 'ThongBaoController@delete', ['auth']);


/*
|--------------------------------------------------------------------------
| THEO DÕI
|--------------------------------------------------------------------------
*/

$router->get('/theo-doi', 'TheoDoiController@myFollowed', ['auth']);
$router->get('/theo-doi/follow', 'TheoDoiController@follow', ['auth']);
$router->get('/theo-doi/unfollow', 'TheoDoiController@unfollow', ['auth']);


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

$router->get('/admin/duyet-clb', 'AdminController@duyetCLB', ['auth','admin']);
$router->post('/admin/duyet-clb/{id}', 'AdminController@xuLyDuyetCLB', ['auth','admin']);

$router->get('/admin/duyet-su-kien', 'AdminController@duyetSuKien', ['auth','admin']);
$router->post('/admin/duyet-su-kien/{id}', 'AdminController@xuLyDuyetSuKien', ['auth','admin']);


/*
|--------------------------------------------------------------------------
| ERROR PAGES
|--------------------------------------------------------------------------
*/

$router->get('/403', function () {
    echo "403 - Forbidden";
});

$router->get('/404', function () {
    echo "404 - Page Not Found";
});


/*
|--------------------------------------------------------------------------
| DISPATCH
|--------------------------------------------------------------------------
*/

$router->dispatch();