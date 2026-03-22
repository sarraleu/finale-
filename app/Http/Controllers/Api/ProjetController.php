<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Projet;


class ProjetController extends Controller
{
    public function index()
{
    return Projet::where('valide', 1)
                 ->where('bloque', 0)
                 ->with(['client','segmentActivite','wilaya'])
                 ->get();
}
    public function store(Request $request)
    {
 $validated = $request->validate(
            [
                'code' => 'required|string|max:255|unique:projets,code',
                'intitule' => 'required|string|max:255',

                'debut' => 'required|date',
                'fin' => 'nullable|date|after_or_equal:debut',


                'quantite_exp' => 'nullable|integer|min:0',
                'quantite_accp' => 'nullable|integer|min:0',
                'quantite_liv' => 'nullable|integer|min:0',
                'quantite_p' => 'nullable|integer|min:0',

                'client_id' => 'required|exists:clients,id',
                'segment_activite_id' => 'required|exists:segment_activites,id',
                'wilaya_id' => 'nullable|exists:wilayas,id',
            ],
            [
                'code.required' => 'كود المشروع إجباري',
                'code.unique' => 'كود المشروع موجود مسبقًا',

                'intitule.required' => 'عنوان المشروع إجباري',

                'debut.required' => 'تاريخ بداية المشروع إجباري',
                'debut.date' => 'تاريخ بداية المشروع غير صحيح',

                'fin.date' => 'تاريخ نهاية المشروع غير صحيح',
                'fin.after_or_equal' => 'تاريخ نهاية المشروع يجب أن يكون بعد أو يساوي تاريخ البداية',

                'quantite_exp.integer' => 'الكمية المتوقعة يجب أن تكون رقمًا صحيحًا',
                'quantite_exp.min' => 'الكمية المتوقعة لا يمكن أن تكون سالبة',

                'quantite_accp.integer' => 'الكمية المقبولة يجب أن تكون رقمًا صحيحًا',
                'quantite_accp.min' => 'الكمية المقبولة لا يمكن أن تكون سالبة',

                'quantite_liv.integer' => 'الكمية المسلمة يجب أن تكون رقمًا صحيحًا',
                'quantite_liv.min' => 'الكمية المسلمة لا يمكن أن تكون سالبة',

                'quantite_p.integer' => 'الكمية المتبقية يجب أن تكون رقمًا صحيحًا',
                'quantite_p.min' => 'الكمية المتبقية لا يمكن أن تكون سالبة',
                  'client_id.required' => 'الزبون إجباري',
                'client_id.exists' => 'الزبون المختار غير موجود',

                'segment_activite_id.required' => 'قطاع النشاط إجباري',
                'segment_activite_id.exists' => 'قطاع النشاط المختار غير موجود',

                'wilaya_id.exists' => 'الولاية المختارة غير موجودة',
            ]
            
        );

if ($request->date_operation) {

    if ($request->date_operation < $validated['debut']) {
        return response()->json([
            'message' => 'تاريخ العملية لا يمكن أن يكون قبل تاريخ بداية المشروع'
        ], 422);
    }

    if ($validated['fin'] && $request->date_operation > $validated['fin']) {
        return response()->json([
            'message' => 'تاريخ العملية لا يمكن أن يكون بعد تاريخ نهاية المشروع'
        ], 422);
    }
}




        return Projet::create($validated);
    }

    public function show(Projet $projet)
    {
          if ($projet->bloque == 1) {
        return response()->json([
            'message' => 'Projet bloqué'
        ], 403);
    }

    if ($projet->valide == 0) {
        return response()->json([
            'message' => 'Projet non validé'
        ], 403);
    }
        return $projet->load(['client','segmentActivite']);
    }

    public function update(Request $request, Projet $projet)
    {
         $validated = $request->validate(
            [
                'code' => 'required|string|max:255|unique:projets,code,' . $projet->id,
                'intitule' => 'required|string|max:255',

                'debut' => 'required|date',
                'fin' => 'nullable|date|after_or_equal:debut',

                'quantite_exp' => 'nullable|integer|min:0',
                'quantite_accp' => 'nullable|integer|min:0',
                'quantite_liv' => 'nullable|integer|min:0',
                'quantite_p' => 'nullable|integer|min:0',
                'client_id' => 'required|exists:clients,id',
                'segment_activite_id' => 'required|exists:segment_activites,id',
                'wilaya_id' => 'nullable|exists:wilayas,id',
            ],
            [
                'code.required' => 'كود المشروع إجباري',
                'code.unique' => 'كود المشروع موجود مسبقًا',

                'intitule.required' => 'عنوان المشروع إجباري',

                'debut.required' => 'تاريخ بداية المشروع إجباري',
                'debut.date' => 'تاريخ بداية المشروع غير صحيح',
                 'fin.date' => 'تاريخ نهاية المشروع غير صحيح',
                'fin.after_or_equal' => 'تاريخ نهاية المشروع يجب أن يكون بعد أو يساوي تاريخ البداية',

                'quantite_exp.integer' => 'الكمية المتوقعة يجب أن تكون رقمًا صحيحًا',
                'quantite_exp.min' => 'الكمية المتوقعة لا يمكن أن تكون سالبة',

                'quantite_accp.integer' => 'الكمية المقبولة يجب أن تكون رقمًا صحيحًا',
                'quantite_accp.min' => 'الكمية المقبولة لا يمكن أن تكون سالبة',

                'quantite_liv.integer' => 'الكمية المسلمة يجب أن تكون رقمًا صحيحًا',
                'quantite_liv.min' => 'الكمية المسلمة لا يمكن أن تكون سالبة',
                'quantite_p.integer' => 'الكمية المتبقية يجب أن تكون رقمًا صحيحًا',
                'quantite_p.min' => 'الكمية المتبقية لا يمكن أن تكون سالبة',

                'client_id.required' => 'الزبون إجباري',
                'client_id.exists' => 'الزبون المختار غير موجود',

                'segment_activite_id.required' => 'قطاع النشاط إجباري',
                'segment_activite_id.exists' => 'قطاع النشاط المختار غير موجود',

                'wilaya_id.exists' => 'الولاية المختارة غير موجودة',
            ]
        );
        
        if ($projet->bloque == 1) {
    return response()->json([
        'message' => 'Impossible de modifier un projet bloqué'
    ], 403);
}

if ($projet->valide == 0) {
    return response()->json([
        'message' => 'Projet non validé'
    ], 403);
}
        $projet->update($validated);
        return $projet;
    }

    public function destroy(Projet $projet)
    {
        $projet->delete();
        return response()->noContent();
    }

    // ✅ إضافة: مشاريع العميل المسجّل فقط
    public function showMe()
    {
        $client = auth()->user();

        return Projet::where('client_id', $client->id)
                     ->where('valide', 1)
                     ->where('bloque', 0)
                     ->with(['segmentActivite', 'wilaya'])
                     ->get();
    }
}

