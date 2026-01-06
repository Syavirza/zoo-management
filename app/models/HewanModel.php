<?php
class HewanModel {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function getAllHewan() {
        $this->db->query('SELECT * FROM hewan ORDER BY nama');
        return $this->db->resultSet();
    }
    
    public function getHewanById($id) {
        $this->db->query('SELECT * FROM hewan WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function tambahHewan($data) {
        $this->db->query('INSERT INTO hewan (nama, jenis, spesies, jenis_kelamin, tanggal_lahir, tanggal_masuk, kondisi, foto, deskripsi) 
                         VALUES (:nama, :jenis, :spesies, :jenis_kelamin, :tanggal_lahir, :tanggal_masuk, :kondisi, :foto, :deskripsi)');
        
        $this->db->bind(':nama', $data['nama']);
        $this->db->bind(':jenis', $data['jenis']);
        $this->db->bind(':spesies', $data['spesies']);
        $this->db->bind(':jenis_kelamin', $data['jenis_kelamin']);
        $this->db->bind(':tanggal_lahir', $data['tanggal_lahir']);
        $this->db->bind(':tanggal_masuk', $data['tanggal_masuk']);
        $this->db->bind(':kondisi', $data['kondisi']);
        $this->db->bind(':foto', $data['foto']);
        $this->db->bind(':deskripsi', $data['deskripsi']);
        
        return $this->db->execute();
    }
    
    public function editHewan($data) {
        if($data['foto'] != null) {
            $this->db->query('UPDATE hewan SET nama = :nama, jenis = :jenis, spesies = :spesies, 
                             jenis_kelamin = :jenis_kelamin, tanggal_lahir = :tanggal_lahir, 
                             tanggal_masuk = :tanggal_masuk, kondisi = :kondisi, foto = :foto, 
                             deskripsi = :deskripsi WHERE id = :id');
            $this->db->bind(':foto', $data['foto']);
        } else {
            $this->db->query('UPDATE hewan SET nama = :nama, jenis = :jenis, spesies = :spesies, 
                             jenis_kelamin = :jenis_kelamin, tanggal_lahir = :tanggal_lahir, 
                             tanggal_masuk = :tanggal_masuk, kondisi = :kondisi, deskripsi = :deskripsi 
                             WHERE id = :id');
        }
        
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':nama', $data['nama']);
        $this->db->bind(':jenis', $data['jenis']);
        $this->db->bind(':spesies', $data['spesies']);
        $this->db->bind(':jenis_kelamin', $data['jenis_kelamin']);
        $this->db->bind(':tanggal_lahir', $data['tanggal_lahir']);
        $this->db->bind(':tanggal_masuk', $data['tanggal_masuk']);
        $this->db->bind(':kondisi', $data['kondisi']);
        $this->db->bind(':deskripsi', $data['deskripsi']);
        
        return $this->db->execute();
    }
    
    public function hapusHewan($id) {
        $this->db->query('DELETE FROM hewan WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    public function searchHewan($keyword) {
        $this->db->query('SELECT * FROM hewan 
                         WHERE nama LIKE :keyword OR jenis LIKE :keyword OR spesies LIKE :keyword 
                         ORDER BY nama');
        $this->db->bind(':keyword', "%$keyword%");
        return $this->db->resultSet();
    }
}
?>