<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use app\Models\Course;
use App\Models\Course;
use App\Models\Module;
use App\Models\Content;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $courses = Course::all();
        $modules = Module::all();
         $contents = Content::with('module')->latest()->get();
        // return $courses;
        return view('home',[
            'courses' => $courses,
            'modules' => $modules,
            'contents' => $contents,
        ]);
    }
}
