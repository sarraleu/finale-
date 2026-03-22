<?php

namespace App\Http\Controllers\Api;

use App\Models\Produit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProduitController extends Controller
{
    public function index()
    {
        return Produit::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'code'        => 'required|unique:produits,code',
                'description' => 'required|string|max:255',
                'prix'        => 'required|numeric|min:0',
            ],
            [
                'code.required'        => 'حقل الكود فارغ',
                'code.unique'          => 'هذا الكود موجود مسبقًا',
                'description.required' => 'وصف المنتج إجباري',
                'prix.required'        => 'سعر المنتج إجباري',
                'prix.numeric'         => 'سعر المنتج يجب أن يكون رقمًا',
                'prix.min'             => 'سعر المنتج لا يمكن أن يكون سالبًا',
            ]
        );

        return response()->json(Produit::create($validated), 201); // ✅ إصلاح: كان $request->all()
    }

    public function show(Produit $produit)
    {
        return response()->json($produit);
    }

    public function update(Request $request, Produit $produit)
    {
        $validated = $request->validate(
            [
                'code'        => 'required|unique:produits,code,' . $produit->id,
                'description' => 'required|string|max:255',
                'prix'        => 'required|numeric|min:0',
            ],
            [
                'code.required'        => 'حقل الكود فارغ',
                'code.unique'          => 'هذا الكود موجود مسبقًا',
                'description.required' => 'وصف المنتج إجباري',
                'prix.required'        => 'سعر المنتج إجباري',
                'prix.numeric'         => 'سعر المنتج يجب أن يكون رقمًا',
                'prix.min'             => 'سعر المنتج لا يمكن أن يكون سالبًا',
            ]
        );

        $produit->update($validated);
        return response()->json($produit);
    }

    public function destroy(Produit $produit)
    {
        $produit->delete();
        return response()->json(['message' => 'تم الحذف بنجاح']); // ✅ إصلاح: كان 'deleted'
    }
}
