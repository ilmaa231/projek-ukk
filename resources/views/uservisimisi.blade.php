<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visi & Misi | SMK NEGERI 1 BANDAR</title>

  <!-- Bootstrap 5 -->
 <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">

 <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

 <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">


 


  <style>
    /* ===== HEADER & NAVBAR ===== */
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

    /* ===== VISI & MISI SECTION ===== */
    .sidebar {
      background: #f9f9f9;
      padding: 20px;
      border-radius: 10px;
    }

    .sidebar h5 {
      font-weight: 600;
    }

    .sidebar a {
      text-decoration: none;
      color: #0d6efd;
    }

    .sidebar a:hover {
      text-decoration: underline;
    }

    h2 {
      font-weight: 700;
      color: #000;
    }

    body {
      background-color: #fff;
      font-family: 'Poppins', sans-serif;
    }

    /* ===== FOOTER ===== */
    footer {
      background: #0d6efd;
      color: #fff;
      padding: 20px 0;
      text-align: center;
      margin-top: 40px;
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
            <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown">Profil Kami</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('visimisi') }}">Visi & Misi</a></li>
              <li><a class="dropdown-item" href="{{ route('sejarah') }}">Sejarah singkat</a></li>
            </ul>
          </li>
          
          </li>
       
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

  <!-- ===== KONTEN VISI & MISI ===== -->
  <div class="container my-5">
    <div class="row">
      <!-- Konten Kiri -->
      <div class="col-lg-8 col-md-7">
        <h2>Visi & Misi</h2>

        <div class="mt-4">
          <h6><strong>VISI</strong></h6>
          <p class="mt-2">
            MEWUJUDKAN SDM YANG CERDAS, KREATIF, PRODUKTIF, INOVATIF DAN MAMPU MENGHADAPI PERSAINGAN GLOBAL YANG BERAKHLAQUL KARIMAH
          </p>

          <h6 class="mt-4"><strong>MISI</strong></h6>
          <ol class="mt-2">
            <li>Membentuk SDM yang berwawasan IMTAQ dan IPTEK</li>
            <li>Mewujudkan SDM yang mandiri dan berbasis lingkungan dan kompetensi</li>
            <li>Terwujudnya SDM yang ahli, terampil, dan siap pakai dalam rangka mengaplikasikan tujuan pendidikan Nasional</li>
          </ol>
        </div>
      </div>

      <!-- Sidebar Kanan -->
      <div class="col-lg-4 col-md-5">
        <div class="sidebar mb-4">
          <h5>Kategori Artikel</h5>
          <hr>
          <a href="#">Artikel</a>
        </div>

        <div class="sidebar">
          <h5>Artikel Terbaru</h5>
          <hr>
          <div class="mb-3">
            <a href="#">Ratusan Pelajar SMKN 1 BANDAR Deklarasikan Tolak Geng Motor, Narkoba, dan Tawuran</a>
            <div class="text-muted small mt-1">November 14, 2024</div>
          </div>

          <div class="mb-3">
            <a href="#">SMKN 1 BANDAR Menuju Indonesia Maju</a>
            <div class="text-muted small mt-1">November 14, 2024</div>
          </div>

          <div class="mb-3">
            <a href="#">SMKN 1 BANDAR Gelar Tausiyah Rutin dan Deklarasi Anti-Kekerasan serta Narkoba</a>
            <div class="text-muted small mt-1">November 14, 2024</div>
          </div>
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

