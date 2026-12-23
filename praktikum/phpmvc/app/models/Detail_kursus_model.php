<?php

class Detail_kursus_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getDetailKursusById($id)
    {
        $this->db->query('SELECT * FROM view_detail_kursus WHERE id = :id');
        $this->db->bind(':id', (int)$id, PDO::PARAM_INT);
        return $this->db->single();
    }
}