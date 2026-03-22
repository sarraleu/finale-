<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wilaya;

class WilayaController extends Controller
{
    public function index()
    {
        return Wilaya::all();
    }

    public function store(Request $request)
    {
        
         $validated = $request->validate([
            'code' => 'required|string|max:2|unique:wilayas,code',
           'description' => 'required|string|max:255',
        ] ,
        [
           
            'code.unique' => 'Le code doit être unique.',
            'description.max' => 'La description ne doit pas dépasser 255 caractères.',
        ]);

        // ✅ Create Wilaya
        $wilaya = Wilaya::create($validated);

        // ✅ Response
        return response()->json([
            'message' => 'Wilaya créée avec succès',
            'data' => $wilaya
        ], 201);
    }

    public function show(Wilaya $wilaya)
    {
        return $wilaya;
    }

    public function update(Request $request, Wilaya $wilaya)
{
    $validated = $request->validate(
        [
            'code' => 'required|string|max:2|unique:wilayas,code,' . $wilaya->id,
            'description' => 'required|string|max:255',
        ],
        [
            'code.unique' => 'كود الولاية مستعمل من قبل',
        ]
    );

    $wilaya->update($validated);

    return response()->json([
        'message' => 'تم تعديل الولاية بنجاح',
        'data' => $wilaya
    ]);
}


    public function destroy(Wilaya $wilaya)
    {
        $wilaya->delete();
        return response()->noContent();
    }

    public function fct(Wilaya $wilaya)
    {
        return $wilaya->clients;
    }
}
