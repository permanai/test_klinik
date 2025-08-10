@extends('dashboard.app')
@section('content')
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center ">
                <h3 class="mb-0 fw-bold">Data Kasir</h3>
                <div>
                    <a href="{{ route('dashboard.kasir.index') }}" class="btn btn-primary btn-sm">Data Penjualan Obat</a>
                    <button class="btn btn-warning btn-sm text-white">Laporan Pasien Bulanan</button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="dataTable" class="display nowrap table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center">ID</th>
                            <th>Nama Pasien</th>
                            <th>Nama Obat</th>
                            <th>Qty</th>
                            <th>Tagihan</th>
                            <th>Status</th>
                            <th class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiObats as $transaksi)
                        <tr>
                            <td class="text-center align-middle">{{ $transaksi->id }}</td>
                            <td class="align-middle">{{ $transaksi->pasien->nama ?? 'N/A' }}</td>
                            <td class="align-middle">{{ $transaksi->obat->nama ?? 'N/A' }}</td>
                            <td class="align-middle">{{ $transaksi->qty }}</td>
                            <td class="align-middle">Rp {{ number_format($transaksi->tagihan, 0, ',', '.') }}</td>
                            <td class="align-middle">
                                @if($transaksi->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($transaksi->status === 'paid')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($transaksi->status) }}</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                {{-- <a href="{{ route('transaksi_obat.show', $transaksi->id) }}" class="btn btn-primary btn-sm mb-1">
                                    <i class="bi bi-eye-fill"></i> Detail
                                </a> --}}
                                {{-- @if($transaksi->status === 'pending')
                                    <form action="{{ route('transaksi_obat.bayar', $transaksi->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-cash-stack"></i> Bayar
                                        </button>
                                    </form>
                                @endif --}}
                            </td>
                        </tr>
                        @endforeach
                        @if($transaksiObats->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center">Data transaksi obat tidak tersedia.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
