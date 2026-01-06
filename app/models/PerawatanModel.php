<?php
class PerawatanModel {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function getAllPerawatan() {
        $this->db->query('SELECT p.*, h.nama as nama_hewan, h.jenis as jenis_hewan 
                         FROM perawatan p 
                         JOIN hewan h ON p.hewan_id = h.id 
                         ORDER BY p.tanggal_masuk DESC');
        return $this->db->resultSet();
    }
    
    public function getPerawatanById($id) {
        $this->db->query('SELECT p.*, h.nama as nama_hewan, h.jenis as jenis_hewan 
                         FROM perawatan p 
                         JOIN hewan h ON p.hewan_id = h.id 
                         WHERE p.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function tambahPerawatan($data) {
        $this->db->query('INSERT INTO perawatan (hewan_id, tanggal_masuk, tanggal_keluar, diagnosa, pengobatan, biaya, status) 
                         VALUES (:hewan_id, :tanggal_masuk, :tanggal_keluar, :diagnosa, :pengobatan, :biaya, :status)');
        
        $this->db->bind(':hewan_id', $data['hewan_id']);
        $this->db->bind(':tanggal_masuk', $data['tanggal_masuk']);
        $this->db->bind(':tanggal_keluar', $data['tanggal_keluar']);
        $this->db->bind(':diagnosa', $data['diagnosa']);
        $this->db->bind(':pengobatan', $data['pengobatan']);
        $this->db->bind(':biaya', $data['biaya']);
        $this->db->bind(':status', $data['status']);
        
        return $this->db->execute();
    }
    
    public function updateStatus($id, $status, $tanggal_keluar = null) {
        if($tanggal_keluar) {
            $this->db->query('UPDATE perawatan SET status = :status, tanggal_keluar = :tanggal_keluar WHERE id = :id');
            $this->db->bind(':tanggal_keluar', $tanggal_keluar);
        } else {
            $this->db->query('UPDATE perawatan SET status = :status WHERE id = :id');
        }
        
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        
        return $this->db->execute();
    }
    
    public function getHewanSakit() {
        $this->db->query('SELECT * FROM hewan WHERE kondisi = "Sakit" ORDER BY nama');
        return $this->db->resultSet();
    }
}
?>