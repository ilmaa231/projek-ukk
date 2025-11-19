@extends('layout.AppAdmin')
@section('content')
<div class="card p-4">
  <h3 class="text-primary mb-3"><i class="bi bi-plus-circle"></i> Tambah Inventaris</h3>
  <form action="{{ route('inventaris.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Nama Barang</label>
      <input type="text" name="nama_barang" class="form-control" required>
    </div>
    <div class="mb-3"><label>Kategori</label>
      <input type="text" name="kategori" class="form-control" required>
    </div>
    <div class="mb-3"><label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" required>
    </div>
    <div class="mb-3"><label>Lokasi</label>
      <input type="text" name="lokasi" class="form-control" required>
    </div>
    <div class="mb-3"><label>Kondisi</label>
      <input type="text" name="kondisi" class="form-control" required>
    </div>
    <div class="mb-3"><label>Keterangan</label>
      <textarea name="keterangan" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('inventaris') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
