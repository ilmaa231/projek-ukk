@extends('layout.AppAdmin')
@section('content')
<div class="card p-4">
  <h3 class="text-success mb-3"><i class="bi bi-person-plus"></i> Tambah Guru</h3>
  <form action="{{ route('guru.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Mata Pelajaran</label>
      <input type="text" name="mapel" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jenis Kelamin</label>
      <select name="jenis_kelamin" class="form-control" required>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select>
    </div>
    <div class="mb-3">
      <label><no class="hp"></no></label>
      <input type="text" name="no.hp" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('guru') }}" class="btn btn-secondary">Batal</a>
  </form>
</div>
@endsection
