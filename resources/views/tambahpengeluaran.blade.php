@extends('layout.AppAdmin')
@section('content')
<div class="card p-4">
  <h3 class="text-danger mb-3"><i class="bi bi-plus-circle"></i> Tambah Pengeluaran</h3>

  <form action="{{ route('pengeluaran.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Keperluan</label>
      <input type="text" name="keperluan" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jumlah (Rp)</label>
      <input type="number" name="jumlah" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Keterangan</label>
      <textarea name="keterangan" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-danger">Simpan</button>
    <a href="{{ route('pengeluaran') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
