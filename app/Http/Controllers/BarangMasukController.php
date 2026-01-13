<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Supplier;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class BarangMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('barang-masuk.index', [
            'barangs'      => Barang::all(),
            'barangsMasuk' => BarangMasuk::all()
        ]);
    }

    public function getDataBarangMasuk()
    {
        return response()->json([
            'success'   => true,
            'data'      => BarangMasuk::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang-masuk.create', [
            'barangs'   => Barang::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'nama_barang' => trim((string) $request->nama_barang),
        ]);

        $validator = Validator::make($request->all(), [
            'tanggal_masuk'     => 'required',
            'nama_barang'       => 'required|exists:barangs,nama_barang',
            'jumlah_masuk'      => 'required'
        ],[
            'tanggal_masuk.required'    => 'Pilih Barang Terlebih Dahulu !',
            'nama_barang.required'      => 'Form Nama Barang Wajib Di Isi !',
            'nama_barang.exists'        => 'Barang tidak ditemukan !',
            'jumlah_masuk.required'     => 'Form Jumlah Stok Masuk Wajib Di Isi !'
        ]);


        if($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $namaBarang = $request->nama_barang;
        $payload = [
            'tanggal_masuk'  => $request->tanggal_masuk,
            'nama_barang'    => $namaBarang,
            'jumlah_masuk'   => $request->jumlah_masuk,
            'kode_transaksi' => $request->kode_transaksi,
            'user_id'        => auth()->user()->id
        ];

        if (Schema::hasColumn('barang_masuks', 'supplier_id') && Schema::hasTable('suppliers')) {
            $payload['supplier_id'] = $this->resolveSupplierId();
        }

        $barangMasuk = BarangMasuk::create($payload);

        if ($barangMasuk) {
            $barang = Barang::where('nama_barang', $namaBarang)->first();
            if ($barang) {
                $barang->stok += $request->jumlah_masuk;
                $barang->save();
            }
        }

        return response()->json([
            'success'   => true,
            'message'   => 'Data Berhasil Disimpan !',
            'data'      => $barangMasuk
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(BarangMasuk $barangMasuk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BarangMasuk $barangMasuk)
    {
        return response()->json([
            'success' => true,
            'message' => 'Edit Data Barang',
            'data'    => $barangMasuk
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BarangMasuk $barangMasuk)
    {
        $jumlahMasuk = $barangMasuk->jumlah_masuk;
        $barangMasuk->delete();

        $barang = Barang::where('nama_barang', $barangMasuk->nama_barang)->first();
        if ($barang) {
            $barang->stok -= $jumlahMasuk;
            $barang->save();
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Data Barang Berhasil Dihapus!'
        ]);
    }


    /**
     * Create Autocomplete Data
     */
    public function getAutoCompleteData(Request $request)
    {
        $barang = Barang::where('nama_barang', $request->nama_barang)->first();;
        if($barang){
            return response()->json([
                'nama_barang'   => $barang->nama_barang,
                'stok'          => $barang->stok,
                'satuan'        => optional($barang->satuan)->satuan,
            ]);
        }
    }

    private function resolveSupplierId(): int
    {
        $supplier = Supplier::first();

        if (!$supplier) {
            $supplier = Supplier::create([
                'supplier' => 'Default Supplier',
                'alamat'   => '-',
                'user_id'  => auth()->id() ?? 1,
            ]);
        }

        return $supplier->id;
    }
}





