<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\Category;
use App\Models\ModifierGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TableController extends Controller
{
    public function index()
    {
        return response()->json([
            'tables' => CafeTable::orderBy('table_number')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'table_number' => 'required|string|max:50|unique:tables,table_number',
            'status' => 'nullable|in:available,occupied',
        ], [
            'table_number.required' => 'Nomor meja wajib diisi',
            'table_number.unique' => 'Nomor meja sudah terdaftar',
        ]);

        $table = CafeTable::create([
            'table_number' => $validate['table_number'],
            'qr_code_token' => Str::random(16),
            'status' => $validate['status'] ?? 'available',
        ]);

        return response()->json(['message' => 'Meja berhasil ditambahkan', 'data' => $table], 201);
    }

    public function update(Request $request, CafeTable $table)
    {
        $validate = $request->validate([
            'table_number' => 'required|string|max:50|unique:tables,table_number,' . $table->id,
            'status' => 'required|in:available,occupied',
        ]);

        $table->update($validate);

        return response()->json(['message' => 'Meja berhasil diubah', 'data' => $table]);
    }

    public function regenerateToken(CafeTable $table)
    {
        $table->update(['qr_code_token' => Str::random(16)]);

        return response()->json(['message' => 'Token QR berhasil diperbarui', 'data' => $table]);
    }

    public function destroy(CafeTable $table)
    {
        $table->delete();
        return response()->json(['message' => 'Meja berhasil dihapus']);
    }

    public function menuByQr(string $token)
    {
        $table = CafeTable::where('qr_code_token', $token)->first();

        if (! $table) {
            return response()->json(['message' => 'QR Code meja tidak valid'], 404);
        }

        return response()->json([
            'table' => $table,
            'order_type' => 'dine_in',
            'categories' => Category::with(['products' => fn ($q) => $q->where('is_available', true)])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'modifier_groups' => ModifierGroup::with(['modifiers' => fn ($q) => $q->where('is_available', true)])->get(),
        ]);
    }
}
