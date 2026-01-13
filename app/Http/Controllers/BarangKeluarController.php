<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Customer;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class BarangKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('barang-keluar.index', [
            'barangs'           => Barang::all(),
            'barangKeluar'      => BarangKeluar::all()
        ]);
    }

    public function getDataBarangKeluar()
    {
        return response()->json([
            'success'   => true,
            'data'      => BarangKeluar::all()
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang-keluar.create', [
            'barangs' => Barang::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal_keluar'     => 'required',
            'nama_barang'        => 'required',
            'jumlah_keluar'      => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $nama_barang = $request->nama_barang;
                    $barang = Barang::where('nama_barang', $nama_barang)->first();

                    if (!$barang) {
                        $fail("Barang tidak ditemukan !");
                        return;
                    }

                    if ($value > $barang->stok) {
                        $fail("Stok Tidak Cukup !");
                    }
                },
            ],
        ],[
            'tanggal_keluar.required'    => 'Pilih Barang Terlebih Dahulu !',
            'nama_barang.required'       => 'Form Nama Barang Wajib Di Isi !',
            'jumlah_keluar.required'     => 'Form Jumlah Stok Masuk Wajib Di Isi !'
        ]);

        if($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $payload = [
            'tanggal_keluar'  => $request->tanggal_keluar,
            'nama_barang'     => $request->nama_barang,
            'jumlah_keluar'   => $request->jumlah_keluar,
            'kode_transaksi'  => $request->kode_transaksi,
            'user_id'         => auth()->user()->id
        ];

        if (Schema::hasColumn('barang_keluars', 'customer_id') && Schema::hasTable('customers')) {
            $payload['customer_id'] = $this->resolveCustomerId();
        }

        $barangKeluar = BarangKeluar::create($payload);

        if ($barangKeluar) {
            $barang = Barang::where('nama_barang', $request->nama_barang)->first();
            if ($barang) {
                $barang->stok -= $request->jumlah_keluar;
                $barang->save();
            }
        }

        return response()->json([
            'success'   => true,
            'message'   => 'Data Berhasil Disimpan !',
            'data'      => $barangKeluar
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(BarangKeluar $barangKeluar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BarangKeluar $barangKeluar)
    {
        return response()->json([
            'success' => true,
            'message' => 'Edit Data Barang',
            'data'    => $barangKeluar
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BarangKeluar $barangKeluar)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BarangKeluar $barangKeluar)
    {
        $jumlahKeluar = $barangKeluar->jumlah_keluar;
        $barangKeluar->delete();

        $barang = Barang::where('nama_barang', $barangKeluar->nama_barang)->first();
        if($barang){
            $barang->stok += $jumlahKeluar;
            $barang->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Dihapus!'
        ]);
    }

    /**
     * Create Autocomplete Data
     */
    public function getAutoCompleteData(Request $request)
    {
        $barang = Barang::where('nama_barang', $request->nama_barang)->first();

        if($barang){
            return response()->json([
                'nama_barang'   => $barang->nama_barang,
                'stok'          => $barang->stok,
                'satuan'        => optional($barang->satuan)->satuan,
            ]);
        }
    }

    /**
     * Create Autocomplete Data In Update Method
     */

    public function getStok(Request $request)
    {
        $namaBarang = $request->input('nama_barang');
        $barang = Barang::where('nama_barang', $namaBarang)->select('stok', 'satuan_id')->first();

        $response = [
            'stok'          => $barang->stok,
            'satuan'        => optional($barang->satuan)->satuan
        ];

        return response()->json($response);
    }

    public function getBarangs(Request $request)
    {
        if ($request->has('q')) {
            $barangs = Barang::where('nama_barang', 'like', '%' . $request->input('q') . '%')->get();
            return response()->json($barangs);
        }

        return response()->json([]);
    }

    private function resolveCustomerId(): int
    {
        $customer = Customer::first();

        if (!$customer) {
            $customer = Customer::create([
                'customer' => 'Default Customer',
                'alamat'   => '-',
                'user_id'  => auth()->id() ?? 1,
            ]);
        }

        return $customer->id;
    }
}




