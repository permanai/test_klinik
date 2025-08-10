@extends('dashboard.app')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="mb-0 fw-bold">Data Tindakan</h3>
            <div>
                <a href="{{ route('dashboard.admin.data_tindakan.create') }}" class="btn btn-sm btn-primary">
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
                    <th>Nama Tindakan</th>
                    <th>Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tindakans as $index => $tindakan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $tindakan->nama_tindakan }}</td>
                    <td>Rp. {{ number_format($tindakan->harga, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <a href="{{ route('dashboard.admin.data_tindakan.edit', $tindakan->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Ubah
                        </a>
                        <form action="{{ route('dashboard.admin.data_tindakan.destroy', $tindakan->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin untuk menghapus tindakan ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($tindakans->isEmpty())
                <tr>
                    <td colspan="4" class="text-center">Data tindakan kosong.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
