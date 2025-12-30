<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use Illuminate\Http\Response;
use App\Http\Resources\SubjectResourceCollection;
use App\Http\Resources\SubjectResource;
use Illuminate\Validation\ValidationException;
use Str;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = Subject::paginate(15);
        return new SubjectResourceCollection($subjects);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user() || !auth()->user()->can('create subjects')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'term_id' => 'required|exists:terms,id',
            ]);

            if ($request->hasFile('image')) {
                $file_image = $request->file('image');
                $image = Str::random(6);
                saveRequestFile($file_image, "$image", "subjects");
                $data['image'] = $image;
            }
            $subject = Subject::create($data);
            return new SubjectResource($subject);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create subject',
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
            $subject = Subject::findOrFail($id);
            return new SubjectResource($subject);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Subject not found'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user() || !auth()->user()->can('update subjects')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $subject = Subject::findOrFail($id);

            // Always require mandatory fields, make optional fields conditional
            $validationRules = [
                'name' => 'required|string|max:255',
                'term_id' => 'required|exists:terms,id',
            ];

            if ($request->has('description')) {
                $validationRules['description'] = 'nullable|string';
            }

            $data = $request->validate($validationRules);
            if ($request->hasFile('image')) {
                $file_image = $request->file('image');
                $image = Str::random(6);
                deleteOldFile("subjects/",$subject->image);
                saveRequestFile($file_image, "$image", "subjects");
                $data['image'] = $image;
            }
            $subject->update($data);
            return new SubjectResource($subject);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update subject',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!auth()->user() || !auth()->user()->can('delete subjects')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $subject = Subject::findOrFail($id);
            deleteOldFile("subjects/",$subject->image);
            $subject->delete();
            return response()->json(['message' => 'Subject deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete subject',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
