<?php

namespace App\Http\Controllers\Api;

use App\Models\PlageHoraire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PlageHoraireController extends Controller
{
    public function index()
    {
        return PlageHoraire::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'code'        => 'required|unique:plage_horaires,code',
                'description' => 'required|string|max:255',
            ],
            [
                'code.required'        => 'حقل الكود فارغ',
                'code.unique'          => 'هذا الكود موجود مسبقًا',
                'description.required' => 'وصف الفترة الزمنية إجباري',
            ]
        );

        return response()->json(PlageHoraire::create($validated), 201);
    }

    public function show(PlageHoraire $plage)
    {
        return response()->json($plage);
    }

    public function update(Request $request, PlageHoraire $plage)
    {
        $validated = $request->validate(
            [
                'code'        => 'required|string|max:50|unique:plage_horaires,code,' . $plage->id,
                'description' => 'required|string|max:255',
            ],
            [
                'code.required'        => 'حقل الكود فارغ',
                'code.unique'          => 'هذا الكود موجود مسبقًا',
                'description.required' => 'وصف الفترة الزمنية إجباري',
            ]
        );

        $plage->update($validated);
        return response()->json($plage);
    }

    public function destroy(PlageHoraire $plage)
    {
        $plage->delete();
        return response()->json(['message' => 'تم الحذف بنجاح']);
    }
}
