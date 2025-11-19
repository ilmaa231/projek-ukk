<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SMK NEGERI 1 BANDAR</title>

  <!-- Bootstrap 5 -->
 <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">

 <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

 <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">





  <style>
    /* ===== NAVBAR & HEADER ===== */
    .school-name {
      font-weight: bold;
      font-size: 1.5rem;
      color: #f37c1b;
      letter-spacing: 1px;
    }

    .school-tagline {
      font-style: italic;
      font-size: 0.9rem;
      margin-top: -5px;
    }

    .contact-info i {
      color: #0d6efd;
      margin-right: 5px;
    }

    .nav-link {
      font-weight: 500;
      color: #000 !important;
    }

    .nav-link:hover {
      color: #0d6efd !important;
    }

    .top-bar {
      border-bottom: 1px solid #ddd;
    }

    /* ===== CONTENT ===== */
    body {
      background-color: #fff;
      font-family: 'Poppins', sans-serif;
    }

    .container-content {
      margin-top: 40px;
      margin-bottom: 40px;
    }

    .sidebar {
      background-color: #f8f9fa;
      border-radius: 8px;
      padding: 20px;
    }

    .sidebar h5 {
      font-weight: bold;
      margin-bottom: 15px;
    }

    .sidebar a {
      color: #007bff;
      text-decoration: none;
    }

    .sidebar a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <!-- ===== TOP HEADER ===== -->
  <div class="container py-2 top-bar">
    <div class="row align-items-center">
      <div class="col-md-6 d-flex align-items-center">
        <img src="{{ asset('img/bc.jpeg') }}" alt="Logo Sekolah" style="height:70px; margin-right:10px;">
        <div>
          <div class="school-name">SMK NEGERI 1 BANDAR</div>
          <div class="school-tagline">Berakhlak, Disiplin, Kreatif, Inovatif</div>
        </div>
      </div>

      <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <div class="contact-info">
          <span class="me-3"><i class="bi bi-telephone-fill"></i>0254-5751016</span>
          <span class="me-3"><i class="bi bi-envelope-fill"></i>hubinsmkn1bandar@gmail.com</span>
             <a href="{{ route('login.index') }}" class="text-danger"><i class="bi bi-person-circle fs-5"></i></a>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-between" id="mainNavbar">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="{{ route('Appuser') }}">Beranda</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Profil Kami</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('visimisi') }}">Visi & Misi</a></li>
              <li><a class="dropdown-item" href="{{ route('sejarah') }}">Sejarah Singkat</a></li>
            </ul>
           <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">data</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('siswauser') }}">Siswa</a></li>
              <li><a class="dropdown-item" href="{{ route('guruuser') }}">Guru</a></li>
            </ul>
          </li>
  
           <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">transaksi</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('pembayaranuser') }}">Pembayaran</a></li>
              <li><a class="dropdown-item" href="{{ route('pengeluaranuser') }}">Pengeluaran</a></li>
            </ul>
          </li>          
          <li class="nav-item"><a class="nav-link" href="{{ route('inventarisuser') }}">Inventaris</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ===== ISI HALAMAN SEJARAH ===== -->
  <div class="container container-content">
    <div class="row">
      <!-- KONTEN UTAMA -->
      <div class="col-lg-8">
        <h2 class="fw-bold mb-4">Sejarah Singkat</h2>
        <h6 class="fw-semibold">SEJARAH SMK</h6>

        <p>SMK Negeri 1 Bandar adalah salah satu lembaga pendidikan yang berdiri atas semangat perjuangan para aktivis dan masyarakat di wilayah Bandar. Diantaranya para pendirinya adalah:</p>

        <ul>
          <li>Bapak H. Sanwani, SE, M.Si (Ketua Komisi II DPRD Kota Serang) yang akhirnya menjadi Ketua Komite SMK</li>
          <li>Bapak Fuadi, S.Pd. (Wakil Komite)</li>
          <li>Bapak Abdul Muhit, S.Ag.MM. (Sekretaris I)</li>
          <li>Bapak Salaman PS, S.Pd. (Sekretaris II)</li>
        </ul>

        <p>Dengan gigih, berani, dan tahan uji dalam melakukan birokrasi terhadap pemerintah maupun perusahaan di wilayah Bandar.</p>

        <p>Dengan ikhtiar dan keyakinannya yang kuat, maka SMKN 1 Bandar berdiri dan terwujud sebagai sekolah kejuruan yang berstandar Nasional. Merupakan impian dan cita-cita Komite serta masyarakat di lingkungan Bandar sebagai kebutuhan dan menjawab tantangan serta persoalan di dunia industri yang ada di Bandar.</p>
      </div>

      <!-- SIDEBAR -->
      <div class="col-lg-4">
        <div class="sidebar mb-4">
          <h5>Kategori Artikel</h5>
          <a href="#">Artikel</a>
        </div>

        <div class="sidebar">
          <h5>Artikel Terbaru</h5>
          <a href="#">Ratusan Pelajar SMKN 1 Bandar Deklarasikan Tolak Geng Motor, Narkoba, dan Tawuran</a>
          <p class="text-muted small mb-3">November 14, 2024</p>
          <hr>
          <a href="#">SMKN 1 Bandar Menuju Indonesia Maju</a>
          <p class="text-muted small mb-3">November 14, 2024</p>
          <hr>
          <a href="#">SMKN 1 Bandar Gelar Tausiyah Rutin dan Deklarasi Anti-Kekerasan serta Narkoba</a>
          <p class="text-muted small">November 14, 2024</p>
        </div>
      </div>
    </div>
  </div>
  <!-- ===== FOOTER ===== -->
  <footer class="text-center py-4 mt-5 bg-light border-top">
    <p class="mb-0 text-secondary">© 2025 SMK NEGERI 1 BANDAR — All Rights Reserved</p>
  </footer>


  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
