@extends('layout.AppAdmin')
@section('content') 

<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-danger mb-0"><i class="bi bi-cash-stack"></i> Data Pengeluaran</h3>
    <a href="{{ route('pengeluaran.create') }}" class="btn btn-danger">
      <i class="bi bi-plus-circle"></i> Tambah Pengeluaran
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Keperluan</th>
          <th>Jumlah</th>
          <th>Keterangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($pengeluaran as $no => $p)
        <tr>
          <td>{{ $no+1 }}</td>
          <td>{{ $p->tanggal }}</td>
          <td>{{ $p->keperluan }}</td>
          <td>Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
          <td>{{ $p->keterangan }}</td>
          <td>
            <a href="{{ route('pengeluaran.edit', $p->id) }}" class="btn btn-warning btn-sm">
              <i class="bi bi-pencil-square"></i> Edit
            </a>
            <form action="{{ route('pengeluaran.destroy', $p->id) }}" method="POST" style="display:inline-block">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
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
