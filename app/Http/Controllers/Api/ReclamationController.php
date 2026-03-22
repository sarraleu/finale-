<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use Illuminate\Http\Request;

class ReclamationController extends Controller
{
    public function index()
    {
        return Reclamation::with('client')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
        ]);

        return Reclamation::create($data);
    }

    public function show($id)
    {
        return Reclamation::with('details')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $reclamation = Reclamation::findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:open,answered,closed'
        ]);

        $reclamation->update($data);

        return $reclamation;
    }

    public function destroy($id)
    {
        Reclamation::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
