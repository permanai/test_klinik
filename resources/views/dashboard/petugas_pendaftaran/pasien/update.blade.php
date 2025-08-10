@extends('dashboard.app')
@section('content')
<div class="container-fluid">
    <div class="card card-info mt-3">
        <div class="card-header">
            <h3 class="card-title">Form Update Pendaftaran Pasien</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3 row" hidden>
                    <label for="nomorrm" class="col-sm-3 col-form-label fw-bold">Nomor RM</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nomorrm" name="nomorRm" value="{{ old('nomorRm', $pasien->nomorRm) }}">
                        <input type="hidden" name="pstProl" value="1">
                        <input type="hidden" name="pstPrb" value="1">
                        <input type="hidden" name="aktif" value="1">
                        <input type="hidden" name="ketAktif" value="1">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="name" class="col-sm-3 col-form-label fw-bold">Nama Pasien</label>
                    <div class="col-sm-2">
                        <select class="form-select form-control" id="sex" name="sex" required>
                            <option value="L" {{ old('sex', $pasien->sex) == 'L' ? 'selected' : '' }}>Tn.</option>
                            <option value="P" {{ old('sex', $pasien->sex) == 'P' ? 'selected' : '' }}>Ny.</option>
                        </select>
                    </div>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" id="name" name="nama" value="{{ old('nama', $pasien->nama) }}" placeholder="Nama Pasien">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="tempat" class="col-sm-3 col-form-label fw-bold">Tgl Lahir & Gol. Darah</label>
                    <div class="col-sm-9">
                        <div class="row">
                            <div class="col-sm-6">
                                <input type="date" class="form-control" id="tglLahir" name="tglLahir" value="{{ old('tglLahir', $pasien->tglLahir) }}">
                            </div>
                            <div class="col-sm-6 mb-3">
                                <select class="js-select2" id="golongan_darah" name="golDarah" required>
                                    <option value="">--Pilih Golongan Darah--</option>
                                    <option value="Tidak Tahu" {{ old('golDarah', $pasien->golDarah) == 'Tidak Tahu' ? 'selected' : '' }}>Tidak Tahu</option>
                                    <option value="A" {{ old('golDarah', $pasien->golDarah) == 'A' ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ old('golDarah', $pasien->golDarah) == 'B' ? 'selected' : '' }}>B</option>
                                    <option value="AB" {{ old('golDarah', $pasien->golDarah) == 'AB' ? 'selected' : '' }}>AB</option>
                                    <option value="O" {{ old('golDarah', $pasien->golDarah) == 'O' ? 'selected' : '' }}>O</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="nik" class="col-sm-3 col-form-label fw-bold">NIK & No HP</label>
                    <div class="col-sm-9">
                        <div class="row">
                            <div class="col-sm-6">
                                <input type="text" class="form-control" id="nik" name="noKtp" value="{{ old('noKtp', $pasien->noKtp) }}" placeholder="NIK">
                            </div>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" id="noKartu" name="noHp" value="{{ old('noHp', $pasien->noHp) }}" placeholder="No. HP">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="nik" class="col-sm-3 col-form-label fw-bold">Jenis Peserta & No Kartu</label>
                    <div class="col-sm-9">
                        <div class="row">
                            <div class="col-sm-6">
                                <select class="form-select form-control" id="jnsPeserta" name="jnsPeserta" required>    
                                    <option value="">--Pilih Jenis Peserta--</option>
                                    <option value="1" {{ old('jnsPeserta', $pasien->jnsPeserta) == '1' ? 'selected' : '' }}>JKN</option>
                                    <option value="2" {{ old('jnsPeserta', $pasien->jnsPeserta) == '2' ? 'selected' : '' }}>Non JKN</option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" id="nik" name="noKartu" value="{{ old('noKartu', $pasien->noKartu) }}" placeholder="No Kartu">
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="mb-3 row">
                    <label for="tempat" class="col-sm-3 col-form-label fw-bold">Alamat Lengkap</label>
                    <div class="col-sm-9">
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <input type="text" class="form-control" id="alamat" name="alamat" value="{{ old('alamat', $pasien->alamat) }}" placeholder="Alamat Lengkap">
                            </div>
                            <div class="col-sm-6 mb-3">
                                <select class="js-select2" id="kecamatan" name="KD_KECAMATAN" required>
                                    <option value="0">--Pilih Kecamatan--</option>
                                    @foreach ($kecamatans as $kecamatan)
                                        <option value="{{ $kecamatan->KD_KECAMATAN }}" {{ old('KD_KECAMATAN', $pasien->KD_KECAMATAN) == $kecamatan->KD_KECAMATAN ? 'selected' : '' }}>
                                            {{ $kecamatan->KECAMATAN }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="d-flex justify-content-end">
                    <a href="{{ route('pasien.index') }}" class="btn btn-secondary mx-2">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
