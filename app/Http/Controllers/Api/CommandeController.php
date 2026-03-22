<?php

namespace App\Http\Controllers\Api;

use App\Models\Commande;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CommandeController extends Controller
{
    public function index()
    {
        return Commande::with(['projet', 'plageHoraire', 'modePaiement', 'programme', 'produit'])->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'date'             => 'required|date',
                'projet_id'        => 'required|exists:projets,id',
                'plage_horaire_id' => 'required|exists:plage_horaires,id',
                'mode_paiement_id' => 'required|exists:mode_paiements,id',
                'programme_id'     => 'required|exists:programmes,id',
                'produit_id'       => 'required|exists:produits,id',
                'quantite_com'     => 'nullable|integer|min:1',
                'quantite_liv'     => 'nullable|integer|min:0',
            ],
            [
                'date.required'             => 'تاريخ الطلب إجباري',
                'date.date'                 => 'تاريخ الطلب غير صحيح',
                'projet_id.required'        => 'المشروع إجباري',
                'projet_id.exists'          => 'المشروع المختار غير موجود',
                'plage_horaire_id.required' => 'الفترة الزمنية إجبارية',
                'plage_horaire_id.exists'   => 'الفترة الزمنية المختارة غير موجودة',
                'mode_paiement_id.required' => 'طريقة الدفع إجبارية',
                'mode_paiement_id.exists'   => 'طريقة الدفع المختارة غير موجودة',
                'programme_id.required'     => 'البرنامج إجباري',
                'programme_id.exists'       => 'البرنامج المختار غير موجود',
                'produit_id.required'       => 'المنتج إجباري',
                'produit_id.exists'         => 'المنتج المختار غير موجود',
                'quantite_com.integer'      => 'كمية الطلب يجب أن تكون رقمًا صحيحًا',
                'quantite_com.min'          => 'كمية الطلب يجب أن تكون أكبر من 0',
                'quantite_liv.integer'      => 'كمية التسليم يجب أن تكون رقمًا صحيحًا',
                'quantite_liv.min'          => 'كمية التسليم لا يمكن أن تكون سالبة',
            ]
        );

        return response()->json(Commande::create($validated), 201); // ✅ إصلاح: كان $request->all()
    }

    public function show(Commande $commande)
    {
        return response()->json(
            $commande->load(['projet', 'plageHoraire', 'modePaiement', 'programme', 'produit'])
        );
    }

    public function update(Request $request, Commande $commande)
    {
        $validated = $request->validate(
            [
                'date'             => 'required|date',
                'projet_id'        => 'required|exists:projets,id',
                'plage_horaire_id' => 'required|exists:plage_horaires,id',
                'mode_paiement_id' => 'required|exists:mode_paiements,id',
                'programme_id'     => 'required|exists:programmes,id',
                'produit_id'       => 'required|exists:produits,id',
                'quantite_com'     => 'nullable|integer|min:1',
                'quantite_liv'     => 'nullable|integer|min:0',
            ],
            [
                'date.required'             => 'تاريخ الطلب إجباري',
                'date.date'                 => 'تاريخ الطلب غير صحيح',
                'projet_id.required'        => 'المشروع إجباري',
                'projet_id.exists'          => 'المشروع المختار غير موجود',
                'plage_horaire_id.required' => 'الفترة الزمنية إجبارية',
                'plage_horaire_id.exists'   => 'الفترة الزمنية المختارة غير موجودة',
                'mode_paiement_id.required' => 'طريقة الدفع إجبارية',
                'mode_paiement_id.exists'   => 'طريقة الدفع المختارة غير موجودة',
                'programme_id.required'     => 'البرنامج إجباري',
                'programme_id.exists'       => 'البرنامج المختار غير موجود',
                'produit_id.required'       => 'المنتج إجباري',
                'produit_id.exists'         => 'المنتج المختار غير موجود',
                'quantite_com.integer'      => 'كمية الطلب يجب أن تكون رقمًا صحيحًا',
                'quantite_com.min'          => 'كمية الطلب يجب أن تكون أكبر من 0',
                'quantite_liv.integer'      => 'كمية التسليم يجب أن تكون رقمًا صحيحًا',
                'quantite_liv.min'          => 'كمية التسليم لا يمكن أن تكون سالبة',
            ]
        );

        $commande->update($validated);
        return response()->json($commande);
    }

    public function destroy(Commande $commande)
    {
        $commande->delete();
        return response()->json(['message' => 'تم الحذف بنجاح']); // ✅ إصلاح: كان 'deleted'
    }
}
