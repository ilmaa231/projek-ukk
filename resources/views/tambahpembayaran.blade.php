@extends('layout.AppAdmin')
@section('content')

<div class="card p-4">
  <h3 class="text-warning mb-3"><i class="bi bi-plus-circle"></i> Tambah Pembayaran</h3>

  <form action="{{ route('pembayaran.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Nama Siswa</label>
      <input type="text" name="nama_siswa" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Kelas</label>
      <input type="text" name="kelas" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Keterangan</label>
      <textarea name="keterangan" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-warning text-dark">Simpan</button>
    <a href="{{ route('pembayaran') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>

@endsection
