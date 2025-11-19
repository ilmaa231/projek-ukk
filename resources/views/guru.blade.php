@extends('layout.AppAdmin')
@section('content')
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-success mb-0"><i class="bi bi-person-badge-fill"></i> Data Guru</h3>
    <a href="{{ route('guru.create') }}" class="btn btn-success">
      <i class="bi bi-plus-circle"></i> Tambah Guru
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Mata Pelajaran</th>
          <th>Jenis Kelamin</th>
          <th>No. HP</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($guru as $g)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $g->nama }}</td>
          <td>{{ $g->mapel }}</td>
          <td>{{ $g->jenis_kelamin }}</td>
          <td>{{ $g->no_hp }}</td>
          <td>
            <a href="{{ route('guru.edit', $g->id) }}" class="btn btn-warning btn-sm">
              <i class="bi bi-pencil-square"></i> Edit
            </a>
            <form action="{{ route('guru.destroy', $g->id) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                <i class="bi bi-trash"></i> Hapus
              </button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
