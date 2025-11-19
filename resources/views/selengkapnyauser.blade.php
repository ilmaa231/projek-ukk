<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sambutan Kepala Sekolah - SMK NEGERI 1 BANDAR</title>

  <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">

 <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">


  <style>
    body {
      background-color: #f8f9fa;
    }

    /* Header dan Navbar */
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
    .nav-link {
      font-weight: 500;
      color: #000 !important;
    }
    .nav-link:hover, .nav-link.active {
      color: #0d6efd !important;
    }
    .top-bar {
      border-bottom: 1px solid #ddd;
    }

    /* Konten Sambutan */
    .sambutan-section {
      background: white;
      padding: 50px 30px;
      margin: 40px auto;
      border-radius: 10px;
      max-width: 900px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .sambutan-section h3 {
      font-weight: bold;
      margin-bottom: 10px;
      color: #212529;
    }

    .sambutan-section h5 {
      font-weight: 600;
      color: #0d6efd;
    }

    .sambutan-section hr {
      border-top: 1px dashed #ccc;
      margin: 20px 0;
    }

    .sambutan-section p {
      text-align: justify;
      line-height: 1.8;
      font-size: 1rem;
      color: #333;
    }

    .sambutan-section p.italic {
      font-style: italic;
      font-weight: 500;
    }

    footer {
      background: #0d6efd;
      color: white;
      text-align: center;
      padding: 15px 0;
      margin-top: 50px;
    }
  </style>
</head>
<body>

  <!-- ===== HEADER ATAS ===== -->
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
        <span class="me-3"><i class="bi bi-telephone-fill text-primary"></i> 0254-5751016</span>
        <span class="me-3"><i class="bi bi-envelope-fill text-primary"></i> hubinsmkn1bandar@gmail.com</span>
          <a href="{{ route('login.index') }}" class="text-danger"><i class="bi bi-person-circle fs-5"></i></a>
      </div>
    </div>
  </div>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="{{ route('Appuser') }}">Beranda</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown">Profil Kami</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item active" href="{{ route('selengkapnyauser') }}">Sambutan Kepala Sekolah</a></li>
              <li><a class="dropdown-item" href="{{ route('visimisi') }}">Visi & Misi</a></li>
              <li><a class="dropdown-item" href="{{ route('sejarah') }}">Sejarah</a></li>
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
      </div>
    </div>
  </nav>

  <!-- ===== SAMBUTAN ===== -->
  <section class="sambutan-section">
    <h3>Sambutan Kepala Sekolah</h3>
    <h5>H. LILIK HIDAYATULLOH, S.Pd., M.M</h5>
    <hr>

    <p class="italic">Assalamu’alaikum wr. wb.</p>

    <p>
      Puji syukur kepada Allah SWT, Tuhan Yang Maha Esa yang telah memberikan rahmat dan anugerah-Nya sehingga website SMK Negeri 1 Bandar ini dapat terbit. 
      Salah satu tujuan dari website ini adalah untuk menjawab setiap kebutuhan informasi dengan memanfaatkan sarana teknologi informasi yang ada. 
      Kami sadar sepenuhnya bahwa dalam rangka memajukan pendidikan di era berkembangnya Teknologi Informasi yang begitu pesat, 
      sangat diperlukan berbagai sarana dan prasarana yang kondusif untuk memenuhi kebutuhan informasi bagi siswa, guru, orang tua, maupun masyarakat. 
      Oleh karena itu, kami berusaha mewujudkan hal tersebut sebaik mungkin.
    </p>

    <p>
      Semoga dengan adanya website ini dapat membantu dan memberikan manfaat, terutama informasi yang berhubungan dengan pendidikan, 
      ilmu pengetahuan, dan informasi seputar SMK Negeri 1 Bandar.
    </p>

    <p>
      Besar harapan kami, sarana ini dapat memberi manfaat bagi semua pihak yang ada di lingkungan pendidikan dan pemerhati pendidikan, 
      khususnya bagi SMK Negeri 1 Bandar.
    </p>

    <p>
      Akhirnya kami mengharapkan masukan dari berbagai pihak untuk website ini agar kami terus belajar dan meng-update diri, 
      sehingga tampilan dan mutu website akan terus berkembang dan menjadi lebih baik lagi. 
      Terima kasih atas kerja samanya, maju terus untuk mencapai SMK Negeri 1 Bandar yang lebih baik lagi.
    </p>

    <p class="italic">Wassalamu’alaikum wr. wb.</p>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer>
    <p class="mb-0">© 2025 SMK Negeri 1 Bandar | Semua Hak Dilindungi</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

