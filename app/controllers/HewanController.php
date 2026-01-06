<?php
class HewanController extends Controller {
    private $hewanModel;
    
    public function __construct() {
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
        $keyword = $_GET['search'] ?? '';
        
        if($keyword) {
            $data['hewan'] = $this->hewanModel->searchHewan($keyword);
        } else {
            $data['hewan'] = $this->hewanModel->getAllHewan();
        }
        
        $data['title'] = 'Data Hewan';
        $data['keyword'] = $keyword;
        
        $this->view('hewan/index', $data);
    }
    
    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $foto = $this->uploadFoto();
            
            $data = [
                'nama' => $_POST['nama'],
                'jenis' => $_POST['jenis'],
                'spesies' => $_POST['spesies'],
                'jenis_kelamin' => $_POST['jenis_kelamin'],
                'tanggal_lahir' => $_POST['tanggal_lahir'],
                'tanggal_masuk' => $_POST['tanggal_masuk'],
                'kondisi' => $_POST['kondisi'],
                'foto' => $foto,
                'deskripsi' => $_POST['deskripsi']
            ];
            
            if($this->hewanModel->tambahHewan($data)) {
                $_SESSION['flash'] = [
                    'message' => 'Hewan berhasil ditambahkan!',
                    'type' => 'success'
                ];
                header('Location: ' . BASEURL . '/hewan');
                exit;
            } else {
                $data['error'] = 'Gagal menambahkan hewan';
                $data['title'] = 'Tambah Hewan';
                $this->view('hewan/create', $data);
            }
        } else {
            $data['title'] = 'Tambah Hewan';
            $this->view('hewan/create', $data);
        }
    }
    
    public function edit($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $id,
                'nama' => $_POST['nama'],
                'jenis' => $_POST['jenis'],
                'spesies' => $_POST['spesies'],
                'jenis_kelamin' => $_POST['jenis_kelamin'],
                'tanggal_lahir' => $_POST['tanggal_lahir'],
                'tanggal_masuk' => $_POST['tanggal_masuk'],
                'kondisi' => $_POST['kondisi'],
                'deskripsi' => $_POST['deskripsi']
            ];
            
            if(!empty($_FILES['foto']['name'])) {
                $data['foto'] = $this->uploadFoto();
            } else {
                $data['foto'] = null;
            }
            
            if($this->hewanModel->editHewan($data)) {
                $_SESSION['flash'] = [
                    'message' => 'Data hewan berhasil diubah!',
                    'type' => 'success'
                ];
                header('Location: ' . BASEURL . '/hewan');
                exit;
            } else {
                $data['hewan'] = $this->hewanModel->getHewanById($id);
                $data['title'] = 'Edit Hewan';
                $data['error'] = 'Gagal mengubah data';
                $this->view('hewan/edit', $data);
            }
        } else {
            $data['hewan'] = $this->hewanModel->getHewanById($id);
            $data['title'] = 'Edit Hewan';
            $this->view('hewan/edit', $data);
        }
    }
    
    public function delete($id) {
        if($this->hewanModel->hapusHewan($id)) {
            $_SESSION['flash'] = [
                'message' => 'Hewan berhasil dihapus!',
                'type' => 'success'
            ];
        } else {
            $_SESSION['flash'] = [
                'message' => 'Gagal menghapus hewan',
                'type' => 'danger'
            ];
        }
        header('Location: ' . BASEURL . '/hewan');
        exit;
    }
    
    public function detail($id) {
        $data['hewan'] = $this->hewanModel->getHewanById($id);
        $data['title'] = 'Detail Hewan';
        $this->view('hewan/detail', $data);
    }
    
    private function uploadFoto() {
        if(!isset($_FILES['foto']) || $_FILES['foto']['error'] != 0) {
            return null;
        }
        
        $target_dir = "../../uploads/";
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_name = time() . '_' . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Cek apakah file gambar
        $check = getimagesize($_FILES["foto"]["tmp_name"]);
        if($check === false) return null;
        
        // Cek ukuran file (max 2MB)
        if ($_FILES["foto"]["size"] > 2000000) return null;
        
        // Format yang diperbolehkan
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if(!in_array($imageFileType, $allowed)) return null;
        
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            return $file_name;
        }
        
        return null;
    }
}
?>