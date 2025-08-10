@extends('dashboard.app')
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="mb-0 fw-bold">Ubah Data Obat</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard.admin.data_obat.update', $obat->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_obat" class="form-label">Nama Obat</label>
                <input type="text" name="nama_obat" id="nama_obat" 
                    class="form-control @error('nama_obat') is-invalid @enderror" 
                    value="{{ old('nama_obat', $obat->nama_obat) }}" required>
                @error('nama_obat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="text" name="harga" id="harga" 
                    class="form-control @error('harga') is-invalid @enderror" 
                    value="{{ old('harga', $obat->harga) }}" required>
                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" id="stok" 
                    class="form-control @error('stok') is-invalid @enderror" 
                    value="{{ old('stok', $obat->stok) }}" required>
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="Tersedia" {{ (old('status', $obat->status) == 'Tersedia') ? 'selected' : '' }}>Tersedia</option>
                    <option value="Habis" {{ (old('status', $obat->status) == 'Habis') ? 'selected' : '' }}>Habis</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('dashboard.admin.data_obat.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
