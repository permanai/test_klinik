{{-- <div id="diagnosa" class="card">
    <div class="card-header">
        <h5 class="card-title">Diagnosa</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('diagnosa.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="diagnosa">Diagnosa</label>
                        <input type="hidden" name="id" value="{{ $pemeriksaan->id }}">
                        <textarea 
                            name="diagnosa" 
                            id="diagnosa" 
                            class="form-control" 
                            rows="2" 
                            placeholder="Masukkan diagnosa...">{{ $pemeriksaan->diagnosa }}</textarea>
                    </div>
                </div>
                <div class="col-sm-12 mt-3">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary form-control">Simpan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div> --}}
