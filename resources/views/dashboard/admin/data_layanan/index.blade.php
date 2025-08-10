@extends('dashboard.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0 fw-bold">Data Layanan Poli</h3>
                <a href="{{ route('dashboard.admin.data_layanan.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Tambah Poli
                </a>
            </div>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table id="dataTable" class="display nowrap table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Poli</th>
                        <th>Nama Poli</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($polis as $i => $poli)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $poli->kodePoli }}</td>
                            <td>{{ $poli->namaPoli }}</td>
                            <td class="text-center">
                                <a href="{{ route('dashboard.admin.data_layanan.edit', $poli->id) }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Ubah
                                </a>
                                <form action="{{ route('dashboard.admin.data_layanan.destroy', $poli->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus poli ini?')">
                                        <i class="fas fa-trash"></i> Hapus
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
