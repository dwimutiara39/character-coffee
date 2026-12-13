<?php

namespace App\Http\Controllers;

use App\Models\Modifier;
use App\Models\ModifierGroup;
use Illuminate\Http\Request;

class ModifierController extends Controller
{
    public function index()
    {
        return response()->json([
            'modifier_groups' => ModifierGroup::with('modifiers')->get(),
        ]);
    }

    public function storeGroup(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'is_required' => 'nullable|boolean',
            'allow_multiple' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama grup modifier wajib diisi',
        ]);

        $group = ModifierGroup::create([
            'name' => $validate['name'],
            'is_required' => $request->boolean('is_required', false),
            'allow_multiple' => $request->boolean('allow_multiple', false),
        ]);

        return response()->json(['message' => 'Grup modifier berhasil ditambahkan', 'data' => $group], 201);
    }

    public function storeModifier(Request $request)
    {
        $validate = $request->validate([
            'modifier_group_id' => 'required|exists:modifier_groups,id',
            'name' => 'required|string|max:255',
            'additional_price' => 'nullable|numeric|min:0',
            'is_available' => 'nullable|boolean',
        ], [
            'modifier_group_id.required' => 'Grup modifier wajib dipilih',
            'name.required' => 'Nama modifier wajib diisi',
        ]);

        $modifier = Modifier::create([
            'modifier_group_id' => $validate['modifier_group_id'],
            'name' => $validate['name'],
            'additional_price' => $validate['additional_price'] ?? 0,
            'is_available' => $request->boolean('is_available', true),
        ]);

        return response()->json(['message' => 'Modifier berhasil ditambahkan', 'data' => $modifier], 201);
    }

    public function destroyModifier(Modifier $modifier)
    {
        $modifier->delete();
        return response()->json(['message' => 'Modifier berhasil dihapus']);
    }
}
