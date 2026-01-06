<?php
class PerawatanController extends Controller {
    private $perawatanModel;
    private $hewanModel;
    
    public function __construct() {
        $this->perawatanModel = $this->model('PerawatanModel');
        $this->hewanModel = $this->model('HewanModel');
        // Cek login tanpa session_start()
        $this->checkLogin();
    }
    
    private function checkLogin() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }
    
    public function index() {
        $data['perawatan'] = $this->perawatanModel->getAllPerawatan();
        $data['title'] = 'Data Perawatan Hewan';
        $this->view('perawatan/index', $data);
    }
    
    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'hewan_id' => $_POST['hewan_id'],
                'tanggal_masuk' => $_POST['tanggal_masuk'],
                'tanggal_keluar' => $_POST['tanggal_keluar'] ?? null,
                'diagnosa' => $_POST['diagnosa'],
                'pengobatan' => $_POST['pengobatan'],
                'biaya' => $_POST['biaya'],
                'status' => $_POST['status']
            ];
            
            if($this->perawatanModel->tambahPerawatan($data)) {
                $_SESSION['flash'] = [
                    'message' => 'Data perawatan berhasil ditambahkan!',
                    'type' => 'success'
                ];
                header('Location: ' . BASEURL . '/perawatan');
                exit;
            } else {
                $data['hewan'] = $this->hewanModel->getAllHewan();
                $data['title'] = 'Tambah Perawatan';
                $data['error'] = 'Gagal menambahkan data perawatan';
                $this->view('perawatan/create', $data);
            }
        } else {
            $data['hewan'] = $this->hewanModel->getAllHewan();
            $data['title'] = 'Tambah Perawatan';
            $this->view('perawatan/create', $data);
        }
    }
    
    public function updateStatus($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $status = $_POST['status'];
            $tanggal_keluar = $_POST['tanggal_keluar'] ?? null;
            
            if($this->perawatanModel->updateStatus($id, $status, $tanggal_keluar)) {
                $_SESSION['flash'] = [
                    'message' => 'Status perawatan berhasil diupdate!',
                    'type' => 'success'
                ];
            } else {
                $_SESSION['flash'] = [
                    'message' => 'Gagal mengupdate status',
                    'type' => 'danger'
                ];
            }
            header('Location: ' . BASEURL . '/perawatan');
            exit;
        }
    }
}
?>