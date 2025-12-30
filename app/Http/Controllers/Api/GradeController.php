<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Grade;
use Illuminate\Http\Response;
use App\Http\Resources\GradeResourceCollection;
use App\Http\Resources\GradeResource;
use Illuminate\Validation\ValidationException;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $grades = Grade::paginate(15);
        return new GradeResourceCollection($grades);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user() || !auth()->user()->can('create grades')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'stage_id' => 'required|exists:stages,id',
            ]);

            $grade = Grade::create($data);
            return new GradeResource($grade);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create grade',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $grade = Grade::with('terms')->findOrFail($id);
            return new GradeResource($grade);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Grade not found'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user() || !auth()->user()->can('update grades')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $grade = Grade::findOrFail($id);

            // Always require mandatory fields, make optional fields conditional
            $validationRules = [
                'name' => 'required|string|max:255',
                'stage_id' => 'required|exists:stages,id',
            ];

            if ($request->has('description')) {
                $validationRules['description'] = 'nullable|string';
            }

            $data = $request->validate($validationRules);

            $grade->update($data);
            return new GradeResource($grade);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update grade',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!auth()->user() || !auth()->user()->can('delete grades')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $grade = Grade::withCount('terms')->findOrFail($id);
            if ($grade->terms_count > 0) {
                return response()->json([
                    'message' => "Can't delete because it has terms."
                ], 400);
            }
            $grade->delete();
            return response()->json(['message' => 'Grade deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete grade',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
