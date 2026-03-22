<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SegmentActivite;

class SegmentActiviteController extends Controller
{
    public function index()
    {
        return SegmentActivite::all();
    }

    public function store(Request $request)
    {
         $validated = $request->validate(
            [
                'code' => 'required|string|max:255|unique:segment_activites,code',
                'description' => 'required|string|max:255|unique:segment_activites,description',
            ],
            [
                'code.required' => 'كود قطاع النشاط إجباري',
                'code.string' => 'كود قطاع النشاط يجب أن يكون نصًا',
                'code.max' => 'كود قطاع النشاط لا يجب أن يتجاوز 255 حرفًا',
                'code.unique' => 'كود قطاع النشاط موجود مسبقًا',

                'description.required' => 'وصف قطاع النشاط إجباري',
                'description.string' => 'وصف قطاع النشاط يجب أن يكون نصًا',
                'description.max' => 'وصف قطاع النشاط لا يجب أن يتجاوز 255 حرفًا',
                'description.unique' => 'وصف قطاع النشاط موجود مسبقًا',
            ]
        );
        return SegmentActivite::create($request->all());
    }

    public function show(SegmentActivite $segment)
    {
        return response()->json($segment);
    }

    public function update(Request $request, SegmentActivite $segment)
    {
          $validated = $request->validate(
            [
                'code' => 'required|string|max:255|unique:segment_activites,code,' . $segment->id,
                'description' => 'required|string|max:255|unique:segment_activites,description,' . $segment->id,
            ],
            [
                'code.required' => 'كود قطاع النشاط إجباري',
                'code.string' => 'كود قطاع النشاط يجب أن يكون نصًا',
                'code.max' => 'كود قطاع النشاط لا يجب أن يتجاوز 255 حرفًا',
                'code.unique' => 'كود قطاع النشاط موجود مسبقًا',

                'description.required' => 'وصف قطاع النشاط إجباري',
                'description.string' => 'وصف قطاع النشاط يجب أن يكون نصًا',
                'description.max' => 'وصف قطاع النشاط لا يجب أن يتجاوز 255 حرفًا',
                'description.unique' => 'وصف قطاع النشاط موجود مسبقًا',
            ]
        );
        $segment->update($request->all());
        return response()->json($segment);
    }

    public function destroy(SegmentActivite $segment)
    {
        $segment->delete();
        return response()->noContent();
    }

    public function fct(SegmentActivite $segment)
    {
        // ترجع كل المشاريع المرتبطة بهذا segment
        return $segment->projets;
    }
}

