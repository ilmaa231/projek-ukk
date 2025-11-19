<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Pengeluaran - SMK NEGERI 1 BANDAR</title>

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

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

    .nav-link:hover, .nav-link.active {
      color: #0d6efd !important;
    }

    .top-bar {
      border-bottom: 1px solid #ddd;
    }

    /* ===== TABLE STYLING ===== */
    .data-section {
      background-color: #f8f9fa;
      padding: 40px 0;
    }

    .table thead {
      background-color: #0d6efd;
      color: white;
    }

    .table tbody tr:hover {
      background-color: #f1f1f1;
    }

    .table-container {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .page-title {
      color: #0d6efd;
      font-weight: bold;
      margin-bottom: 20px;
      text-align: center;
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
              <li><a class="dropdown-item" href="{{ route('sejarah') }}">Sejarah</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Data</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('siswauser') }}">Siswa</a></li>
              <li><a class="dropdown-item" href="{{ route('guruuser') }}">Guru</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Transaksi</a>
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

  <!-- ===== DATA PENGELUARAN ===== -->
  <section class="data-section">
    <div class="container">
      <h2 class="page-title">💰 Data Pengeluaran</h2>

      <!-- 🔍 FORM PENCARIAN -->
      <form action="{{ route('pengeluaranuser') }}" method="GET" class="mb-4">
        <div class="input-group">
          <input type="text" name="search" class="form-control"
                 value="{{ request('search') }}" placeholder="Cari keperluan atau keterangan...">
          <button class="btn btn-primary" type="submit">
            <i class="bi bi-search"></i> Cari
          </button>
        </div>
      </form>

      <!-- 🔹 TABEL DATA -->
      <div class="table-container">
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead>
              <tr class="text-center">
                <th>No</th>
                <th>Tanggal</th>
                <th>Keperluan</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($pengeluaran as $index => $p)
                <tr>
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td>{{ $p->tanggal }}</td>
                  <td>{{ $p->keperluan }}</td>
                  <td>Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                  <td>{{ $p->keterangan }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted">Belum ada data pengeluaran.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer class="text-center py-4 mt-5 bg-light border-top">
    <p class="mb-0 text-secondary">© 2025 SMK NEGERI 1 BANDAR — All Rights Reserved</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
