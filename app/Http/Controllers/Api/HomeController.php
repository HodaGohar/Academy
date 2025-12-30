<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResourceCollection;
use App\Http\Resources\CurriculumResourceCollection;
use App\Models\Course;
use App\Services\InterestedCoursesService;
use Illuminate\Http\Request;
use Stevebauman\Location\Facades\Location;

class HomeController extends Controller
{
    protected $interestedCoursesService;
    public function __construct(InterestedCoursesService $interestedCoursesService)
    {
        $this->interestedCoursesService = $interestedCoursesService;
    }
    public function recommendedCourses(Request $request)
    {
        $position = Location::get();
        $countryCode = $position->countryCode ?? null;
        $realIp = request()->ip();

        $query = Course::query();

        $interestedCoursesIDs =  $this->interestedCoursesService->getInterestedCourses($request->ip());
        $interestedTermsIDs =  $this->interestedCoursesService->getInterestedTerms($request->ip());

        if ($interestedCoursesIDs) {
            $interestedCourses =  (clone $query)->whereIn('id', $interestedCoursesIDs)->get();
        }
        if ($interestedTermsIDs) {
            $suggestedCourses = (clone $query)
                ->whereHas('subject.term', fn($q) => $q->whereIn('terms.id', $interestedTermsIDs))
                ->get();
        }

        $recommendedCourses = $suggestedCourses->merge($interestedCourses)->unique('id');
        // if ($countryCode) {
        //     $query->whereHas('subject.term.grade.stage.curriculum', function($q) use ($countryCode) {
        //         $q->where('countryCode', $countryCode);
        //     });
        // }
        // if ($gradeId) {
        //     $query->whereHas('subject.term.grade', function($q) use ($gradeId) {
        //         $q->where('id', $gradeId);
        //     });
        // }

        if ($recommendedCourses->isNotEmpty()) {
                $filteredRecommended = (clone $query)
                    ->whereIn('id', $recommendedCourses->pluck('id'))
                    ->paginate(10);
            }
        if (empty($filteredRecommended) || $filteredRecommended->isEmpty()) {
            $filteredRecommended = $query->paginate(10);

            // Ultimate fallback: Random courses
            if ($filteredRecommended->isEmpty()) {
                $filteredRecommended = Course::inRandomOrder()->paginate(10);
            }
        }

        // $courses = $query->paginate(10);

        // if ($courses->isEmpty()) {
        //     $courses = Course::query()
        //         ->inRandomOrder()
        //         ->limit(10)
        //         ->paginate(10);
        // }
        // return $filteredRecommended;
        return new CourseResourceCollection($filteredRecommended);
    }

}
