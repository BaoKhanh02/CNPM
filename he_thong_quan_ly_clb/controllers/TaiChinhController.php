<?php
require_once "models/TaiChinh.php";

class TaiChinhController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new TaiChinh();
    }

    // Danh sách tài chính
    public function list($clb_id)
    {
        $data['list'] = $this->model->getByCLB($clb_id);
        $data['tong_thu'] = $this->model->tongThu($clb_id);
        $data['tong_chi'] = $this->model->tongChi($clb_id);
        $data['so_du'] = $data['tong_thu'] - $data['tong_chi'];
        $data['clb_id'] = $clb_id;

        $this->view("tai_chinh/list", $data);
    }

    // Form thêm
    public function create($clb_id)
    {
        $this->view("tai_chinh/create", ['clb_id' => $clb_id]);
    }

    // Lưu dữ liệu
    public function store()
    {
        $uploadPath = null;

        if (!empty($_FILES['tep_hoa_don']['name'])) {
            $uploadDir = "public/uploads/";
            $fileName = time() . "_" . $_FILES['tep_hoa_don']['name'];
            move_uploaded_file($_FILES['tep_hoa_don']['tmp_name'], $uploadDir . $fileName);
            $uploadPath = $fileName;
        }

        $this->model->create([
            'clb_id' => $_POST['clb_id'],
            'so_tien' => $_POST['so_tien'],
            'loai' => $_POST['loai'],
            'mo_ta' => $_POST['mo_ta'],
            'nguoi_tao' => $_SESSION['user']['user_id'],
            'tep_hoa_don' => $uploadPath
        ]);

        header("Location: /tai-chinh/list/" . $_POST['clb_id']);
    }
}