@extends('layout.AppAdmin')
@section('content')
<div class="card p-4">
  <h3 class="text-success mb-3"><i class="bi bi-pencil-square"></i> Edit Guru</h3>
  <form action="{{ route('guru.update', $guru->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="nama" class="form-control" value="{{ $guru->nama }}" required>
    </div>
    <div class="mb-3">
      <label>Mata Pelajaran</label>
      <input type="text" name="mapel" class="form-control" value="{{ $guru->mapel }}" required>
    </div>
    <div class="mb-3">
      <label>Jenis Kelamin</label>
      <select name="jenis_kelamin" class="form-control" required>
        <option value="Laki-laki" {{ $guru->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
        <option value="Perempuan" {{ $guru->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
      </select>
    </div>
    <div class="mb-3">
      <label>No. HP</label>
      <input type="text" name="no_hp" class="form-control" value="{{ $guru->no_hp }}" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('guru') }}" class="btn btn-secondary">Batal</a>
  </form>
</div>
@endsection
