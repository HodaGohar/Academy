<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function show($id)
    {
        $blogs = [
            [
                'id' => 1,
                'img' => 'assets/images/course/1.jpg', 
                'name' => 'Degree', 
                'title' => "The Future of Remote Work: Trending Now", 
            ],
            [
                'id' => 2,
                'img' => 'assets/images/course/2.jpg', 
                'name' => 'University', 
                'title' => "The Psychology of Learning: How Cognitive", 
            ],
            [
                'id' => 3,
                'img' => 'assets/images/course/3.jpg', 
                'name' => 'Developer', 
                'title' => "Crafting Compelling Presentations: Design", 
            ],
            [
                'id' => 4,
                'img' => 'assets/images/course/4.jpg', 
                'name' => 'HTML5', 
                'title' => "Demystifying Data Science: A Beginner’s", 
            ],
            [
                'id' => 5,
                'img' => 'assets/images/course/5.jpg', 
                'name' => 'Institution', 
                'title' => "The Art of Effective Online Collaboration", 
            ],
            [
                'id' => 6,
                'img' => 'assets/images/course/6.jpg', 
                'name' => 'Graduation', 
                'title' => "Student Success Stories: From Learning", 
            ],
            [
                'id' => 7,
                'img' => 'assets/images/course/7.jpg', 
                'name' => 'Certification', 
                'title' => "Instructor Spotlight: Meet the Faces Behind", 
            ],
            [
                'id' => 8,
                'img' => 'assets/images/course/8.jpg', 
                'name' => 'Frontend', 
                'title' => "Navigating the Job Market: Career Tips", 
            ],
            [
                'id' => 9,
                'img' => 'assets/images/course/9.jpg', 
                'name' => 'Mobile', 
                'title' => "Building a Growth Mindset: Strategie", 
            ]
        ];

        // Find the course by ID
        $item = collect($blogs)->firstWhere('id', $id);

        // If course not found, return 404 error
        if (!$item) {
            abort(404);
        }

        // Return the view and pass the course data to the view
        return view('blog-detail', compact('item'));
    }
}
