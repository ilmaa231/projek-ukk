@extends('layout.AppAdmin')
@section('content')

<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-warning mb-0"><i class="bi bi-wallet2"></i> Data Pembayaran</h3>
    <a href="{{ route('pembayaran.create') }}" class="btn btn-warning text-dark">
      <i class="bi bi-plus-circle"></i> Tambah Pembayaran
    </a>
  </div>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Siswa</th>
          <th>Kelas</th>
          <th>Tanggal</th>
          <th>Jumlah</th>
          <th>Keterangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($pembayaran as $item)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $item->nama_siswa }}</td>
          <td>{{ $item->kelas }}</td>
          <td>{{ $item->tanggal }}</td>
          <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
          <td>{{ $item->keterangan }}</td>
          <td>
            <a href="{{ route('pembayaran.edit', $item->id) }}" class="btn btn-warning btn-sm text-dark">
              <i class="bi bi-pencil-square"></i> Edit
            </a>

            <form action="{{ route('pembayaran.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">
                <i class="bi bi-trash"></i> Hapus
              </button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center">Belum ada data pembayaran</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
