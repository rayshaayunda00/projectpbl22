<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPhoto;
use App\Models\ProductSizes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\NotificationService;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        $produk = Product::with(['photos','sizes'])->paginate(10);
        
        $statistik = [
            'total'   => Product::count(),
            'anak'    => Product::where('kategori', 'Anak-anak')->count(),
            'remaja'  => Product::where('kategori', 'Remaja')->count(),
            'dewasa'  => Product::where('kategori', 'Dewasa')->count(),
            'preorder'=> Product::where('pre_order', true)->count(),
            'ready'   => Product::where('pre_order', false)->count(),
            'best_seller' => Product::where('is_best_seller', true)->count(), // Tambah statistik best seller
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
            'is_best_seller'=>'nullable|boolean', // TAMBAH VALIDASI UNTUK BEST SELLER
            'harga'=>'nullable|string',
            'stok'=>'nullable|string',
            'panduan_ukuran'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'photos.*'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sizes'=>'nullable|array',
            'sizes.*.nama_ukuran'=>'nullable|string',
            'sizes.*.stok'=>'nullable|string',
            'sizes.*.harga'=>'nullable|string',
            'sizes.*.panduan_ukuran'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only(['nama_produk','kategori','bahan','deskripsi','pre_order']);
        
        // TAMBAHKAN FIELD IS_BEST_SELLER
        $data['is_best_seller'] = $request->has('is_best_seller') ? 1 : 0;
        $data['harga'] = $request->harga ? preg_replace('/[^0-9]/', '', $request->harga) : null;
        $data['stok']  = $request->stok ? preg_replace('/[^0-9]/', '', $request->stok) : null;

        // ✅ SIMPAN PRODUK UTAMA
        $product = Product::create($data);
        
        \Log::info("🎉 PRODUCT CREATED SUCCESSFULLY - ID: {$product->id}, Name: {$product->nama_produk}, Best Seller: {$product->is_best_seller}");

        // ✅ NOTIFIKASI PRODUK BARU - DENGAN FALLBACK
        try {
            $users = User::where('role', 'pengguna')->get();
            \Log::info("👥 USERS TO NOTIFY: Found {$users->count()} users with role 'pengguna'");
            
            if ($users->isEmpty()) {
                \Log::warning("⚠️ NO USERS FOUND with role 'pengguna' - Creating notification for admin instead");
                
                $admin = User::where('role', 'admin')->first();
                if ($admin) {
                    $notification = \App\Models\Notification::create([
                        'user_id' => $admin->id,
                        'type' => 'produk',
                        'title' => 'Produk Baru Ditambahkan',
                        'message' => "Produk {$product->nama_produk} telah ditambahkan. (Tidak ada user 'pengguna' untuk notifikasi)",
                        'data' => json_encode(['product_id' => $product->id]),
                        'is_read' => false
                    ]);
                    \Log::info("📝 Created fallback notification for admin: {$admin->name}");
                }
            } else {
                $createdCount = 0;
                foreach ($users as $user) {
                    \Log::info("🔄 Processing user: {$user->name} (Role: {$user->role})");
                    
                    $notification = \App\Models\Notification::create([
                        'user_id' => $user->id,
                        'type' => 'produk',
                        'title' => 'Produk Baru Tersedia! 🎉',
                        'message' => "Produk {$product->nama_produk} telah ditambahkan. Lihat sekarang!",
                        'data' => json_encode(['product_id' => $product->id]),
                        'is_read' => false,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    
                    if ($notification) {
                        $createdCount++;
                        \Log::info("✅ NOTIFICATION CREATED - For: {$user->name}, ID: {$notification->id}");
                    } else {
                        \Log::error("❌ NOTIFICATION FAILED - For: {$user->name}");
                    }
                }
                \Log::info("📊 NOTIFICATION SUMMARY - Success: {$createdCount}/{$users->count()}");
            }
            
        } catch (\Exception $e) {
            \Log::error('💥 ERROR IN NOTIFICATION PROCESS: ' . $e->getMessage());
            \Log::error('📋 STACK TRACE: ' . $e->getTraceAsString());
        }

        // ✅ NOTIFIKASI JIKA PRODUK BEST SELLER
        if ($product->is_best_seller) {
            try {
                \Log::info("🔥 BEST SELLER PRODUCT CREATED - Product: {$product->nama_produk}");
                
                $users = User::where('role', 'user')->get();
                $createdCount = 0;
                
                foreach ($users as $user) {
                    $notification = NotificationService::createProductNotification(
                        $user->id,
                        $product->nama_produk . " - Produk Best Seller Baru! 🔥",
                        $product->id
                    );
                    
                    if ($notification) {
                        $createdCount++;
                        \Log::info("✅ BEST SELLER NOTIFICATION - For user: {$user->name}");
                    }
                }
                
                \Log::info("🎯 BEST SELLER SUMMARY - Notifications created: {$createdCount}");
            } catch (\Exception $e) {
                \Log::error('❌ ERROR IN BEST SELLER NOTIFICATION: ' . $e->getMessage());
            }
        }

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
            'is_best_seller' => 'nullable|boolean', // TAMBAH VALIDASI UNTUK BEST SELLER
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'panduan_ukuran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deleted_photos' => 'nullable|string',
            'remove_size_guide' => 'nullable|boolean'
        ]);
        
        // Temukan produk
        $produk = Product::findOrFail($id);
        
        // Simpan status best seller sebelum update untuk notifikasi
        $oldBestSellerStatus = $produk->is_best_seller;
        
        // Handle penghapusan foto
        if ($request->has('deleted_photos') && !empty($request->deleted_photos)) {
            $deletedPhotos = explode(',', $request->deleted_photos);
            
            foreach ($deletedPhotos as $photoId) {
                if (!is_numeric($photoId)) {
                    continue;
                }
                
                $photo = ProductPhoto::find($photoId);
                
                if ($photo && !empty($photo->path_gambar)) {
                    Storage::delete($photo->path_gambar);
                    $photo->delete();
                }
            }
        }
        
        // Handle penghapusan panduan ukuran
        if ($request->has('remove_size_guide') && $request->remove_size_guide == '1') {
            if ($produk->panduan_ukuran) {
                Storage::delete($produk->panduan_ukuran);
            }
            $produk->panduan_ukuran = null;
        }
        
        // Handle upload foto baru
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('product-photos', 'public');
                
                ProductPhoto::create([
                    'product_id' => $produk->id,
                    'path_gambar' => $path,
                    'utama' => 0
                ]);
            }
        }
        
        // Handle upload panduan ukuran baru
        if ($request->hasFile('panduan_ukuran')) {
            if ($produk->panduan_ukuran) {
                Storage::delete($produk->panduan_ukuran);
                $produk->save();
            }
            
            $path = $request->file('panduan_ukuran')->store('size-guides', 'public');
            $produk->panduan_ukuran = $path;
        }
        
        // Update data produk - TAMBAHKAN is_best_seller
        $produk->update([
            'nama_produk' => $validated['nama_produk'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'bahan' => $validated['bahan'],
            'deskripsi' => $validated['deskripsi'],
            'pre_order' => $request->has('pre_order') ? 1 : 0,
            'is_best_seller' => $request->has('is_best_seller') ? 1 : 0, // UPDATE BEST SELLER
            'panduan_ukuran' => $produk->panduan_ukuran
        ]);

        // ✅ NOTIFIKASI PERUBAHAN BEST SELLER - DENGAN LOGGING
        try {
            $newBestSellerStatus = $produk->is_best_seller;
            
            if ($oldBestSellerStatus != $newBestSellerStatus) {
                Log::info("🔥 BEST SELLER UPDATE - Product: {$produk->nama_produk}, Old Status: " . ($oldBestSellerStatus ? 'YES' : 'NO') . ", New Status: " . ($newBestSellerStatus ? 'YES' : 'NO'));
                
                $users = User::where('role', 'user')->get();
                $createdCount = 0;
                
                $message = $newBestSellerStatus 
                    ? "{$produk->nama_produk} - Sekarang Best Seller! 🔥" 
                    : "{$produk->nama_produk} - Tidak lagi Best Seller";
                
                foreach ($users as $user) {
                    $notification = NotificationService::createProductNotification(
                        $user->id,
                        $message,
                        $produk->id
                    );
                    
                    if ($notification) {
                        $createdCount++;
                        Log::info("✅ BEST SELLER STATUS NOTIFICATION - For user: {$user->name}");
                    }
                }
                
                Log::info("🎯 BEST SELLER SUMMARY - Notifications created: {$createdCount}");
            }
        } catch (\Exception $e) {
            Log::error('❌ ERROR IN BEST SELLER NOTIFICATION: ' . $e->getMessage());
        }
        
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
        
        return redirect()->route('admin.products.manage')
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
        $produk = Product::paginate(10);
        
        $statistik = [
            'total' => Product::count(),
            'anak' => Product::where('kategori', 'Anak-anak')->count(),
            'remaja' => Product::where('kategori', 'Remaja')->count(),
            'dewasa' => Product::where('kategori', 'Dewasa')->count(),
            'preorder' => Product::where('pre_order', true)->count(),
            'ready' => Product::where('pre_order', false)->count(),
            'best_seller' => Product::where('is_best_seller', true)->count(), // Tambah statistik best seller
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
}