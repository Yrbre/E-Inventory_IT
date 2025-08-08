<div>


    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">

                        <h1>
                            <i class="fas fa-warehouse mr-2"></i>
                            {{ $title }}
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home mr-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item active"><i class="fas fa-warehouses mr-1"></i>{{ $title }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>


        <section class="content">


            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <div>
                            <button wire:click="create" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#createModal"><i class="fas fa-plus mr-1 "></i>Tambah {{$title}}</button>
                        </div>

                        <div class="btn-group dropleft">
                            <button type="button" class="btn btn-sm btn-warning dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-print mr-1"></i>
                                Cetak
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item text-success" href="#"><i class="fas fa-file-excel mr-1"></i>Excel</a>
                                <a class="dropdown-item text-danger" href="#"><i class="fas fa-file-pdf mr-1"></i>PDF</a>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card-body">
                    <div class="mb-2 d-flex justify-content-between">
                        <div class="col-1">
                            <select wire:model.live="paginate" class="form-control form-control-sm">
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="500">500</option>
                            </select>
                        </div>
                        <div>
                            <input wire:model.live="search" type="text" class="form-control form-control-sm" placeholder="Search">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table bg-info">
                                <tr>
                                    <th>NO</th>
                                    <th>ID BARANG</th>
                                    <th>KATEGORI</th>
                                    <th>PENANGGUNG JAWAB</th>
                                    <th>DEPT</th>
                                    <th>LOKASI</th>
                                    <th>SN</th>
                                    <th>MEREK</th>
                                    <th>TIPE</th>
                                    <th>OS</th>
                                    <th>RAM (GB)</th>
                                    <th>ROM (GB)</th>
                                    <th>KONDISI</th>
                                    <th>STATUS</th>
                                    <th>NETWORK</th>
                                    <th>TANGGAL DATANG</th>
                                    <th>TANGGAL DISPOSE</th>
                                    <th>KETERANGAN</th>
                                    <th class="text-center align-middle">
                                        <i class="fas fa-cogs"></i>
                                    </th>
                                </tr>
                            </thead>
                            @foreach ($barang as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $item->nama_pengguna }}</td>
                                <td>{{ $item->dept }}</td>
                                <td>{{ $item->lokasi }}</td>
                                <td>{{ $item->sn }}</td>
                                <td>{{ $item->merek }}</td>
                                <td>{{ $item->tipe_model }}</td>
                                <td>{{ $item->os }}</td>
                                <td>{{ $item->ram }}</td>
                                <td>{{ $item->rom }}</td>
                                <td>
                                    @if ($item->kondisi == 'Baru')
                                    <span class="badge badge-primary">
                                        {{ $item->kondisi }}
                                    </span>
                                    @elseif ($item->kondisi == 'Bekas')
                                    <span class="badge badge-secondary">
                                        {{ $item->kondisi }}
                                    </span>
                                    @elseif ($item->kondisi == 'Rusak')
                                    <span class="badge badge-danger">
                                        {{ $item->kondisi }}
                                    </span>
                                    @else
                                    <span class="badge badge-dark">
                                        {{ $item->kondisi }}
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->status == 'Aktif')
                                    <span class="badge badge-primary">
                                        {{ $item->status }}
                                    </span>
                                    @elseif ($item->status == 'Spare')
                                    <span class="badge badge-secondary">
                                        {{ $item->status }}
                                    </span>
                                    @elseif ($item->status == 'Dispose')
                                    <span class="badge badge-danger">
                                        {{ $item->status }}
                                    </span>
                                    @else
                                    <span class="badge badge-dark">
                                        {{ $item->status }}
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->network == 'Online')
                                    <span class="badge badge-primary">
                                        {{ $item->network }}
                                    </span>
                                    @elseif ($item->network == 'Offline')
                                    <span class="badge badge-secondary">
                                        {{ $item->network }}
                                    </span>
                                    @else
                                    <span class="badge badge-dark">
                                        {{ $item->network }}
                                    </span>
                                    @endif
                                </td>
                                <td>{{ $item->tanggal_datang }}</td>
                                <td>{{ $item->dispose_at }}</td>
                                <td>{{ $item->keterangan }}</td>

                                <td class="text-center align-middle">
                                    <button wire:click="edit({{ $item->id }})" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editModal">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button wire:click="confirm({{ $item->id }})" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>

                            </tr>
                            @endforeach
                        </table>
                        <!-- PIGINATION -->
                        {{ $barang->links() }}
                    </div>
                </div>


            </div>


        </section>

        {{-- Create Modal --}}
        @include('livewire.superadmin.barang.create')
        {{-- Create Modal --}}

        {{-- Close Modal --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Livewire.on('closeCreateModal', () => {
                    $('#createModal').modal('hide');
                    Swal.fire({
                        title: "Data Berhasil DiTambahkan",
                        text: "Anda Sudah Berhasil Menambahkan Data Barang",
                        icon: "success"
                    });
                });
            });
        </script>
        {{-- Close Modal --}}

        {{-- edit Modal --}}
        @include('livewire.superadmin.barang.edit')
        {{-- edit Modal --}}

        {{-- Close editModal --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Livewire.on('closeEditModal', () => {
                    $('#editModal').modal('hide');
                    Swal.fire({
                        title: "Data Berhasil Di Ubah",
                        text: "Anda Sudah Berhasil Merubah Data Barang",
                        icon: "success",
                        showConfirmButton: false,
                        timer: 1000
                    });
                });
            });
        </script>
        {{-- Close editModal --}}

        {{-- delete Modal --}}
        @include('livewire.superadmin.barang.delete')
        {{-- delete Modal --}}

        {{-- Close deleteModal --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Livewire.on('closeDeleteModal', () => {
                    $('#deleteModal').modal('hide');
                    Swal.fire({
                        title: "Data Berhasil Di Hapus",
                        text: "Anda Sudah Berhasil Menghapus Data Barang",
                        icon: "success",
                        showConfirmButton: false,
                        timer: 1000
                    });
                });
            });
        </script>
        {{-- Close deleteModal --}}

    </div>



</div>