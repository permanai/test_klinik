<!-- Tindakan Card -->
<div id="tindakan" class="card" style="display: none;">
    <div class="card-header">
        <h5 class="card-title">Tindakan</h5>
    </div>
    <div class="card-body">
       <form action="{{ route('pemeriksaan.tindakan.store', $pemeriksaan->id) }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $pemeriksaan->id }}">
            <label for="tindakan_id">Pilih Tindakan</label>
            <select name="tindakan_id" class="form-control js-select2">
                <option value="">-- Pilih Tindakan --</option>
                @foreach ($tindakans as $tindakan)
                    <option value="{{ $tindakan->id }}"
                        {{ old('tindakan_id', $pemeriksaan->tindakan_id ?? '') == $tindakan->id ? 'selected' : '' }}>
                        {{ $tindakan->nama_tindakan }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary mt-3">Simpan</button>
        </form>



        <hr>

        <table class="table table-bordered table-striped mt-3">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th>Tindakan</th>
                    <th width="20%">Harga</th>
                    <th width="5%">Aksi</th>
                </tr>
            </thead>
            <tbody id="tindakanTableBody">
                @forelse ($pendaftaran->tindakan ?? [] as $index => $tdk)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $tdk->nama_tindakan }}</td>
                        <td>{{ number_format($tdk->harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <form action="" method="POST" onsubmit="return confirm('Hapus tindakan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">&times;</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada tindakan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
