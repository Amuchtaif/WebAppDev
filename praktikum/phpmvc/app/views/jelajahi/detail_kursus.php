<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($data['judul']) ?> - EduLMS
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>

        body {
            background-color: #f8f9fa;
        }

        .course-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 12px;
        }

        .course-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        .course-info {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        .course-info .info-item {
            margin-bottom: 18px;
        }

    </style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand fw-bold" href="<?= BASEURL; ?>">
            EduLMS
        </a>

        <a href="<?= BASEURL; ?>" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>

</nav>


<!-- DETAIL KURSUS -->
<section class="py-5">

    <div class="container">

        <div class="row g-4">

            <!-- KONTEN UTAMA -->
            <div class="col-lg-8">

                <div class="course-content shadow-sm">

                    <span class="badge bg-primary mb-3">

                        <?= htmlspecialchars($data['nama_kategori']) ?>

                    </span>

                    <h2 class="fw-bold mb-3">

                        <?= htmlspecialchars($data['judul']) ?>

                    </h2>

                    <img
                        src="<?= htmlspecialchars($data['gambar'] ?: 'assets/images/default-course.jpg') ?>"
                        class="course-image mb-4"
                        alt="<?= htmlspecialchars($data['judul']) ?>"
                    >

                    <h4 class="mb-3">
                        Deskripsi Kursus
                    </h4>

                    <p class="text-muted" style="line-height: 1.8;">

                        <?= nl2br(htmlspecialchars($data['deskripsi'] ?? 'Belum ada deskripsi kursus.')) ?>

                    </p>

                    <hr>

                    <h4 class="mb-3">
                        Informasi Pengajar
                    </h4>

                    <div class="d-flex align-items-center">

                        <div class="me-3">

                            <i class="bi bi-person-circle fs-1 text-primary"></i>

                        </div>

                        <div>

                            <h6 class="mb-1">

                                <?= htmlspecialchars($data['nama_dosen'] ?? 'Belum ditentukan') ?>

                            </h6>

                            <small class="text-muted">
                                Dosen Pengajar
                            </small>

                        </div>

                    </div>

                </div>

            </div>


            <!-- INFORMASI KURSUS -->
            <div class="col-lg-4">

                <div class="course-info shadow-sm">

                    <h5 class="fw-bold mb-4">
                        Informasi Kursus
                    </h5>

                    <div class="info-item">

                        <i class="bi bi-people text-primary"></i>

                        <strong class="ms-2">Peserta</strong>

                        <div class="text-muted ms-4">

                            <?= number_format($data['jumlah_peserta']) ?>
                            peserta

                        </div>

                    </div>

                    <div class="info-item">

                        <i class="bi bi-star-fill text-warning"></i>

                        <strong class="ms-2">Rating</strong>

                        <div class="text-muted ms-4">

                            <?= number_format($data['rating'], 1) ?>
                            / 5.0

                        </div>

                    </div>

                    <div class="info-item">

                        <i class="bi bi-book text-primary"></i>

                        <strong class="ms-2">Kategori</strong>

                        <div class="text-muted ms-4">

                            <?= htmlspecialchars($data['nama_kategori']) ?>

                        </div>

                    </div>

                    <hr>

                    <?php if (!isset($_SESSION['user_id'])): ?>

                        <a
                            href="<?= BASEURL ?>/login/index"
                            class="btn btn-primary w-100"
                        >

                            <i class="bi bi-box-arrow-in-right"></i>
                            Login untuk Mendaftar

                        </a>

                        <p class="text-muted text-center mt-3 small">

                            Silakan login terlebih dahulu untuk mengikuti kursus.

                        </p>

                    <?php elseif ($_SESSION['role'] === 'mahasiswa'): ?>

                        <form action="proses_pendaftaran.php" method="POST">

                            <input
                                type="hidden"
                                name="kursus_id"
                                value="<?= (int)$data['id'] ?>"
                            >

                            <button
                                type="submit"
                                class="btn btn-primary w-100"
                            >

                                <i class="bi bi-mortarboard"></i>
                                Daftar Kursus

                            </button>

                        </form>

                    <?php else: ?>

                        <div class="alert alert-info mb-0">

                            Login sebagai mahasiswa untuk mendaftar kursus.

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">

    <div class="container">

        <p class="mb-0">
            &copy; <?= date('Y') ?> EduLMS. All Rights Reserved.
        </p>

    </div>

</footer>

</body>

</html>