<!-- Modal -->
<div wire:ignore.self class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-trash mr-1"></i> Hapus {{$title}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-4">
                        Nama Barang
                    </div>
                    <div class="col-8">
                        : {{ $nama_barang }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        kategori
                    </div>
                    <div class="col-8">
                        : {{ $nama_kategori }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Penanggung jawab
                    </div>
                    <div class="col-8">
                        : {{ $nama_pengguna }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Department
                    </div>
                    <div class="col-8">
                        : {{ $dept }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Lokasi
                    </div>
                    <div class="col-8">
                        : {{ $lokasi }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Serial Number
                    </div>
                    <div class="col-8">
                        : {{ $sn }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Merek
                    </div>
                    <div class="col-8">
                        : {{ $merek }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Tipe / Model
                    </div>
                    <div class="col-8">
                        : {{ $tipe_model }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Operating System
                    </div>
                    <div class="col-8">
                        : {{ $os }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        RAM (GB)
                    </div>
                    <div class="col-8">
                        : {{ $ram }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        ROM (GB)
                    </div>
                    <div class="col-8">
                        : {{ $rom }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Kondisi
                    </div>
                    <div class="col-8">
                        : {{ $kondisi }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Status
                    </div>
                    <div class="col-8">
                        : {{ $status }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Network
                    </div>
                    <div class="col-8">
                        : {{ $network }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Tanggal Datang
                    </div>
                    <div class="col-8">
                        : {{ $tanggal_datang }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Keterangan
                    </div>
                    <div class="col-8">
                        : {{ $keterangan }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        Tanggal Dispose
                    </div>
                    <div class="col-8">
                        : {{ $dispose_at }}
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fas fa-times mr-2"></i>Tutup</button>
                <button wire:click="destroy({{ $barang_id }})" type="button" class="btn btn-danger btn-sm"><i class="fas fa-trash mr-2"></i>Hapus {{ $title }}</button>
            </div>
        </div>
    </div>
</div>