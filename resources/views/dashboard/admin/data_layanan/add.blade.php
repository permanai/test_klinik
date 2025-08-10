@extends('dashboard.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="mb-0 fw-bold">Tambah Layanan Poli</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard.admin.data_layanan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="kodePoli" class="form-label">Kode Poli</label>
                <input type="text" class="form-control @error('kodePoli') is-invalid @enderror" id="kodePoli" name="kodePoli" value="{{ old('kodePoli') }}" required>
                @error('kodePoli')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="namaPoli" class="form-label">Nama Poli</label>
                <input type="text" class="form-control @error('namaPoli') is-invalid @enderror" id="namaPoli" name="namaPoli" value="{{ old('namaPoli') }}" required>
                @error('namaPoli')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('dashboard.admin.data_layanan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
