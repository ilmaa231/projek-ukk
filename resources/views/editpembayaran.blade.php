@extends('layout.AppAdmin')
@section('content')

<div class="card p-4">
  <h3 class="text-warning mb-3"><i class="bi bi-pencil-square"></i> Edit Pembayaran</h3>

  <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label>Nama Siswa</label>
      <input type="text" name="nama_siswa" value="{{ $pembayaran->nama_siswa }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Kelas</label>
      <input type="text" name="kelas" value="{{ $pembayaran->kelas }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" value="{{ $pembayaran->tanggal }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Jumlah</label>
      <input type="number" name="jumlah" value="{{ $pembayaran->jumlah }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Keterangan</label>
      <textarea name="keterangan" class="form-control">{{ $pembayaran->keterangan }}</textarea>
    </div>

    <button type="submit" class="btn btn-warning text-dark">Update</button>
    <a href="{{ route('pembayaran') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>

@endsection
