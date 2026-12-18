<?php 

// Membuat class Home sebagai halaman home
// Home adalah controller default yang dipanggil ketika root folder diakses dari URL
class Mahasiswa extends Controller {

    public function __construct()
    {
        Auth::role('mahasiswa');
    }

    public function index()
    {
        $this->view('mahasiswa/dashboard');
    }
}