<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Term;
use Illuminate\Http\Response;
use App\Http\Resources\TermResourceCollection;
use App\Http\Resources\TermResource;
use Illuminate\Validation\ValidationException;

class TermController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $terms = Term::paginate(15);
        return new TermResourceCollection($terms);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user() || !auth()->user()->can('create terms')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'grade_id' => 'required|exists:grades,id',
            ]);

            $term = Term::create($data);
            return new TermResource($term);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create term',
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
            $term = Term::with('subjects')->findOrFail($id);
            return new TermResource($term);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Term not found'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user() || !auth()->user()->can('update terms')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $term = Term::findOrFail($id);

            // Always require mandatory fields, make optional fields conditional
            $validationRules = [
                'name' => 'required|string|max:255',
                'grade_id' => 'required|exists:grades,id',
            ];

            if ($request->has('description')) {
                $validationRules['description'] = 'nullable|string';
            }

            $data = $request->validate($validationRules);

            $term->update($data);
            return new TermResource($term);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update term',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!auth()->user() || !auth()->user()->can('delete terms')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $term = Term::withCount('subjects')->findOrFail($id);
            if ($term->subjects_count > 0) {
                return response()->json([
                    'message' => "Can't delete because it has subjects."
                ], 400);
            }
            $term->delete();
            return response()->json(['message' => 'Term deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete term',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
