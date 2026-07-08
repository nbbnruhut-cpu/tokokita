<?php

namespace App\Http\Controllers;
 use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf; 
class ProdukController extends Controller

{
    /*
    |--------------------------------------------------------------------------
    | Menampilkan Semua Produk
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $data_produk = Produk::all();

        return view('produk.index', compact('data_produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah Produk
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('produk.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Produk Baru
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
{
    // 1. Validasi Input
    $validatedData = $request->validate([
        'nama_produk' => 'required|min:3',
        'harga'       => 'required|numeric',
        'deskripsi'   => 'nullable|string',
        'stok'        => 'required|integer',
        'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    // 2. Cek apakah ada file gambar yang diupload
    if ($request->hasFile('gambar')) {

        // Simpan file ke storage/app/public/produk_images
        $path = $request->file('gambar')->store('produk_images', 'public');

        // Simpan path gambar ke database
        $validatedData['gambar'] = $path;
    }

    // 3. Simpan ke database
    Produk::create($validatedData);

    return redirect('/produk')
        ->with('success', 'Produk beserta gambar berhasil ditambahkan!');
}

        

    /*
    |--------------------------------------------------------------------------
    | Form Edit Produk
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);

        return view('produk.edit', compact('produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Produk
    |--------------------------------------------------------------------------
    */
   

public function update(Request $request, $id)
{
    $produk = Produk::findOrFail($id);

    $data = $request->validate([
        'nama_produk' => 'required',
        'harga' => 'required',
        'deskripsi' => 'required',
        'stok' => 'required',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    // Jika ada gambar baru
    if ($request->hasFile('gambar')) {

        // Hapus gambar lama
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        // Upload gambar baru
        $data['gambar'] = $request->file('gambar')->store('produk', 'public');
    }

    $produk->update($data);

    return redirect('/produk')->with('success', 'Produk berhasil diupdate');
}

    /*
    |--------------------------------------------------------------------------
    | Hapus Produk
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        $produk->delete();

        return redirect('/produk')
            ->with('success', 'Data produk berhasil dihapus!');
    }
    public function cetakPdf()
{
    // Mengambil semua data produk
    $produk = Produk::all();

    // Memuat view PDF dan mengirim data produk
    $pdf = Pdf::loadView('produk.pdf', compact('produk'));

    // Langsung download PDF
    return $pdf->download('Laporan-Inventaris-TokoKita.pdf');

    // Jika ingin preview di browser:
    // return $pdf->stream('Laporan-Inventaris-TokoKita.pdf');
}
public function customer()
{
    $data_produk = Produk::all();

    return view('customer.index', compact('data_produk'));
}
}