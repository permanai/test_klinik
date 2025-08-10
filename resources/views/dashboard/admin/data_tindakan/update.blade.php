@extends('dashboard.app')
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="mb-0 fw-bold">Edit Data Tindakan</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard.admin.data_tindakan.update', $tindakan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_tindakan" class="form-label">Nama Tindakan</label>
                <input type="text" name="nama_tindakan" class="form-control" value="{{ old('nama_tindakan', $tindakan->nama_tindakan) }}" placeholder="Masukkan nama tindakan">
                @error('nama_tindakan') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" value="{{ old('harga', $tindakan->harga) }}" placeholder="Masukkan harga">
                @error('harga') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('dashboard.admin.data_tindakan.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
