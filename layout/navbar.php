<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- naik satu folder ke atas karena file ini di dalam folder layout -->
    <link rel="stylesheet" href="../vendor/bs/bs.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>SMKN 4 TASIKMALAYA</title>
</head>

<body>
    <!-- section header -->
    <section class="text-white py-3" style="background-color: #297dbe;" data-bs-theme="light">
        <div class="container">
            <div class="row align-items-center">
                <!-- Logo -->
                <div class="col-12 col-md-2 text-center text-md-end mb-3 mb-md-0">
                    <!-- naik satu folder juga ke img -->
                    <img src="../img/logo_smk.png" alt="logo_smk" class="img-fluid" width="100" height="80">
                </div>

                <!-- Nama Sekolah -->
                <div class="col-12 col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <h4 class="fw-bold m-0">SMKN 4 TASIKMALAYA</h4>
                    <p class="fw-bold m-0">SMK BISA SMK HEBAT</p>
                </div>

                <!-- Kontak -->
                <div class="col-12 col-md-4 text-center text-md-start">
                    <p class="m-0"><i class="bi bi-telephone"></i> 0265312059</p>
                    <p class="m-0"><i class="bi bi-envelope"></i> Info@smkn4-tsm.sch.id</p>
                </div>
            </div>
        </div>
    </section>
    <!-- tutup section header -->


    <!-- section navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fw-bold sticky-top" style="background-color: #75b6e7;">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <!-- naik satu folder ke atas -->
                        <a class="nav-link active" href="../index.php">Beranda</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link active dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Profil
                        </a>
                        <ul class="dropdown-menu" style="background-color: #75b6e7;">
                            <li><a class="dropdown-item" href="../pages/identitas.php">Identitas Sekolah</a></li>
                            <li><a class="dropdown-item" href="../pages/sejarah.php">Sejarah</a></li>
                            <li><a class="dropdown-item" href="../pages/visimisi.php">Visi Misi</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="../pages/keahlian.php">Kosentrasi Keahlian</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="../pages/eskul.php">Ekstrakurrikuler</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="../pages/galeri.php">Galeri</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- tutup section navbar  -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
