<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Website profil tim pengembang UTS Pemrograman Web">
    <title>UTS Pem Web - Tim Pengembang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top border-bottom border-secondary">
        <div class="container-fluid px-3 px-lg-4">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="/">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success text-dark fw-bold" style="width:42px;height:42px;">U</span>
                UTS Pem Web
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Tampilkan navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link active" href="#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#team">Tim</a></li>
                    <li class="nav-item"><a class="nav-link" href="#progress">Progress</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light btn-sm" href="https://github.com/" target="_blank" rel="noreferrer">Repository</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main id="home" class="container-fluid px-3 px-lg-4 py-4">
        <section class="row g-4 align-items-stretch mb-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <div class="row g-0 h-100">
                        <div class="col-md-7 p-4 p-lg-5 d-flex align-items-center">
                            <div>
                                <span class="badge rounded-pill text-success-emphasis bg-success-subtle border border-success-subtle mb-3">
                                    <span class="d-inline-block rounded-circle bg-success me-2" style="width:7px;height:7px;"></span>
                                    Tugas aktif
                                </span>
                                <h1 class="display-5 fw-bold lh-sm mb-3">Website tim yang <span class="text-success-emphasis fst-italic">mudah dikenali.</span></h1>
                                <p class="text-secondary lead fs-6 mb-4">Presentasi sederhana untuk menampilkan identitas, peran, dan kontribusi setiap anggota kelompok.</p>
                                <a class="btn btn-dark btn-lg rounded-3 px-4" href="#team">Lihat tim</a>
                            </div>
                        </div>
                        <div class="col-md-5 bg-success-subtle d-flex align-items-end justify-content-center overflow-hidden">
                            <div class="position-relative w-100" style="min-height:340px;">
                                <span class="position-absolute border border-success-subtle border-opacity-25 rounded-circle start-50 translate-middle" style="width:280px;height:280px;top:58%;"></span>
                                <span class="position-absolute border border-success-subtle border-opacity-25 rounded-circle start-50 translate-middle" style="width:210px;height:210px;top:61%;"></span>
                                <span class="position-absolute d-flex align-items-center justify-content-center rounded-circle bg-warning-subtle border border-4 border-white shadow top-0 end-0 translate-middle-x mt-5 me-5 display-6 fw-bold text-warning-emphasis" style="width:116px;height:116px;">RP</span>
                                <span class="position-absolute d-flex align-items-center justify-content-center rounded-circle bg-info-subtle border border-4 border-white shadow bottom-0 start-50 translate-middle-x mb-4 ms-5 display-6 fw-bold text-info-emphasis" style="width:92px;height:92px;">NA</span>
                                <span class="position-absolute d-flex align-items-center justify-content-center rounded-circle bg-success border border-4 border-white shadow fs-2 bottom-0 start-0 ms-5 mb-5" style="width:54px;height:54px;">+</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4" id="progress">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase small text-secondary fw-bold mb-1">Progress</p>
                            <h2 class="h5 fw-bold mb-0">Perkembangan</h2>
                        </div>
                        <button class="btn btn-light btn-sm rounded-circle" type="button" aria-label="Menu lain">•••</button>
                    </div>
                    <div class="d-flex flex-column align-items-center justify-content-center flex-grow-1 py-4">
                        <div class="progress rounded-circle d-flex align-items-center justify-content-center bg-white border shadow-sm" role="progressbar" aria-label="Progress proyek" aria-valuemin="0" aria-valuemax="100" aria-valuenow="78" style="width:180px;height:180px;">
                            <div class="text-center">
                                <strong class="d-block display-6">78%</strong>
                                <span class="small text-secondary">Selesai</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center gap-4 small text-secondary">
                        <span><i class="d-inline-block rounded-circle bg-success me-1" style="width:7px;height:7px;"></i>7 Selesai</span>
                        <span><i class="d-inline-block rounded-circle bg-warning me-1" style="width:7px;height:7px;"></i>2 Berjalan</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="team" class="py-2">
            <div class="d-flex justify-content-between align-items-end mb-3">
                <div>
                    <p class="text-uppercase small text-secondary fw-bold mb-1">Anggota kelompok</p>
                    <h2 class="h4 fw-bold mb-0">Orang-orang di balik proyek</h2>
                </div>
                <button class="btn btn-white border shadow-sm rounded-3" type="button" data-bs-toggle="modal" data-bs-target="#memberModal">
                    <span class="me-1" aria-hidden="true">+</span> Tambah
                </button>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <article class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="bg-success-subtle rounded-top-4 position-relative overflow-hidden" style="height:230px;">
                            <span class="position-absolute top-0 start-0 m-3 small fw-bold text-success-emphasis">01</span>
                            <div class="position-absolute bottom-0 start-50 translate-middle-x rounded-top-pill bg-success d-flex align-items-end justify-content-center pb-4 shadow" style="width:180px;height:210px;">
                                <span class="display-3 fw-bold text-white-50">R</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-uppercase small text-secondary fw-bold mb-1">Ketua tim</p>
                                    <h3 class="h5 fw-bold">Rizki Eka Prasetio</h3>
                                </div>
                                <button class="btn btn-outline-secondary rounded-circle" type="button" aria-label="Lihat profil Rizki Eka">↗</button>
                            </div>
                            <p class="text-secondary small">Membangun struktur tampilan dan memastikan seluruh alur penggunaan tetap konsisten.</p>
                            <div class="d-flex gap-2">
                                <span class="badge rounded-pill text-secondary bg-light border">UI/UX</span>
                                <span class="badge rounded-pill text-secondary bg-light border">Frontend</span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="col-md-6">
                    <article class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="bg-info-subtle rounded-top-4 position-relative overflow-hidden" style="height:230px;">
                            <span class="position-absolute top-0 start-0 m-3 small fw-bold text-info-emphasis">02</span>
                            <div class="position-absolute bottom-0 start-50 translate-middle-x rounded-top-pill bg-info d-flex align-items-end justify-content-center pb-4 shadow" style="width:180px;height:210px;">
                                <span class="display-3 fw-bold text-white-50">A</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-uppercase small text-secondary fw-bold mb-1">Pengembang</p>
                                    <h3 class="h5 fw-bold">Andi Agus Salim</h3>
                                </div>
                                <button class="btn btn-outline-secondary rounded-circle" type="button" aria-label="Lihat profil Andi Agus">↗</button>
                            </div>
                            <p class="text-secondary small">Mengembangkan fitur interaktif dan menghubungkan tampilan dengan kebutuhan proyek.</p>
                            <div class="d-flex gap-2">
                                <span class="badge rounded-pill text-secondary bg-light border">JavaScript</span>
                                <span class="badge rounded-pill text-secondary bg-light border">Laravel</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="container-fluid px-3 px-lg-4 mt-4 border-top">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-4 small text-secondary">
            <span>© {{ date('Y') }} Tim Pengembang</span>
            <div class="d-flex gap-3">
                <a class="text-secondary text-decoration-none" href="#home">Beranda</a>
                <a class="text-secondary text-decoration-none" href="#team">Tim</a>
                <a class="text-secondary text-decoration-none" href="#progress">Progress</a>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="memberModal" tabindex="-1" aria-labelledby="memberModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <p class="text-uppercase small text-secondary fw-bold mb-1">Anggota baru</p>
                        <h2 class="modal-title h5 fw-bold" id="memberModalLabel">Tambahkan anggota</h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label small fw-bold" for="memberName">Nama lengkap</label>
                            <input class="form-control" id="memberName" type="text" placeholder="Contoh: Nama Mahasiswa" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold" for="memberRole">Peran</label>
                            <input class="form-control" id="memberRole" type="text" placeholder="Contoh: Frontend" required>
                        </div>
                        <button class="btn btn-dark w-100" type="submit">Tambahkan anggota</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
