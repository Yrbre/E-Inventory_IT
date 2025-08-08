<div>


    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">

                        <h1>
                            <i class="fas fa-user mr-2"></i>
                            {{ $title }}
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home mr-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item active"><i class="fas fa-users mr-1"></i>{{ $title }}</li>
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
                            <button wire:click="create" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#createModal"><i class="fas fa-plus mr-1 "></i>Tambah Data</button>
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
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="15">15</option>
                                <option value="20">20</option>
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
                                    <th>NAMA</th>
                                    <th>EMAIL</th>
                                    <th>ROLE</th>
                                    <th class="text-center align-middle">
                                        <i class="fas fa-cogs"></i>
                                    </th>
                                </tr>
                            </thead>
                            @foreach ($user as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->email }}</td>

                                @if ($item->role == 'Super Admin')
                                <td>
                                    <span class="badge badge-info">
                                        {{ $item->role }}
                                    </span>
                                </td>
                                @else
                                <td>
                                    <span class="badge badge-secondary">
                                        {{ $item->role }}
                                    </span>
                                </td>
                                @endif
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
                        {{ $user->links() }}
                    </div>
                </div>


            </div>


        </section>

        {{-- Create Modal --}}
        @include('livewire.superadmin.user.create')
        {{-- Create Modal --}}

        {{-- Close Modal --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Livewire.on('closeCreateModal', () => {
                    $('#createModal').modal('hide');
                    Swal.fire({
                        title: "Data Berhasil DiTambahkan",
                        text: "Anda Sudah Berhasil Menambahkan Data User",
                        icon: "success"
                    });
                });
            });
        </script>
        {{-- Close Modal --}}

        {{-- edit Modal --}}
        @include('livewire.superadmin.user.edit')
        {{-- edit Modal --}}

        {{-- Close editModal --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Livewire.on('closeEditModal', () => {
                    $('#editModal').modal('hide');
                    Swal.fire({
                        title: "Data Berhasil Di Ubah",
                        text: "Anda Sudah Berhasil Merubah Data User",
                        icon: "success",
                        showConfirmButton: false,
                        timer: 1000
                    });
                });
            });
        </script>
        {{-- Close editModal --}}

        {{-- delete Modal --}}
        @include('livewire.superadmin.user.delete')
        {{-- delete Modal --}}

        {{-- Close deleteModal --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Livewire.on('closeDeleteModal', () => {
                    $('#deleteModal').modal('hide');
                    Swal.fire({
                        title: "Data Berhasil Di Hapus",
                        text: "Anda Sudah Berhasil Menghapus Data User",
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