<!-- Modal -->
<div wire:ignore.self class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-edit mr-1"></i> Edit {{$title}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">


                <div class="row">

                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <span class="text-danger">*</span>

                    <input wire:model="nama_barang" type="text" class="form-control @error('nama_barang')is-invalid
                    @enderror" placeholder="Masukan Nama Barang" readonly>

                    @error('nama_barang')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>


                <div class="row mt-2">
                    <label for="kategori_id" class="form-label">Kategori</label>
                    <span class="text-danger">*</span>

                    <select id="kategori_id" wire:model="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror">
                        <option value="">--Pilih Kategori--</option>
                        @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>

                    @error('kategori_id')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="nama_pengguna" class="form-label">Penanggung Jawab</label>
                    <span class="text-danger">*</span>

                    <input wire:model="nama_pengguna" type="text" class="form-control @error('nama_pengguna')is-invalid
                    @enderror" placeholder="Masukan Penanggung Jawab">

                    @error('nama_pengguna')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="dept" class="form-label">Department</label>
                    <span class="text-danger">*</span>

                    <input wire:model="dept" type="text" class="form-control @error('dept')is-invalid
                    @enderror" placeholder="Masukan Department">

                    @error('dept')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="lokasi" class="form-label">Lokasi</label>
                    <span class="text-danger">*</span>

                    <input wire:model="lokasi" type="text" class="form-control @error('lokasi')is-invalid
                    @enderror" placeholder="Masukan Lokasi">

                    @error('lokasi')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="sn" class="form-label">Serial Number</label>
                    <span class="text-danger">*</span>

                    <input wire:model="sn" type="text" class="form-control @error('sn')is-invalid
                    @enderror" placeholder="Masukan Serial Number" readonly>

                    @error('sn')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="merek" class="form-label">Merek</label>
                    <span class="text-danger">*</span>

                    <input wire:model="merek" type="text" class="form-control @error('merek')is-invalid
                    @enderror" placeholder="Masukan Merek" readonly>

                    @error('merek')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="tipe_model" class="form-label">Tipe / Model</label>
                    <span class="text-danger">*</span>

                    <input wire:model="tipe_model" type="text" class="form-control @error('tipe_model')is-invalid
                    @enderror" placeholder="Masukan Tipe / Model" readonly>

                    @error('tipe_model')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="os" class="form-label">Operating System</label>
                    <span class="text-danger">*</span>

                    <input wire:model="os" type="text" class="form-control @error('os')is-invalid
                    @enderror" placeholder="Masukan Operating System">

                    @error('os')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="ram" class="form-label">RAM (GB)</label>
                    <span class="text-danger">*</span>

                    <input wire:model="ram" type="number" class="form-control @error('ram')is-invalid
                    @enderror" placeholder="Masukan RAM (GB)">

                    @error('ram')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="rom" class="form-label">ROM (GB)</label>
                    <span class="text-danger">*</span>

                    <input wire:model="rom" type="number" class="form-control @error('rom')is-invalid
                    @enderror" placeholder="Masukan ROM (GB)">

                    @error('rom')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="kondisi" class="form-label">Kondisi</label>
                    <span class="text-danger">*</span>

                    <select id="kondisi" wire:model="kondisi" class="form-control @error('kondisi') is-invalid
                        @enderror">
                        <option value="">--Pilih Kondisi--</option>
                        <option value="Baru">Baru</option>
                        <option value="Bekas">Bekas</option>
                        <option value="Rusak">Rusak</option>
                    </select>

                    @error('kondisi')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="status" class="form-label">Status</label>
                    <span class="text-danger">*</span>

                    <select id="status" wire:model="status" class="form-control @error('status') is-invalid
                        @enderror">
                        <option value="">--Pilih Status--</option>
                        <option value="Aktif">Aktif</option>
                        <option value="Spare">Spare</option>
                        <option value="Dispose">Dispose</option>
                    </select>

                    @error('status')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="network" class="form-label">Network</label>
                    <span class="text-danger">*</span>

                    <select id="network" wire:model="network" class="form-control @error('network') is-invalid
                        @enderror">
                        <option value="">--Pilih Network--</option>
                        <option value="Online">Online</option>
                        <option value="Offline">Offline</option>
                    </select>

                    @error('network')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">
                    <label for="tanggal_datang" class="form-label">Tanggal Datang</label>
                    <span class="text-danger">*</span>

                    <input wire:model="tanggal_datang" type="date" class="form-control @error('tanggal_datang') is-invalid @enderror" readonly>

                    @error('tanggal_datang')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">

                    <label for="keterangan" class="form-label">Keterangan</label>


                    <input wire:model="keterangan" type="text" class="form-control @error('keterangan')is-invalid
                    @enderror" placeholder="Masukan Keterangan">

                    @error('keterangan')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="row mt-2">
                    <label for="dispose_at" class="form-label">Tanggal Dispose</label>


                    <input wire:model="dispose_at" type="date" class="form-control @error('dispose_at') is-invalid @enderror">

                    @error('dispose_at')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fas fa-times mr-2"></i>Tutup</button>
                <button wire:click="update({{ $barang_id }})" type="button" class="btn btn-warning btn-sm"><i class="fas fa-edit mr-2"></i>Update {{ $title }}</button>
            </div>
        </div>
    </div>
</div>