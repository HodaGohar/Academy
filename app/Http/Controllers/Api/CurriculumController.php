<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Curriculum;
use Illuminate\Http\Response;
use App\Http\Resources\CurriculumResourceCollection;
use App\Http\Resources\CurriculumResource;
use Illuminate\Validation\ValidationException;
use Str;

class CurriculumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $curricula = Curriculum::paginate(15);
        return new CurriculumResourceCollection($curricula);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user() || !auth()->user()->can('create curricula')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $data = $request->validate([
                'name' => 'required|string|max:255|unique:curricula,name',
                'description' => 'nullable|string',
                'image' => 'required|image',
            ]);
            if ($request->hasFile('image')) {
                $file_image = $request->file('image');
                $image = Str::random(6);
                saveRequestFile($file_image, "$image", "curricula_images");
            }

            $curriculum = Curriculum::create(
                ['name' => $request->name,
                'description' => $request->description,
                'image' => $image,]
            );
            return new CurriculumResource($curriculum);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create curriculum',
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
            $curriculum = Curriculum::with('stages')->findOrFail($id);
            return new CurriculumResource($curriculum);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Curriculum not found'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user() || !auth()->user()->can('update curricula')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $curriculum = Curriculum::findOrFail($id);

            // Always require mandatory fields, make optional fields conditional
            $validationRules = [
                'name' => 'required|string|max:255|unique:curricula,name,' . $curriculum->id,
            ];

            if ($request->has('description')) {
                $validationRules['description'] = 'nullable|string';
            }

            $data = $request->validate($validationRules);

            $curriculum->update($data);
            return new CurriculumResource($curriculum);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update curriculum',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!auth()->user() || !auth()->user()->can('delete curricula')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $curriculum = Curriculum::withCount('stages')->findOrFail($id);
            if ($curriculum->stages_count > 0) {
                return response()->json([
                    'message' => "Can't delete because it has stages."
                ], 400);
            }
            $curriculum->delete();
            return response()->json(['message' => 'Curriculum deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete curriculum',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function subtopic_image(Request $request,$folder, $img, $no_cache)
    {
        $paths = findFiles("$folder", "$img");
        if (isset($paths[0]) && $paths[0]) {
            return responseFile($paths[0], "$img");
        }
        return response(['message' => 'not found'], 404);
    }
}
