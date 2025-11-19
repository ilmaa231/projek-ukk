<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Siswa - Admin Sekolah</title>
 <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">

 <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

 <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">

 


  <!-- CSS -->
  <style>
    body {
      background-color: #f0f4f8;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar-brand {
      font-weight: bold;
    }
    .container {
      margin-top: 40px;
    }
    .card {
      box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
      border: none;
    }
    .table thead {
      background-color: #0d6efd;
      color: white;
    }
    .badge-kelas {
      background-color: #6c757d;
    }
    .btn i {
      margin-right: 5px;
    }
    footer {
      margin-top: 130px;
      padding: 20px;
      background-color: #343a40;
      color: white;
      text-align: center;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">Admin Sekolah</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
        
        <a href="{{ route('admin') }}" class="btn btn-sm text-white me-2" style="background-color: transparent;">Beranda</a>
        <a href="{{ route('siswa') }}" class="btn btn-sm text-white" style="background-color: transparent;">Siswa</a>
        <a href="{{ route('guru') }}" class="btn btn-sm text-white" style="background-color: transparent;">guru</a>
        <a href="{{ route('pembayaran') }}" class="btn btn-sm text-white" style="background-color: transparent;">Pembayaran</a>
        <a href="{{ route('pengeluaran') }}" class="btn btn-sm text-white" style="background-color: transparent;">Pengeluaran</a>
        <a href="{{ route('inventaris') }}" class="btn btn-sm text-white" style="background-color: transparent;">inventaris</a>
        <a href="{{ route('login.index') }}" class="text-white"><i class="bi bi-person-circle fs-5"></i></a>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Konten -->
  <div class="container">
     @yield('content')
  </div>

  <!-- Footer -->
  {{-- <footer>
    <p>&copy; 2025 Admin Sekolah. All rights reserved.</p>
  </footer> --}}

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>