<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LMS - Learning Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/css/register.css">
    <link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/css/login.css">
    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: white;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: bold;
            color: #0d6efd;
        }

        .hero {
            background: linear-gradient(120deg, #0d6efd, #084298);
            color: white;
            padding: 100px 0;
        }

        .hero h1 {
            font-size: 45px;
            font-weight: bold;
        }

        .hero p {
            font-size: 18px;
        }

        .hero img {
            max-width: 100%;
            border-radius: 15px;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 40px;
        }

        .course-card {
            border: none;
            transition: 0.3s;
        }

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .course-card img {
            height: 200px;
            object-fit: cover;
        }

        .category-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            transition: 0.3s;
        }

        .category-box:hover {
            background: #0d6efd;
            color: white;
        }

        .category-box i {
            font-size: 40px;
            margin-bottom: 15px;
            color: #0d6efd;
        }

        .category-box:hover i {
            color: white;
        }

        .feature-box {
            text-align: center;
            padding: 25px;
        }

        .feature-box i {
            font-size: 45px;
            color: #0d6efd;
        }

        .cta {
            background: #0d6efd;
            color: white;
            padding: 60px 0;
        }

        footer {
            background: #212529;
            color: white;
            padding: 40px 0;
        }

    </style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg shadow-sm sticky-top">

    <div class="container">

        <a class="navbar-brand" href="<?= BASEURL; ?>/home/index">
            <i class="bi bi-mortarboard-fill"></i> EduLMS
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

            </ul>

            <div class="ms-lg-3 mt-3 mt-lg-0">

                <a href="<?= BASEURL; ?>/login/index" class="btn btn-outline-primary">
                    Login
                </a>

                <a href="<?= BASEURL; ?>/register/index" class="btn btn-primary">
                    Daftar
                </a>

            </div>

        </div>

    </div>

</nav>


<!-- REGISTER -->

<section class="register-container">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-10">

                <div class="card register-card">

                    <div class="row g-0">

                        <!-- BAGIAN INFORMASI -->

                        <div class="col-md-5">

                            <div class="register-info h-100 d-flex flex-column justify-content-center">

                                <div class="text-center">

                                    <i class="bi bi-person-plus-fill register-icon"></i>

                                    <h2>Bergabung Bersama Kami!</h2>

                                    <p class="mt-3">
                                        Daftarkan akun Anda dan mulai
                                        perjalanan pembelajaran online
                                        bersama EduLMS.
                                    </p>

                                </div>

                                <hr>

                                <div class="mt-3">

                                    <p>
                                        <i class="bi bi-check-circle-fill"></i>
                                        Akses berbagai kursus online
                                    </p>

                                    <p>
                                        <i class="bi bi-check-circle-fill"></i>
                                        Belajar kapan saja dan di mana saja
                                    </p>

                                    <p>
                                        <i class="bi bi-check-circle-fill"></i>
                                        Pantau perkembangan pembelajaran
                                    </p>

                                    <p>
                                        <i class="bi bi-check-circle-fill"></i>
                                        Dapatkan sertifikat pembelajaran
                                    </p>

                                </div>

                            </div>

                        </div>


                        <!-- BAGIAN FORM REGISTER -->

                        <div class="col-md-7">

                            <div class="register-form">

                                <h3 class="fw-bold mb-2">
                                    Buat Akun Baru
                                </h3>

                                <p class="text-muted mb-4">
                                    Silakan lengkapi formulir registrasi.
                                </p>


                                <form action="<?= BASEURL; ?>/register/daftar" method="POST">


                                    <!-- USERNAME -->

                                    <div class="mb-3">

                                        <label class="form-label">
                                            Username
                                        </label>

                                        <input type="text"
                                            name="username"
                                            class="form-control"
                                            placeholder="Masukkan username"
                                            required>

                                    </div>


                                    <!-- ROLE -->

                                    <div class="mb-3">

                                        <label class="form-label">
                                            Jenis Pengguna
                                        </label>

                                        <select name="role"
                                            class="form-select"
                                            required>

                                            <option value="">
                                                Pilih jenis pengguna
                                            </option>

                                            <option value="mahasiswa">
                                                Mahasiswa / Peserta
                                            </option>

                                            <option value="instruktur" disabled>
                                                Instruktur
                                            </option>

                                        </select>

                                    </div>

                            

                                    <!-- PASSWORD -->

                                    <div class="mb-3">

                                        <label class="form-label">
                                            Password
                                        </label>

                                        <input type="password"
                                            name="password"
                                            class="form-control"
                                            placeholder="Masukkan password"
                                            required>

                                    </div>


                                    <!-- KONFIRMASI PASSWORD -->

                                    <div class="mb-3">

                                        <label class="form-label">
                                            Konfirmasi Password
                                        </label>

                                        <input type="password"
                                            name="konfirmasi_password"
                                            class="form-control"
                                            placeholder="Ulangi password"
                                            required>

                                    </div>


                                    <!-- BUTTON -->

                                    <button type="submit"
                                        class="btn btn-primary w-100 btn-register">

                                        <i class="bi bi-person-plus"></i>
                                        Registrasi

                                    </button>


                                    <div class="text-center mt-4">

                                        <p>
                                            Sudah memiliki akun?

                                            <a href="<?= BASEURL; ?>/login/index"
                                                class="text-decoration-none fw-bold">

                                                Login di sini

                                            </a>

                                        </p>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer>

    <div class="container">

        <div class="row">

            <div class="col-md-6">

                <h4>
                    <i class="bi bi-mortarboard-fill"></i> EduLMS
                </h4>

                <p>
                    Platform pembelajaran online untuk
                    meningkatkan pengetahuan dan keterampilan.
                </p>

            </div>

            <div class="col-md-3">

                <h5>Menu</h5>

                <p><a href="<?= BASEURL; ?>#" class="text-white text-decoration-none">Beranda</a></p>
                <p><a href="<?= BASEURL; ?>#kursus" class="text-white text-decoration-none">Kursus</a></p>
                <p><a href="<?= BASEURL; ?>#tentang" class="text-white text-decoration-none">Tentang Kami</a></p>

            </div>

            <div class="col-md-3">

                <h5>Kontak</h5>

                <p><i class="bi bi-envelope"></i> info@edulms.com</p>

                <p><i class="bi bi-telephone"></i> 0812-0000-0000</p>

            </div>

        </div>

        <hr>

        <div class="text-center">

            <p class="mb-0">
                &copy; 2026 EduLMS. All Rights Reserved.
            </p>

        </div>

    </div>



</footer>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SHOW / HIDE PASSWORD -->
<script>

    function togglePassword() {

        const password = document.getElementById("password");

        const eyeIcon = document.getElementById("eyeIcon");

        if (password.type === "password") {

            password.type = "text";

            eyeIcon.classList.remove("bi-eye");

            eyeIcon.classList.add("bi-eye-slash");

        } else {

            password.type = "password";

            eyeIcon.classList.remove("bi-eye-slash");

            eyeIcon.classList.add("bi-eye");

        }

    }
</script>
</body>
</html>