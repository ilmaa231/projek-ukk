@extends('layout.AppAdmin')
@section('content')

<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-primary mb-0"><i class="bi bi-box-seam"></i> Data Inventaris</h3>
    <a href="{{ route('inventaris.create') }}" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Inventaris
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Barang</th>
          <th>Kategori</th>
          <th>Jumlah</th>
          <th>Lokasi</th>
          <th>Kondisi</th>
          <th>Keterangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($inventaris as $i => $item)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>{{ $item->nama_barang }}</td>
          <td>{{ $item->kategori }}</td>
          <td>{{ $item->jumlah }}</td>
          <td>{{ $item->lokasi }}</td>
          <td>{{ $item->kondisi }}</td>
          <td>{{ $item->keterangan }}</td>
          <td>
            <a href="{{ route('inventaris.edit', $item->id) }}" class="btn btn-warning btn-sm">
              <i class="bi bi-pencil-square"></i> Edit
            </a>

            <form action="{{ route('inventaris.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">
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
