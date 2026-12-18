<?php 

// Membuat class Home sebagai halaman home
// Home adalah controller default yang dipanggil ketika root folder diakses dari URL
class Register extends Controller 

{

    private $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('User_model');
    }

    // Menampilkan halaman registrasi
    public function index()
    {
        $this->view('home/register');
    }
}
