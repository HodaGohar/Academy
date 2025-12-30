<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stage;
use Illuminate\Http\Response;
use App\Http\Resources\StageResourceCollection;
use App\Http\Resources\StageResource;
use Illuminate\Validation\ValidationException;

class StageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stages = Stage::paginate(15);
        return new StageResourceCollection($stages);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user() || !auth()->user()->can('create stages')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'curriculum_id' => 'required|exists:curricula,id',
            ]);

            $stage = Stage::create($data);
            return new StageResource($stage);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create stage',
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
            $stage = Stage::with('grades')->findOrFail($id);
            return new StageResource($stage);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Stage not found'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user() || !auth()->user()->can('update stages')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $stage = Stage::findOrFail($id);

            // Always require mandatory fields, make optional fields conditional
            $validationRules = [
                'name' => 'required|string|max:255',
                'curriculum_id' => 'required|exists:curricula,id',
            ];

            if ($request->has('description')) {
                $validationRules['description'] = 'nullable|string';
            }

            $data = $request->validate($validationRules);

            $stage->update($data);
            return new StageResource($stage);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update stage',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!auth()->user() || !auth()->user()->can('delete stages')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $stage = Stage::withCount('grades')->findOrFail($id);
            if ($stage->grades_count > 0) {
                return response()->json([
                    'message' => "Can't delete because it has grades."
                ], 400);
            }
            $stage->delete();
            return response()->json(['message' => 'Stage deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete stage',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
