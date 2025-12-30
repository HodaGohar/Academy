<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\InterestedCoursesService;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Resources\CourseResourceCollection;
use App\Http\Resources\CourseResource;
use Illuminate\Support\Facades\Redis;
use Illuminate\Validation\ValidationException;
use Str;
use App\Services\TransactionService;


class CourseController extends Controller
{
    protected $transactionService, $interestedCoursesService;

    public function __construct(TransactionService $transactionService,InterestedCoursesService $interestedCoursesService)
    {
        $this->transactionService = $transactionService;
        $this->interestedCoursesService = $interestedCoursesService;
    }


    public function index(Request $request)
    {
        $query = Course::query();

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $courses = $query->paginate(12)->withQueryString();
        return new CourseResourceCollection($courses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user() || !auth()->user()->can('create courses')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $data = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'required|image',
                'user_id' => 'required|exists:users,id',
                'subject_id' => 'required|exists:subjects,id',
                'price' => 'required|numeric|min:0',
            ]);


            if ($request->hasFile('image')) {
                $file_image = $request->file('image');
                $image = Str::random(6);
                saveRequestFile($file_image, "$image", "courses");
                $data['image'] = $image;
            }
            $course = Course::create($data);
            return new CourseResource($course);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create course',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function show(Request $request,$id)
    {

        try {
            $course = Course::findOrFail($id);
            // Redis::set("interested_courses", $id);

            try {
                // Store the interested course in Redis by store the term id to get courses for the same term
                $interestedCourses = $this->interestedCoursesService->storeInterestedCourse(
                    $request->ip(),
                    $course->id
                );
                $interestedTerms = $this->interestedCoursesService->storeInterestedTerm(
                    $request->ip(),
                    $course->subject->term_id
                );


                \Log::info('User interest tracked', [
                    'user_id' => auth()->id(),
                    'course_id' => $course->id,
                    'interested_courses' => $interestedCourses,
                    'ip' => request()->ip()
                ]);
                \Log::info('User interest terms', [
                    'user_id' => auth()->id(),
                    'course_id' => $course->id,
                    'interested_terms' => $interestedTerms,
                    'ip' => request()->ip()
                ]);
            } catch (\Exception $redisException) {
                \Log::error('Failed to track interest in Redis', [
                    'error' => $redisException->getMessage(),
                    'user_id' => auth()->id(),
                    'course_id' => $id
                ]);
                // Continue even if Redis fails

        }
            return new CourseResource($course);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Course not found'
            ], 404);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user() || !auth()->user()->can('update courses')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $course = Course::findOrFail($id);

            // Always require all mandatory fields from migration
            $validationRules = [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                // 'image' => 'required|image',
                'user_id' => 'required|exists:users,id',
                'subject_id' => 'required|exists:subjects,id',
                'price' => 'required|numeric|min:0',
            ];

            $data = $request->validate($validationRules);

            if ($request->hasFile('image')) {
                $file_image = $request->file('image');
                $image = Str::random(6);
                deleteOldFile("courses/",$course->image);
                saveRequestFile($file_image, "$image", "courses");
                $data['image'] = $image;
            }
            $course->update($data);
            return new CourseResource($course);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update course',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!auth()->user() || !auth()->user()->can('delete courses')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $course = Course::findOrFail($id);
            deleteOldFile("courses/",$course->image);
            $course->delete();
            return response()->json(['message' => 'Course deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete course',
                'error' => $e->getMessage()
            ], 500);
        }
    }


}
