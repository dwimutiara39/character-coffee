<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            'products' => Product::with('category')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'image_url' => 'nullable|string',
            'is_available' => 'nullable|boolean',
        ], [
            'category_id.required' => 'Kategori wajib dipilih',
            'name.required' => 'Nama produk wajib diisi',
            'base_price.required' => 'Harga dasar wajib diisi',
        ]);

        DB::beginTransaction();
        try {
            $validate['is_available'] = $request->boolean('is_available', true);
            $product = Product::create($validate);
            DB::commit();

            return response()->json(['message' => 'Produk berhasil ditambahkan', 'data' => $product], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal menambahkan produk: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, Product $product)
    {
        $validate = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'image_url' => 'nullable|string',
            'is_available' => 'nullable|boolean',
        ]);

        DB::beginTransaction();
        try {
            $validate['is_available'] = $request->boolean('is_available', $product->is_available);
            $product->update($validate);
            DB::commit();

            return response()->json(['message' => 'Produk berhasil diubah', 'data' => $product]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal mengubah produk: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Produk berhasil dihapus']);
    }
}
