@extends('dashboard.app')
@section('content')
    <div class="container-fluid">
        <div class="card card-info mt-3">
            <div class="card-header">
                <h3 class="card-title">Riwayat Kunjungan Sudah Diperiksa</h3>
            </div>
            <div class="card-body" style="overflow-x: auto;">
                <table id="dataTableRiwayat" class="table-responsive display nowrap table table-striped table-bordered"
                    style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Pasien</th>
                            <th>Nama Pasien</th>
                            <th>Nomor RM</th>
                            <th>Poliklinik</th>
                            <th>Dokter</th>
                            <th>Tgl Daftar</th>
                            <th>Riwayat Medis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendaftarans as $key => $pendaftaran)
                            @if ($pendaftaran->status == 1)
                                <tr>
                                    <td class="text-center align-middle">{{ $key + 1 }}</td>
                                    <td class="align-middle">{{ $pendaftaran->pasien?->id ?? '-' }}</td>
                                    <td class="align-middle">{{ $pendaftaran->pasien?->nama ?? '-' }}</td>
                                    <td class="align-middle">{{ $pendaftaran->pasien?->nomorRm ?? '-' }}</td>
                                    <td class="align-middle">{{ $pendaftaran->poli?->namaPoli ?? '-' }}</td>
                                    <td class="align-middle">{{ $pendaftaran->practitioner?->namaPractitioner ?? '-' }}</td>
                                    <td class="align-middle">
                                        {{ \Carbon\Carbon::parse($pendaftaran->tglDaftar)->format('d-m-Y') }}
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm btn-riwayat"
                                            data-bs-toggle="modal" data-bs-target="#modal-riwayat-medis"
                                            data-tgl="{{ \Carbon\Carbon::parse($pendaftaran->tglDaftar)->format('d-m-Y') }}"
                                            data-suhu="{{ $pendaftaran->suhu ?? '-' }}"
                                            data-diastole="{{ $pendaftaran->diastole ?? '-' }}"
                                            data-heartRate="{{ $pendaftaran->heartRate ?? '-' }}"
                                            data-respRate="{{ $pendaftaran->respRate ?? '-' }}"
                                            data-tinggiBadan="{{ $pendaftaran->tinggiBadan ?? '-' }}"
                                            data-beratBadan="{{ $pendaftaran->beratBadan ?? '-' }}"
                                            data-keluhan="{{ $pendaftaran->keluhan ?? '-' }}"
                                            data-lingkarPerut="{{ $pendaftaran->lingkarPerut ?? '-' }}"
                                            data-subyektif="{{ $pendaftaran->subyektif ?? '-' }}"
                                            data-obyektif="{{ $pendaftaran->obyektif ?? '-' }}"
                                            data-assesment="{{ $pendaftaran->assesment ?? '-' }}"
                                            data-plan="{{ $pendaftaran->plan ?? '-' }}"
                                            data-instruksi="{{ $pendaftaran->instruksi ?? '-' }}"
                                            data-evaluasi="{{ $pendaftaran->evaluasi ?? '-' }}"
                                            data-practitioner="{{ $pendaftaran->practitioner?->namaPractitioner ?? '-' }}">
                                            <i class="fas fa-book"></i> Riwayat Medis
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>

                <!-- Modal Tunggal -->
                <div class="modal fade" id="modal-riwayat-medis" tabindex="-1" aria-labelledby="modalRiwayatMedisLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title" id="modalRiwayatMedisLabel">Rincian Riwayat</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal</th>
                                                <th>Suhu (C)</th>
                                                <th>Tensi (mmHg)</th>
                                                <th>Nadi (/menit)</th>
                                                <th>RR (/menit)</th>
                                                <th>Tinggi (cm)</th>
                                                <th>Berat (Kg)</th>
                                                <th>Instruksi & Evaluasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td rowspan="7">1</td>
                                                <td width="15%" rowspan="7">
                                                    <b>Rawat Jalan</b> <br>
                                                    <small id="modal-tgl"></small>
                                                </td>
                                                <td id="modal-suhu"></td>
                                                <td id="modal-diastole"></td>
                                                <td id="modal-heartRate"></td>
                                                <td id="modal-respRate"></td>
                                                <td id="modal-tinggiBadan"></td>
                                                <td id="modal-beratBadan"></td>
                                                <td rowspan="7">
                                                    <b>Instruksi:</b> <br>
                                                    <div id="modal-instruksi" style="white-space: pre-wrap;"></div>
                                                    <br>
                                                    <b>Evaluasi:</b> <br>
                                                    <div id="modal-evaluasi" style="white-space: pre-wrap;"></div>
                                                    <br>
                                                    <div class="text-center">
                                                        <img src="https://th.bing.com/th?id=OIP.mK2kr2iSUYk_Fvz9c5LDhQHaHa&w=250&h=250&c=8&rs=1&qlt=90&o=6&pid=3.1&rm=2"
                                                            alt="QR Code" style="max-width: 120px;">
                                                    </div>
                                                    <span id="modal-practitioner"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><b>Keluhan</b></td>
                                                <td colspan="8" id="modal-keluhan"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><b>Lingkar Perut</b></td>
                                                <td colspan="8" id="modal-lingkarPerut"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><b>Subyektif</b></td>
                                                <td colspan="8" id="modal-subyektif"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><b>Obyektif</b></td>
                                                <td colspan="8" id="modal-obyektif"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><b>Assessment</b></td>
                                                <td colspan="8" id="modal-assesment"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><b>Plan</b></td>
                                                <td colspan="8" id="modal-plan"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var modalRiwayat = document.getElementById('modal-riwayat-medis');
                modalRiwayat.addEventListener('show.bs.modal', function(event) {
                    var button = event.relatedTarget;

                    modalRiwayat.querySelector('#modal-tgl').textContent = button.getAttribute('data-tgl');
                    modalRiwayat.querySelector('#modal-suhu').textContent = button.getAttribute('data-suhu');
                    modalRiwayat.querySelector('#modal-diastole').textContent = button.getAttribute(
                        'data-diastole');
                    modalRiwayat.querySelector('#modal-heartRate').textContent = button.getAttribute(
                        'data-heartRate');
                    modalRiwayat.querySelector('#modal-respRate').textContent = button.getAttribute(
                        'data-respRate');
                    modalRiwayat.querySelector('#modal-tinggiBadan').textContent = button.getAttribute(
                        'data-tinggiBadan');
                    modalRiwayat.querySelector('#modal-beratBadan').textContent = button.getAttribute(
                        'data-beratBadan');
                    modalRiwayat.querySelector('#modal-keluhan').textContent = button.getAttribute(
                        'data-keluhan');
                    modalRiwayat.querySelector('#modal-lingkarPerut').textContent = button.getAttribute(
                        'data-lingkarPerut');
                    modalRiwayat.querySelector('#modal-subyektif').textContent = button.getAttribute(
                        'data-subyektif');
                    modalRiwayat.querySelector('#modal-obyektif').textContent = button.getAttribute(
                        'data-obyektif');
                    modalRiwayat.querySelector('#modal-assesment').textContent = button.getAttribute(
                        'data-assesment');
                    modalRiwayat.querySelector('#modal-plan').textContent = button.getAttribute('data-plan');
                    modalRiwayat.querySelector('#modal-instruksi').textContent = button.getAttribute(
                        'data-instruksi');
                    modalRiwayat.querySelector('#modal-evaluasi').textContent = button.getAttribute(
                        'data-evaluasi');
                    modalRiwayat.querySelector('#modal-practitioner').textContent = button.getAttribute(
                        'data-practitioner');
                });
            });
        </script>
    @endpush
@endsection
