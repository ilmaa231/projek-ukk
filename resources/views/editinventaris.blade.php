@extends('layout.AppAdmin')
@section('content')
<div class="card p-4">
  <h3 class="text-warning mb-3"><i class="bi bi-pencil-square"></i> Edit Inventaris</h3>
  <form action="{{ route('inventaris.update', $inventaris->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3"><label>Nama Barang</label>
      <input type="text" name="nama_barang" value="{{ $inventaris->nama_barang }}" class="form-control" required>
    </div>
    <div class="mb-3"><label>Kategori</label>
      <input type="text" name="kategori" value="{{ $inventaris->kategori }}" class="form-control" required>
    </div>
    <div class="mb-3"><label>Jumlah</label>
      <input type="number" name="jumlah" value="{{ $inventaris->jumlah }}" class="form-control" required>
    </div>
    <div class="mb-3"><label>Lokasi</label>
      <input type="text" name="lokasi" value="{{ $inventaris->lokasi }}" class="form-control" required>
    </div>
    <div class="mb-3"><label>Kondisi</label>
      <input type="text" name="kondisi" value="{{ $inventaris->kondisi }}" class="form-control" required>
    </div>
    <div class="mb-3"><label>Keterangan</label>
      <textarea name="keterangan" class="form-control">{{ $inventaris->keterangan }}</textarea>
    </div>
    <button type="submit" class="btn btn-warning">Update</button>
    <a href="{{ route('inventaris') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
