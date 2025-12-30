<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LessonResource;
use App\Http\Resources\LessonResourceCollection;
use App\Models\Branch;
use App\Models\Lesson;
use App\Models\LessonContent;
use App\Services\LessonService;
use DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Str;

class LessonController extends Controller
{
    protected $lessonService;

    public function __construct(LessonService $lessonService)
    {
        $this->lessonService = $lessonService;
    }

    public function createBranch(Lesson $lesson, Request $request){
        try {
                $data = $request->validate([
                    'name' => [
                        'required',
                        'string',
                        'max:255',
                        Rule::unique('branches')->where(function ($query) use ($lesson) {
                            return $query->where('lesson_id', $lesson->id);
                        })
                    ],
                ]);
            $branch = $this->lessonService->createBranch($lesson,$data);
            return response()->json(['branch'=>$branch],201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Validation failed'
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create branch: ' . $e->getMessage()
            ], 500);
        }

    }
    public function updateBranch( Branch $branch, Request $request)
    {

        try {
            // Validate the request data
            $data = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('branches')
                        ->where(function ($query) use($branch)  {
                            return $query->where('lesson_id', $branch->lesson->id);
                        })
                        ->ignore($branch->id)
                ],
            ]);

            $branch = $this->lessonService->updateBranch($branch, $data);

            return response()->json([
                'success' => true,
                'branch' => $branch,
                'message' => 'Branch updated successfully'
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Validation failed'
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update branch: ' . $e->getMessage()
            ], 500);
        }
    }
    public function index()
    {
        $lessons = Lesson::paginate(12);
        return new LessonResourceCollection($lessons);
    }
    public function lookUps() {
        return response()->json(Lesson::$types);
    }

    public function store(Request $request)
    {

        if (!auth()->user() || !auth()->user()->can('create lessons')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        DB::beginTransaction();
        try {
            $data = $request->validate([
                'title' => [
                    'required',
                    'string',
                    Rule::unique('lessons')->where('course_id', $request->course_id)
                ],
                'description' => 'required|string',
                'cover_image' => 'required|image|max:2048',
                'course_id' => 'required|exists:courses,id',
                'content' => 'required|array|min:1',
                'content.*.type' => ['required', Rule::in(Lesson::$types)],

                'content.*.branch_id' => 'nullable|exists:branches,id',
                'content.*.youtube_link' => 'required_if:content.*.type,youtube|url|',
            ]);

            // Additional file validation
            foreach ($request->input('content') as $index => $contentItem) {
                switch ($contentItem['type']) {
                    case Lesson::TYPE_PDF:
                        $request->validate([
                            "content.$index.pdf" => 'required|file',
                            "content.$index.name" => 'required|string|max:255'
                        ]);
                        break;
                    case Lesson::TYPE_YOUTUBE:
                        $request->validate([
                            "content.$index.youtube_link" => 'required|url',
                            "content.$index.name" => 'required|string|max:255'
                        ]);
                        break;
                    case Lesson::TYPE_VIDEO:
                        $request->validate([
                            "content.$index.video" => 'required|file',
                            "content.$index.name" => 'required|string|max:255'
                        ]);
                        break;
                    case Lesson::TYPE_MCQ:
                        $request->validate([
                            "content.$index.question" => 'required|string',
                            "content.$index.options" => 'required|array'
                        ]);
                        break;
                    case Lesson::TYPE_OPEN_QUESTION:
                        $request->validate([
                            "content.$index.question" => 'required|string',
                            "content.$index.correct_answer" => 'required|string'
                        ]);
                        break;
                }
            }
            if ($request->hasFile('image')) {
                $file_image = $request->file('image');
                $image = Str::random(6);
                saveRequestFile($file_image, "$image", "courses");
                $data['image'] = $image;
            }
            $lesson = Lesson::create($data);

            $lesson = $this->lessonService->createLessonContent($lesson,$request->content,$request);

            DB::commit();
            return new LessonResource($lesson);
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create course',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Lesson $lesson)
    {

        if (!auth()->user() || !auth()->user()->can('update lessons')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        DB::beginTransaction();
        try {
            $data = $request->validate([
                'title' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('lessons')
                        ->where('course_id', $lesson->course_id)
                        ->ignore($lesson->id)
                ],
                'description' => 'required|string',
                'cover_image' => 'sometimes|image',
                'course_id' => 'required|exists:courses,id',
                'content' => 'sometimes|array|min:1',
                'content.*.type' => ['sometimes', Rule::in(Lesson::$types)],
                'content.*.branch_id' => 'nullable|exists:branches,id',
                'content.*.youtube_link' => 'required_if:content.*.type,youtube|url',
                'content.*.id' => 'sometimes|exists:lesson_contents,id' // For existing content updates
            ]);

            // Additional file validation
            if ($request->has('content')) {
                foreach ($request->input('content') as $index => $contentItem) {
                    switch ($contentItem['type']) {
                        case Lesson::TYPE_PDF:
                            $request->validate([
                                "content.$index.pdf" => 'required|file',
                                "content.$index.name" => 'required|string|max:255'
                            ]);
                            break;
                        case Lesson::TYPE_YOUTUBE:
                            $request->validate([
                                "content.$index.youtube_link" => 'required|url',
                                "content.$index.name" => 'required|string|max:255'
                            ]);
                            break;
                        case Lesson::TYPE_VIDEO:
                            $request->validate([
                                "content.$index.video" => 'required|file',
                                "content.$index.name" => 'required|string|max:255'
                            ]);
                            break;
                        case Lesson::TYPE_MCQ:
                            $request->validate([
                                "content.$index.question" => 'required|string',
                                "content.$index.options" => 'required|array'
                            ]);
                            break;
                        case Lesson::TYPE_OPEN_QUESTION:
                            $request->validate([
                                "content.$index.question" => 'required|string',
                                "content.$index.correct_answer" => 'required|string'
                            ]);
                            break;
                    }
                }
            }

            // Handle cover image update
            if ($request->hasFile('cover_image')) {
                $file_image = $request->file('cover_image');
                $image = Str::random(6);
                saveRequestFile($file_image, "$image", "lessons");
                $data['cover_image'] = $image;

                // Delete old image if exists
                if ($lesson->cover_image) {
                    deleteOldFile("lessons/",$lesson->cover_image);
                }
                $lesson->cover_image = $image;
            }

            $lesson->title = $data['title'];
            $lesson->description = $data['description'];
            $lesson->course_id = $data['course_id'];
            $lesson->save();

            // Update lesson content
            if ($request->has('content')) {
                $lesson = $this->lessonService->updateLessonContent($lesson, $request->content, $request);
            }

            DB::commit();
            return new LessonResource($lesson->fresh());
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update lesson',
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
            $lesson = Lesson::findOrFail($id);
            return new LessonResource($lesson);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Lesson not found'
            ], 404);
        }
    }



    public function destroy(Lesson $lesson)
    {
        if (!auth()->user() || !auth()->user()->can('delete lessons')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        DB::beginTransaction();
        try {
            // Delete all lesson contents
            $lesson->contents()->each(function (LessonContent $content) {

                $content->delete();
            });

            // Delete the lesson itself
            $lesson->delete();

            DB::commit();
            return response()->json(['message' => 'Lesson deleted successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to delete lesson',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function deleteContent($type,$id)  {
        if (!auth()->user() || !auth()->user()->can('delete lessons')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $message =  $this->lessonService->deleteContent($type,$id);
        return response()->json(['message' => $message], 200);
    }
}
