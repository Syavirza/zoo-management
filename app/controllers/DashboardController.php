<?php
class DashboardController extends Controller {
    
    public function __construct() {
        // Cek login tanpa session_start()
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }
    
    public function index() {
        $db = new Database();
        
        // Total hewan
        $db->query('SELECT COUNT(*) as total FROM hewan');
        $totalHewan = $db->single()['total'] ?? 0;
        
        // Total perawatan aktif
        $db->query('SELECT COUNT(*) as total FROM perawatan WHERE status = "Rawat Inap"');
        $totalPerawatan = $db->single()['total'] ?? 0;
        
        // Total hewan sakit - PERHATIKAN: variabel 'total_sakit'
        $db->query('SELECT COUNT(*) as total FROM hewan WHERE kondisi = "Sakit"');
        $totalSakit = $db->single()['total'] ?? 0;
        
        $data = [
            'title' => 'Dashboard',
            'total_hewan' => $totalHewan,
            'total_perawatan' => $totalPerawatan,
            'total_sakit' => $totalSakit, // INI YANG BENAR
            'nama_petugas' => $_SESSION['nama_lengkap']
        ];
        
        $this->view('dashboard/index', $data);
    }
}
?>