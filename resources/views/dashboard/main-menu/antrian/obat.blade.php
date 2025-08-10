<!-- Obat Card -->
<div id="obat" class="card" style="display: none;">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title">Obat</h3>
        </div>
    </div>
    <div class="card-body">
        <form id="formTambahObat">
            <div class="row mb-3">
                <div class="mb-3">
                    <label for="obat_id" class="form-label">Obat</label>
                    <select name="obat_id" id="obat_id" class="form-select">
                        <option value="">-- Pilih Obat --</option>
                        @foreach ($obats as $obat)
                            <option value="{{ $obat->id }}" data-harga="{{ $obat->harga }}">
                                {{ $obat->nama_obat }}
                            </option>
                        @endforeach
                    </select>

                </div>

                <div class="col-2">
                    <label for="qtyInput" class="form-label">Jumlah</label>
                    <input type="number" id="qtyInput" class="form-control" placeholder="Jumlah" min="1"
                        required />
                </div>
                <div class="col-3">
                    <label for="hargaInputObat" class="form-label">Harga</label>
                    <input type="text" id="hargaInputObat" class="form-control" readonly />
                </div>
                <div class="col-2 mt-2">
                    <button class="btn btn-primary btn-sm form-control mt-4" type="submit">
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                </div>
            </div>
        </form>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th>Obat</th>
                    <th width="5%">Qty</th>
                    <th width="20%">Harga</th>
                    <th width="20%">Subtotal</th>
                    <th width="5%"></th>
                </tr>
            </thead>
            <tbody id="obatTableBody">
                <!-- Data Obat Ditambahkan di Sini -->
            </tbody>
        </table>
    </div>
</div>



@push('scripts')
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });

    $(document).ready(function() {
        $('#obat_id').on('change', function() {
            const harga = $(this).find(':selected').data('harga') || 0;
            $('#hargaInputObat').val(harga ? `Rp. ${new Intl.NumberFormat('id-ID').format(harga)}` : '');
        });

        $('#formTambahObat').on('submit', function(e) {
            e.preventDefault();

            const obat_id = $('#obat_id').val();
            const qty = parseInt($('#qtyInput').val());
            const selectedOption = $('#obat_id').find(':selected');
            const harga = selectedOption.data('harga') || 0;

            if (!obat_id || !qty || qty < 1 || !harga) {
                alert('Pastikan semua field terisi dengan benar!');
                return;
            }

            $.ajax({
                url: "{{ route('transaksi_obat.store') }}",
                method: "POST",
                data: {
                    obat_id: obat_id,
                    qty: qty,
                    // pasien_id: xxx, // kalau ada pasien_id, bisa ditambahkan
                    // tindakan_id: xxx // kalau ada tindakan_id
                },
                success: function(response) {
                    alert(response.message);

                    const subtotal = harga * qty;
                    const formattedHarga = `Rp. ${new Intl.NumberFormat('id-ID').format(harga)}`;
                    const formattedSubtotal = `Rp. ${new Intl.NumberFormat('id-ID').format(subtotal)}`;
                    const tableBody = $('#obatTableBody');
                    const newRow = `
                        <tr>
                            <td>${tableBody.find('tr').length + 1}</td>
                            <td>${selectedOption.text()}</td>
                            <td>${qty}</td>
                            <td>${formattedHarga}</td>
                            <td>${formattedSubtotal}</td>
                            <td><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td>
                        </tr>`;
                    tableBody.append(newRow);

                    $('#formTambahObat')[0].reset();
                    $('#hargaInputObat').val('');
                },
                error: function(xhr) {
                    let errMsg = 'Gagal menyimpan data obat!';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    }
                    alert(errMsg);
                }
            });
        });
    });
</script>

@endpush
