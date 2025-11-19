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
 
<link rel="stylesheet" href="{{ asset('css/user.css') }}">
  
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
              <li><a class="dropdown-item" href="{{ route('sejarah') }}">Sejarah singkat</a></li>
            </ul>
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
        <a href="#" class="spmb-btn text-center">SPMB<br>2025</a>
      </div>
    </div>
  </nav>

  <!-- ===== HERO SECTION ===== -->
  <section class="hero">
    <div class="hero-content">
      <h1>SELAMAT DATANG DI<br>SMKN 1 BANDAR</h1>
    </div>
  </section>

  <!-- ===== SAMBUTAN + STATISTIK ===== -->
  <div class="container">
    <div class="kepala-sekolah-card">
      <div class="kepala-sekolah-info">
        <img src="{{ asset('img/bc.jpeg') }}" alt="Kepala Sekolah">
        <div class="kepala-sekolah-text">
          <h5>Sambutan Kepala Sekolah</h5>
          <h6>H. LILIK HIDAYATULLOH, S.Pd., M.M</h6>
          <p>Assalamu’alaikum wr.wb. Puji syukur kepada Alloh SWT, Tuhan Yang Maha Esa yang telah memberikan rahmat dan anugerahNya sehingga website SMK Negeri 1 Bandar ini dapat hadir sebagai sarana informasi dan komunikasi.</p>
          <a href="{{ route('selengkapnyauser') }}" class="btn-selengkapnya mt-3">Selengkapnya <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>

      <div class="statistik mt-4 mt-md-0">
        <div class="statistik-item">
          <h3>75</h3>
          <p>Guru & Staf</p>
        </div>
        <div class="statistik-item">
          <h3>1250</h3>
          <p>Siswa</p>
        </div>
        <div class="statistik-item">
          <h3>37</h3>
          <p>Rombel</p>
        </div>
      </div>
    </div>

    <!-- ===== AGENDA ===== -->
    <div class="agenda-section">
      <h4 class="fw-bold mb-2">Agenda</h4>
      <p class="text-secondary mb-4">Agenda kegiatan dan aktifitas sesuai dengan kalender pendidikan</p>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="agenda-card">
            <div class="agenda-icon"><i class="bi bi-calendar-check"></i></div>
            <h6>Rapat Orang Tua Siswa Kelas 12</h6>
            <hr>
            <p>11 Mei 2025</p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="agenda-card">
            <div class="agenda-icon"><i class="bi bi-calendar-event"></i></div>
            <h6>Libur Umum (Tahun Baru Islam 1444 H)</h6>
            <hr>
            <p>19 Juli 2025</p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="agenda-card">
            <div class="agenda-icon"><i class="bi bi-calendar2-week"></i></div>
            <h6>Masa Pengenalan Lingkungan Sekolah (MPLS)</h6>
            <hr>
            <p>10 – 21 Juli 2025</p>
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
</body>
</html>
