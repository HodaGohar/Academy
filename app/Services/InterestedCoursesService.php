<?php
namespace App\Services;

use Illuminate\Support\Facades\Redis;

class InterestedCoursesService
{

    public function storeInterestedCourse($userIP, $courseId)
    {
        $key = "userIP:{$userIP}:interested_courses";

        // Remove any existing instance to avoid duplicates
        Redis::lrem($key, 0, $courseId);

        // Push to beginning of list
        Redis::lpush($key, $courseId);

        // Trim list to 15 elements
        Redis::ltrim($key, 0, 14);

        // Return current list
        return Redis::lrange($key, 0, -1);
    }
    public function storeInterestedTerm($userIP, $termId)
    {
        $key = "userIP:{$userIP}:interested_terms";

        // Remove any existing instance to avoid duplicates
        Redis::lrem($key, 0, $termId);

        // Push to beginning of list
        Redis::lpush($key, $termId);

        // Trim list to 15 elements
        Redis::ltrim($key, 0, 2);

        // Return current list
        return Redis::lrange($key, 0, -1);
    }
    public function getInterestedCourses($userIP)
    {
        $key = "userIP:{$userIP}:interested_courses";
        return Redis::lrange($key, 0, -1); // Returns all elements in the list
    }

    public function getInterestedTerms($userIP)
    {
        $key = "userIP:{$userIP}:interested_terms";
        return Redis::lrange($key, 0, -1); // Returns all elements in the list
    }
}
