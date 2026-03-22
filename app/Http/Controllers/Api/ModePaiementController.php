<?php

namespace App\Http\Controllers\Api;

use App\Models\ModePaiement;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ModePaiementController extends Controller
{
    public function index()
    {
        return ModePaiement::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'code'        => 'required|unique:mode_paiements,code',
                'description' => 'required|string|max:255',
            ],
            [
                'code.required'        => 'حقل الكود فارغ',
                'code.unique'          => 'هذا الكود موجود مسبقًا',
                'description.required' => 'وصف طريقة الدفع إجباري',
            ]
        );

        return response()->json(ModePaiement::create($validated), 201); // ✅ إصلاح: كان $request->all()
    }

    public function show(ModePaiement $modePaiement)
    {
        return response()->json($modePaiement);
    }

    public function update(Request $request, ModePaiement $modePaiement)
    {
        $validated = $request->validate(
            [
                'code'        => 'required|unique:mode_paiements,code,' . $modePaiement->id,
                'description' => 'required|string|max:255',
            ],
            [
                'code.required'        => 'حقل الكود فارغ',
                'code.unique'          => 'هذا الكود موجود مسبقًا',
                'description.required' => 'وصف طريقة الدفع إجباري',
            ]
        );

        $modePaiement->update($validated);
        return response()->json($modePaiement);
    }

    public function destroy(ModePaiement $modePaiement)
    {
        $modePaiement->delete();
        return response()->json(['message' => 'تم الحذف بنجاح']); // ✅ إصلاح: كان 'deleted'
    }
}
