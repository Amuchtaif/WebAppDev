<?php

class Detail_kursus extends Controller {

    public function index($id = null)
    {
        if ($id === null || !ctype_digit((string)$id) || (int)$id <= 0) {
            header('Location: ' . BASEURL);
            exit;
        }

        $data = $this->model('Detail_kursus_model')->getDetailKursusById((int)$id);

        if (!$data) {
            header('Location: ' . BASEURL);
            exit;
        }

        $this->view('jelajahi/detail_kursus', $data);
    }
}