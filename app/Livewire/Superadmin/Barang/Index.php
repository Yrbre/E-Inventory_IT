<?php

namespace App\Livewire\Superadmin\Barang;

use App\Models\Barang;
use App\Models\Kategori;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class Index extends Component
{
    use withPagination;
    protected $paginationTheme = 'bootstrap';
    public $paginate = '25';
    public $search = '';
    public $nama_barang, $nama_pengguna, $dept, $lokasi, $sn, $merek, $tipe_model, $os, $ram, $rom, $kondisi, $status, $network, $tanggal_datang, $keterangan, $dispose_at, $barang_id, $kategori_id;
    public $kategoris = [];
    public $nama_kategori;
    public function render()
    {
        $this->kategoris = Kategori::orderBy('nama_kategori', 'asc')->get();
        $data = array(
            'title' => 'Data Barang',
            'barang' => Barang::with('kategori')
                ->where('nama_barang', 'like', '%' . $this->search . '%')
                ->orWhere('nama_pengguna', 'like', '%' . $this->search . '%')
                ->orWhere('lokasi', 'like', '%' . $this->search . '%')
                ->orderBy('nama_barang', 'asc')
                ->paginate($this->paginate),
        );
        return view('livewire.superadmin.barang.index', $data);
    }
    public function create()
    {
        $this->resetValidation();
        $this->reset([
            'nama_barang',
            'nama_pengguna',
            'dept',
            'lokasi',
            'sn',
            'merek',
            'tipe_model',
            'os',
            'ram',
            'rom',
            'kondisi',
            'status',
            'network',
            'tanggal_datang',
            'keterangan',
            'dispose_at'
        ]);
    }
    public function store()
    {
        $this->validate(
            [
                'nama_barang'       => 'required|unique:barangs,nama_barang',
                'kategori_id'       => 'required',
                'nama_pengguna'     => 'required',
                'dept'              => 'required',
                'lokasi'            => 'required',
                'sn'                => 'required|unique:barangs,sn',
                'merek'             => 'required',
                'tipe_model'        => 'required',
                'os'                => 'nullable',
                'ram'               => 'nullable',
                'rom'               => 'nullable',
                'kondisi'           => 'required',
                'status'            => 'required',
                'network'           => 'required',
                'tanggal_datang'    => 'required',
                'keterangan'        => 'nullable',
                'dispose_at'        => 'nullable',
            ],
            [
                'nama_barang.required'      => 'Nama Barang Tidak Boleh Kosong',
                'nama_barang.unique'        => 'ID Sudah Digunakan',
                'kategori_id.required'      => 'Kategori Tidak Boleh Kosong',
                'nama_pengguna.required'    => 'Nama User Tidak Boleh Kosong',
                'dept.required'             => 'Department Tidak Boleh Kosong',
                'lokasi.required'           => 'Lokasi Tidak Boleh Kosong',
                'sn.required'               => 'Serial Number Tidak Boleh Kosong',
                'merek.required'            => 'Merek Tidak Boleh Kosong',
                'tipe_model.required'       => 'Tipe Tidak Boleh Kosong',
                'kondisi.required'          => 'Kondisi Tidak Boleh Kosong',
                'status.required'           => 'Status Tidak Boleh Kosong',
                'network.required'          => 'Network Tidak Boleh Kosong',
                'tanggal_datang.required'   => 'Tanggal Datang Tidak Boleh Kosong',
            ]
        );
        $barang                 = new Barang;
        $barang->nama_barang    = $this->nama_barang;
        $barang->kategori_id    = $this->kategori_id;
        $barang->nama_pengguna  = $this->nama_pengguna;
        $barang->dept           = $this->dept;
        $barang->lokasi         = $this->lokasi;
        $barang->sn             = $this->sn;
        $barang->merek          = $this->merek;
        $barang->tipe_model     = $this->tipe_model;
        $barang->os             = $this->os;
        $barang->ram            = $this->ram;
        $barang->rom            = $this->rom;
        $barang->kondisi        = $this->kondisi;
        $barang->status         = $this->status;
        $barang->network        = $this->network;
        $barang->tanggal_datang = $this->tanggal_datang;
        $barang->keterangan     = $this->keterangan;
        $barang->dispose_at     = $this->dispose_at;


        $barang->save();



        $this->dispatch('closeCreateModal');
    }
    public function edit($id)
    {
        $this->resetValidation();
        $barang = Barang::findOrFail($id);
        $this->nama_barang     = $barang->nama_barang;
        $this->kategori_id     = $barang->kategori_id;
        $this->nama_pengguna   = $barang->nama_pengguna;
        $this->dept            = $barang->dept;
        $this->lokasi          = $barang->lokasi;
        $this->sn              = $barang->sn;
        $this->merek           = $barang->merek;
        $this->tipe_model      = $barang->tipe_model;
        $this->os              = $barang->os;
        $this->ram             = $barang->ram;
        $this->rom             = $barang->rom;
        $this->kondisi         = $barang->kondisi;
        $this->status          = $barang->status;
        $this->network         = $barang->network;
        $this->tanggal_datang  = $barang->tanggal_datang;
        $this->keterangan      = $barang->keterangan;
        $this->dispose_at      = $barang->dispose_at;
        $this->barang_id       = $barang->id;
    }

    public function update($id)
    {
        $barang = Barang::findOrFail($id);
        $this->validate(
            [
                'nama_barang'       => 'required|unique:barangs,nama_barang,' . $id,
                'nama_pengguna'     => 'required',
                'dept'              => 'required',
                'lokasi'            => 'required',
                'sn'                => 'required|unique:barangs,sn,' . $id,
                'merek'             => 'required',
                'tipe_model'        => 'required',
                'os'                => 'nullable',
                'ram'               => 'nullable',
                'rom'               => 'nullable',
                'kondisi'           => 'required',
                'status'            => 'required',
                'network'           => 'required',
                'tanggal_datang'    => 'required',
                'keterangan'        => 'nullable',
                'dispose_at'        => 'nullable',


            ],
            [
                'nama_barang.required'      => 'Nama Barang Tidak Boleh Kosong',
                'nama_barang.unique'        => 'ID Sudah Digunakan',
                'nama_pengguna.required'    => 'Nama User Tidak Boleh Kosong',
                'dept.required'             => 'Department Tidak Boleh Kosong',
                'lokasi.required'           => 'Lokasi Tidak Boleh Kosong',
                'sn.required'               => 'Serial Number Tidak Boleh Kosong',
                'merek.required'            => 'Merek Tidak Boleh Kosong',
                'tipe_model.required'       => 'Tipe Tidak Boleh Kosong',
                'kondisi.required'          => 'Kondisi Tidak Boleh Kosong',
                'status.required'           => 'Status Tidak Boleh Kosong',
                'network.required'          => 'Network Tidak Boleh Kosong',
                'tanggal_datang.required'   => 'Tanggal Datang Tidak Boleh Kosong',


            ]
        );

        $barang->nama_barang     = $this->nama_barang;
        $barang->kategori_id     = $this->kategori_id;
        $barang->nama_pengguna   = $this->nama_pengguna;
        $barang->dept            = $this->dept;
        $barang->lokasi          = $this->lokasi;
        $barang->sn              = $this->sn;
        $barang->merek           = $this->merek;
        $barang->tipe_model      = $this->tipe_model;
        $barang->os              = $this->os;
        $barang->ram             = $this->ram;
        $barang->rom             = $this->rom;
        $barang->kondisi         = $this->kondisi;
        $barang->status          = $this->status;
        $barang->network         = $this->network;
        $barang->tanggal_datang  = $this->tanggal_datang;
        $barang->keterangan      = $this->keterangan;
        $barang->dispose_at      = $this->dispose_at;

        $barang->save();

        $this->dispatch('closeEditModal');
    }
    public function confirm($id)
    {
        $barang = Barang::with('kategori')->findOrFail($id);
        $this->nama_barang     = $barang->nama_barang;
        $this->nama_kategori   = $barang->kategori->nama_kategori;
        $this->nama_pengguna   = $barang->nama_pengguna;
        $this->dept            = $barang->dept;
        $this->lokasi          = $barang->lokasi;
        $this->sn              = $barang->sn;
        $this->merek           = $barang->merek;
        $this->tipe_model      = $barang->tipe_model;
        $this->os              = $barang->os;
        $this->ram             = $barang->ram;
        $this->rom             = $barang->rom;
        $this->kondisi         = $barang->kondisi;
        $this->status          = $barang->status;
        $this->network         = $barang->network;
        $this->tanggal_datang  = $barang->tanggal_datang;
        $this->keterangan      = $barang->keterangan;
        $this->dispose_at      = $barang->dispose_at;
        $this->barang_id       = $barang->id;
    }
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        $this->dispatch('closeDeleteModal');
    }
}
