@extends('dashboard.app')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center ">
            <h3 class="mb-0 fw-bold">Data Obat</h3>
            <div>
                <a href="{{ route('dashboard.admin.data_obat.create') }}" class="btn btn-sm btn-primary ">
                    <i class="fas fa-plus"></i> Tambah Data
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table id="dataTable" class="display nowrap table table-striped table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Obat</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($obats as $index => $obat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>Rp. {{ number_format($obat->harga, 0, ',', '.') }}</td>
                    <td>{{ $obat->stok }}</td>
                    <td>{{ $obat->status }}</td>
                    <td class="text-center">
                        <a href="{{ route('dashboard.admin.data_obat.edit', $obat->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Ubah
                        </a>
                        <form action="{{ route('dashboard.admin.data_obat.destroy', $obat->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Apakah Anda yakin untuk menghapus obat ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($obats->isEmpty())
                <tr>
                    <td colspan="6" class="text-center">Data obat kosong.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
