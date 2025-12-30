<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseTwoController extends Controller
{
    public function show($id)
    {
        $courses = [
            // Define your courses array here
            [
                'id' => 1,
                'img' => 'assets/images/course/1.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$0',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'The Ultimate Course Bundle',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 2,
                'img' => 'assets/images/course/2.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$19',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'App Development Course',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 3,
                'img' => 'assets/images/course/3.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$29',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'Spoken English Popular Course',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 4,
                'img' => 'assets/images/course/4.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$15',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'Back-end Development Course',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 5,
                'img' => 'assets/images/course/5.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$24',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'Front-end Development Course',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 6,
                'img' => 'assets/images/course/6.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$29',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'Full stack Project in Nextjs Course',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 7,
                'img' => 'assets/images/course/7.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$15',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'Why Is Education So Famous?',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 8,
                'img' => 'assets/images/course/8.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$24',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'Difficult Things About Education.',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 9,
                'img' => 'assets/images/course/9.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$29',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'Online Courses from Edupath',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 10,
                'img' => 'assets/images/course/10.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$15',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'Financial Investing Course',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 11,
                'img' => 'assets/images/course/11.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$24',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'Learning Digital Marketing',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ],
            [
                'id' => 12,
                'img' => 'assets/images/course/12.jpg',
                'img1' => 'assets/images/team/2.jpg',
                'name' => 'Calvin Carlo',
                'price' => '$29',
                'lessons' => '10 Lessons',
                'students' => '49 Students',
                'title' => 'Master the Fundamentals of Math',
                'desc' => "The phrasal sequence of the is now so many campaign",
            ]
        ];

        // Find the course by ID
        $item = collect($courses)->firstWhere('id', $id);

        // If course not found, return 404 error
        if (!$item) {
            abort(404);
        }

        // Return the view and pass the course data to the view
        return view('course-detail-two', compact('item'));
    }
}
