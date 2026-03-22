<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SecteurActivite;

class SecteurActiviteController extends Controller
{
    public function index()
    {
        return SecteurActivite::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'code'        => 'required|unique:secteur_activites,code',
                'description' => 'required|string|max:255',
            ],
            [
                'code.required'        => 'حقل الكود فارغ',
                'code.unique'          => 'هذا الكود موجود مسبقًا',
                'description.required' => 'وصف القطاع إجباري',
            ]
        );

        return response()->json(SecteurActivite::create($validated), 201);
    }

    public function show(SecteurActivite $secteur)
    {
        return response()->json($secteur);
    }

    public function update(Request $request, SecteurActivite $secteur)
    {
        $validated = $request->validate(
            [
                'code'        => 'required|unique:secteur_activites,code,' . $secteur->id, // ✅ إصلاح: كان $secteurActivite->id
                'description' => 'required|string|max:255',
            ],
            [
                'code.required'        => 'حقل الكود فارغ',
                'code.unique'          => 'هذا الكود موجود مسبقًا',
                'description.required' => 'وصف القطاع إجباري',
            ]
        );

        $secteur->update($validated);
        return response()->json($secteur);
    }

    public function destroy(SecteurActivite $secteur)
    {
        $secteur->delete();
        return response()->json(['message' => 'تم الحذف بنجاح']);
    }

    public function fct(SecteurActivite $secteur)
    {
        return $secteur->clients;
    }
}
