@extends('layout.AppAdmin')
@section('content')
<div class="card p-4">
  <h3 class="text-danger mb-3"><i class="bi bi-pencil-square"></i> Edit Pengeluaran</h3>

  <form action="{{ route('pengeluaran.update', $pengeluaran->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" value="{{ $pengeluaran->tanggal }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Keperluan</label>
      <input type="text" name="keperluan" value="{{ $pengeluaran->keperluan }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jumlah (Rp)</label>
      <input type="number" name="jumlah" value="{{ $pengeluaran->jumlah }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Keterangan</label>
      <textarea name="keterangan" class="form-control">{{ $pengeluaran->keterangan }}</textarea>
    </div>
    <button type="submit" class="btn btn-danger">Update</button>
    <a href="{{ route('pengeluaran') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
