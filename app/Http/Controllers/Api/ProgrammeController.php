<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Programme;
use Illuminate\Http\Request;

class ProgrammeController extends Controller
{
    public function index()
    {
        return Programme::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'du_au' => 'required|string|max:255',
            ],
            [
                'du_au.required' => 'فترة البرنامج (من – إلى) إجبارية',
                'du_au.string' => 'فترة البرنامج يجب أن تكون نصًا',
                'du_au.max' => 'فترة البرنامج لا يجب أن تتجاوز 255 حرفًا',
            ]
        );
        return Programme::create($request->all());
    }

    public function show(Programme $programme)
    {
        return $programme;
    }

    public function update(Request $request, Programme $programme)
    {
         $validated = $request->validate(
            [
                'du_au' => 'required|string|max:255',
            ],
            [
                'du_au.required' => 'فترة البرنامج (من – إلى) إجبارية',
                'du_au.string' => 'فترة البرنامج يجب أن تكون نصًا',
                  'du_au.max' => 'فترة البرنامج لا يجب أن تتجاوز 255 حرفًا',
            ]
        );
        $programme->update($request->all());
        return $programme;
    }

    public function destroy(Programme $programme)
    {
        $programme->delete();
        return ['message' => 'Deleted'];
    }
}

