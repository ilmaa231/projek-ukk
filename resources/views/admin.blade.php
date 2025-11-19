@extends('layout.AppAdmin')
@section('content')
      
    <h2 class="text-center mb-4">Sistem Administrasi Sekolah</h2>
    <div class="row">
      <div class="col-md-3">
        <div class="card text-bg-primary mb-3">
          <div class="card-body">
            <h5 class="card-title">Data Siswa</h5>
            <p class="card-text">Kelola data siswa aktif di sekolah.</p>
            <a href="{{ route('siswa') }}" class="btn btn-light btn-sm">Lihat</a>

          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-bg-success mb-3">
          <div class="card-body">
            <h5 class="card-title">Data Guru</h5>
            <p class="card-text">Kelola informasi guru dan mapel.</p>
             <a href="{{ route('guru') }}" class="btn btn-light btn-sm">Lihat</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-bg-warning mb-3">
          <div class="card-body">
            <h5 class="card-title">Pembayaran</h5>
            <p class="card-text">Catat dan pantau pembayaran siswa.</p>
             <a href="{{ route('pembayaran') }}" class="btn btn-light btn-sm">Lihat</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-bg-danger mb-3">
          <div class="card-body">
            <h5 class="card-title">Pengeluaran</h5>
            <p class="card-text">Kelola pengeluaran operasional sekolah.</p>
             <a href="{{ route('pengeluaran') }}" class="btn btn-light btn-sm">Lihat</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-bg-danger mb-3">
          <div class="card-body">
            <h5 class="card-title">inventrasi</h5>
            <p class="card-text">data terperinci semua barang dan aset milik sekolah.</p>
            <a href="{{ route('inventaris') }}" class="btn btn-light btn-sm">Lihat</a>
          </div>
        </div>
      </div>
    </div>
@endsection