<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPhoto;
use App\Models\ProductSizes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;



class ProductController extends Controller
{
  public function index()
{
    // ambil semua produk + relasi photos dan sizes
    $produk = Product::with(['photos','sizes'])->paginate(10);

    // bikin statistik
    $statistik = [
        'total'   => Product::count(),
        'anak'    => Product::where('kategori', 'Anak-anak')->count(),
        'remaja'  => Product::where('kategori', 'Remaja')->count(),
        'dewasa'  => Product::where('kategori', 'Dewasa')->count(),
        'preorder'=> Product::where('pre_order', true)->count(),
        'ready'   => Product::where('pre_order', false)->count(),
    ];

    return view('admin.product.index', compact('produk', 'statistik'));
}

public function create()
{
    return view('admin.product.create');
}

public function store(Request $request)
{
    $request->validate([
        'nama_produk'=>'required|string|max:255',
        'kategori'=>'required|in:Anak-anak,Remaja,Dewasa',
        'bahan'=>'required|string|max:255',
        'deskripsi'=>'required|string',
        'pre_order'=>'nullable|boolean',
        'harga'=>'nullable|string',
        'stok'=>'nullable|string',
        'panduan_ukuran'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // ⬅️ tambahkan validasi umum
        'photos.*'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'sizes'=>'nullable|array',
        'sizes.*.nama_ukuran'=>'nullable|string',
        'sizes.*.stok'=>'nullable|string',
        'sizes.*.harga'=>'nullable|string',
        'sizes.*.panduan_ukuran'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $data = $request->only(['nama_produk','kategori','bahan','deskripsi','pre_order']);
    $data['harga'] = $request->harga ? preg_replace('/[^0-9]/', '', $request->harga) : null;
    $data['stok']  = $request->stok ? preg_replace('/[^0-9]/', '', $request->stok) : null;

    // simpan produk utama
    $product = Product::create($data);

    // simpan ukuran kalau ada
    if($request->has('sizes')){
        foreach($request->sizes as $size){
            if($size['nama_ukuran'] || $size['stok'] || $size['harga']){
                $path = null;
                if(isset($size['panduan_ukuran']) && $size['panduan_ukuran'] instanceof \Illuminate\Http\UploadedFile){
                    $path = $size['panduan_ukuran']->store('panduan_ukuran','public');
                }

                ProductSizes::create([
                    'product_id'=>$product->id,
                    'nama_ukuran'=>$size['nama_ukuran'],
                    'stok'=>$size['stok'] ? preg_replace('/[^0-9]/', '', $size['stok']) : null,
                    'harga'=>$size['harga'] ? preg_replace('/[^0-9]/', '', $size['harga']) : null,
                    'panduan_ukuran'=>$path,
                ]);
            }
        }
    }

    // simpan foto produk
    if($request->hasFile('photos')){
        foreach($request->file('photos') as $photo){
            ProductPhoto::create([
                'product_id'=>$product->id,
                'path_gambar'=>$photo->store('product_photos','public'),
                'utama'=>0
            ]);
        }
    }

    // simpan panduan ukuran umum
    if ($request->hasFile('panduan_ukuran')) {
        if ($product->panduan_ukuran) {
            Storage::disk('public')->delete($product->panduan_ukuran);
        }

        $path = $request->file('panduan_ukuran')->store('size-guides', 'public');
        $product->panduan_ukuran = $path;
        $product->save();
    }

    return redirect()->route('admin.products.manage')->with('success','Produk berhasil ditambahkan!');
}


public function show($id)
{
    $product = Product::with(['photos', 'sizes'])->findOrFail($id);
    return view('admin.product.show', compact('product'));
}

    
    public function edit(Product $product)
    {
        $product->load(['sizes','photos']);
        return view('admin.product.edit', ['produk' => $product]);
    }

 

public function update(Request $request, $id)
{
    // Validasi data
    $validated = $request->validate([
        'nama_produk' => 'required|string|max:255',
        'kategori' => 'required|in:Anak-anak,Remaja,Dewasa',
        'harga' => 'required|numeric|min:0',
        'stok' => 'required|integer|min:0',
        'bahan' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'pre_order' => 'nullable|boolean',
        'photos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'panduan_ukuran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'deleted_photos' => 'nullable|string',
        'remove_size_guide' => 'nullable|boolean'
    ]);
    
    // Temukan produk
    $produk = Product::findOrFail($id);
    
    // Handle penghapusan foto
   // Handle penghapusan foto
// Handle penghapusan foto
if ($request->has('deleted_photos') && !empty($request->deleted_photos)) {
    $deletedPhotos = explode(',', $request->deleted_photos);
    
    foreach ($deletedPhotos as $photoId) {
        // Pastikan $photoId adalah nilai numerik
        if (!is_numeric($photoId)) {
            continue;
        }
        
        $photo = ProductPhoto::find($photoId);
        
        if ($photo && !empty($photo->path_gambar)) {
            // Hapus file dari storage
            Storage::delete($photo->path_gambar);
            // Hapus record dari database
            $photo->delete();
        }
    }

}
    
    // Handle penghapusan panduan ukuran
    if ($request->has('remove_size_guide') && $request->remove_size_guide == '1') {
        // Hapus file panduan ukuran lama jika ada dan tidak null
        if ($produk->panduan_ukuran) {
            Storage::delete($produk->panduan_ukuran);
        }
        $produk->panduan_ukuran = null;
    }
    
    // Handle upload foto baru
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $photo) {
            $path = $photo->store('product-photos', 'public');
            
            // PENYESUAIAN: Menggunakan path_gambar bukan path
            ProductPhoto::create([
                'product_id' => $produk->id,
                'path_gambar' => $path,
                'utama' => 0 // Atau logika untuk menentukan foto utama
            ]);
        }
    }
    
    // Handle upload panduan ukuran baru
    if ($request->hasFile('panduan_ukuran')) {
        // Hapus file panduan ukuran lama jika ada dan tidak null
        if ($produk->panduan_ukuran) {
            Storage::delete($produk->panduan_ukuran);
            $produk->save(); // ⬅️ HARUS ADA
        }
        
        $path = $request->file('panduan_ukuran')->store('size-guides', 'public');
        $produk->panduan_ukuran = $path;
    }
    
    // Update data produk
    $produk->update([
        'nama_produk' => $validated['nama_produk'],
        'kategori' => $validated['kategori'],
        'harga' => $validated['harga'],
        'stok' => $validated['stok'],
        'bahan' => $validated['bahan'],
        'deskripsi' => $validated['deskripsi'],
        'pre_order' => $request->has('pre_order') ? 1 : 0,
        'panduan_ukuran' => $produk->panduan_ukuran
    ]);
    
    // Handle variasi ukuran
    if ($request->has('sizes')) {
        foreach ($request->sizes as $sizeData) {
            // Jika ada ID, update yang sudah ada
            if (!empty($sizeData['id'])) {
                $size = ProductSizes::find($sizeData['id']);
                if ($size) {
                    $size->update([
                        'nama_ukuran' => $sizeData['nama_ukuran'],
                        'stok' => $sizeData['stok'],
                        'harga' => $sizeData['harga']
                    ]);
                }
            } else {
                // Jika tidak ada ID, buat baru
                if (!empty($sizeData['nama_ukuran'])) {
                    ProductSizes::create([
                        'product_id' => $produk->id,
                        'nama_ukuran' => $sizeData['nama_ukuran'],
                        'stok' => $sizeData['stok'],
                        'harga' => $sizeData['harga']
                    ]);
                }
            }
        }
    }
    
    return redirect()->route('admin.product.index')
        ->with('success', 'Produk berhasil diperbarui');
}




public function destroy(Product $product)
{
    // hapus foto produk
    foreach ($product->photos as $photo) {
        if ($photo->path_gambar && Storage::disk('public')->exists($photo->path_gambar)) {
            Storage::disk('public')->delete($photo->path_gambar);
        }
        $photo->delete();
    }

    // hapus ukuran produk
    foreach ($product->sizes as $size) {
        if ($size->panduan_ukuran && Storage::disk('public')->exists($size->panduan_ukuran)) {
            Storage::disk('public')->delete($size->panduan_ukuran);
        }
        $size->delete();
    }

    // hapus panduan ukuran umum
    if ($product->panduan_ukuran && Storage::disk('public')->exists($product->panduan_ukuran)) {
        Storage::disk('public')->delete($product->panduan_ukuran);
    }

    // hapus produk utama
    $product->delete();

    return redirect()->route('admin.products.manage')
                     ->with('success','Produk berhasil dihapus!');
}
public function manage()
{
    // ambil semua produk
    $produk = Product::paginate(10);

    // bikin statistik
    $statistik = [
        'total' => Product::count(),
        'anak' => Product::where('kategori', 'Anak-anak')->count(),
        'remaja' => Product::where('kategori', 'Remaja')->count(),
        'dewasa' => Product::where('kategori', 'Dewasa')->count(),
        'preorder' => Product::where('pre_order', true)->count(),   // ✅ sesuai kolom boolean
        'ready' => Product::where('pre_order', false)->count(),     // ✅ kebalikannya
    ];

    return view('admin.product.index', compact('produk', 'statistik'));
}


public function deletePhoto($id)
{
    $photo = ProductPhoto::findOrFail($id);
    Storage::delete('public/'.$photo->path);
    $photo->delete();

    return response()->json(['success' => true]);
}

public function deleteSizeGuide($id)
{
    $produk = Product::findOrFail($id);
    if($produk->panduan_ukuran){
        Storage::delete('public/'.$produk->panduan_ukuran);
        $produk->panduan_ukuran = null;
        $produk->save();
    }
    return response()->json(['success' => true]);
}

public function bestSeller()
{
    $products = Product::with(['photos', 'sizes'])
       ->where('is_best_seller', 1)

        ->get();

    return view('product.best_seller', compact('products'));
}

};