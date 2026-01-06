<?php
class UploadsController extends Controller {
    
    public function __construct() {
        // Tidak perlu cek login untuk akses gambar
    }
    
    public function index() {
        // Redirect ke halaman utama
        header('Location: ' . BASEURL . '/dashboard');
        exit;
    }
    
    public function serve($filename) {
        $uploads_dir = '../../uploads/';
        $file_path = $uploads_dir . $filename;
        
        // Debug
        error_log("Mencari file: $file_path");
        error_log("File exists: " . (file_exists($file_path) ? 'YES' : 'NO'));
        
        // Cek apakah file ada
        if (file_exists($file_path) && is_file($file_path)) {
            // Tentukan tipe MIME
            $mime_types = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp'
            ];
            
            $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
            $mime_type = $mime_types[$ext] ?? 'application/octet-stream';
            
            // Set header dan output file
            header('Content-Type: ' . $mime_type);
            header('Content-Length: ' . filesize($file_path));
            header('Cache-Control: public, max-age=31536000'); // Cache 1 tahun
            
            readfile($file_path);
            exit;
        } else {
            // File tidak ditemukan, tampilkan placeholder
            header('Content-Type: image/svg+xml');
            echo '<?xml version="1.0" encoding="UTF-8"?>
            <svg width="100" height="100" xmlns="http://www.w3.org/2000/svg">
                <rect width="100" height="100" fill="#f8f9fa"/>
                <text x="50" y="50" font-family="Arial" font-size="10" fill="#6c757d" 
                      text-anchor="middle" dy=".3em">NO IMAGE</text>
            </svg>';
            exit;
        }
    }

}
?>