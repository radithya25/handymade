<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    private const MAX_IMAGES = 8;

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'images' => ['required', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'images.required' => 'Pilih minimal satu foto.',
            'images.max' => 'Maksimal 5 foto sekali unggah.',
            'images.*.image' => 'File harus berupa gambar.',
            'images.*.mimes' => 'Format foto harus jpg, png, atau webp.',
            'images.*.max' => 'Ukuran tiap foto maksimal 2 MB.',
            'images.*.uploaded' => 'Foto gagal diunggah. Ukurannya mungkin terlalu besar.',
        ]);

        $files = $request->file('images');
        $existing = $product->images()->count();

        if ($existing + count($files) > self::MAX_IMAGES) {
            return back()->withErrors([
                'images' => 'Maksimal ' . self::MAX_IMAGES . ' foto per produk.',
            ]);
        }

        $hasPrimary = $product->images()->where('is_primary', true)->exists();

        foreach ($files as $index => $file) {
            $path = $file->store('products', 'public');

            $product->images()->create([
                'path' => $path,
                'is_primary' => ! $hasPrimary && $index === 0,
                'sort_order' => $existing + $index,
            ]);
        }

        return back()->with('status', 'Foto diunggah.');
    }

    public function primary(ProductImage $image)
    {
        DB::transaction(function () use ($image) {
            ProductImage::where('product_id', $image->product_id)->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });

        return back()->with('status', 'Foto utama diperbarui.');
    }

    public function destroy(ProductImage $image)
    {
        $productId = $image->product_id;
        $wasPrimary = $image->is_primary;

        Storage::disk('public')->delete($image->path);
        $image->delete();

        // Kalau foto utama dihapus, foto pertama yang tersisa menggantikannya.
        if ($wasPrimary) {
            ProductImage::where('product_id', $productId)
                ->orderBy('sort_order')
                ->first()
                ?->update(['is_primary' => true]);
        }

        return back()->with('status', 'Foto dihapus.');
    }
}