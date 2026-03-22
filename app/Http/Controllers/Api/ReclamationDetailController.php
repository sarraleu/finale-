<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReclamationDetail;

class ReclamationDetailController extends Controller
{
    public function index()
    {
        return ReclamationDetail::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reclamation_id' => 'required|exists:reclamations,id',
            'sender_type' => 'required|in:client,admin',
            'type' => 'required|in:qualite,quantite,retard,autre',

            'message' => 'required|string',
        ]);

        return ReclamationDetail::create($data);
    }

    public function show(ReclamationDetail $detail)
    {
        return $detail;
    }

    public function update(Request $request, ReclamationDetail $detail)
{
    $data = $request->validate([
        'sender_type' => 'sometimes|in:client,admin',
        'type' => 'sometimes|in:qualite,quantite,retard,autre',
        'message' => 'sometimes|string|max:1000',
    ]);

    $detail->update($data);

    return response()->json([
        'message' => 'تم تحديث التفاصيل بنجاح',
        'data' => $detail
    ]);
}


    public function destroy(ReclamationDetail $detail)
    {
        $detail->delete();
        return response()->noContent();
    }
}

