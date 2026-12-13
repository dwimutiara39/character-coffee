<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json([
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama kategori wajib diisi',
        ]);

        DB::beginTransaction();
        try {
            $validate['slug'] = Str::slug($validate['name']);
            $validate['sort_order'] = $validate['sort_order'] ?? 0;
            $validate['is_active'] = $request->boolean('is_active', true);

            $category = Category::create($validate);
            DB::commit();

            return response()->json(['message' => 'Kategori berhasil ditambahkan', 'data' => $category], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal menambahkan kategori: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, Category $category)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama kategori wajib diisi',
        ]);

        DB::beginTransaction();
        try {
            $validate['slug'] = Str::slug($validate['name']);
            $validate['is_active'] = $request->boolean('is_active', $category->is_active);
            $category->update($validate);
            DB::commit();

            return response()->json(['message' => 'Kategori berhasil diubah', 'data' => $category]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal mengubah kategori: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(['message' => 'Kategori berhasil dihapus']);
    }
}
