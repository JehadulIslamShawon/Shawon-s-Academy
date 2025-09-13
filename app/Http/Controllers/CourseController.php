<?php

    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use App\Models\Course;
    use App\Models\Module;
    use App\Models\Content;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Support\Carbon;

class CourseController extends Controller
{
      public function cour_cm(Request $request)
    {
        // Validation rules for course, modules, and contents
        $validator = Validator::make($request->all(), [
            'course_title' => 'required|string|max:255',
            'course_description' => 'nullable|string',
            'course_category' => 'nullable|string|max:255',
        ]);
         if ($validator->fails()) {
            return redirect()->back()
                        ->withErrors($validator)
                        ->withInput();
        }
        // Create the course
        $course = Course::create([
            'title' => $request->input('course_title'),
            'description' => $request->input('course_description'),
            'category' => $request->input('course_category'),
            'created_at' => Carbon::now(),
        ]);
        return back()->with('course_success', 'Course created successfully!');
    }
      public function module_post(Request $request)
    {

        // return $request;
        // Create the module

        $module = Module::create([
           'course_id' => $request->input('course_id'),
            'title' => $request->input('title'),
            'learning_object' => $request->input('learning_object'),
        ]);
        return back()->with('module_success', 'Module created successfully!');
    }
      public function content_post(Request $request)
    {
        $request->validate([
            'module_title_id'   => 'required|exists:modules,id',
            'content_title'     => 'required|string|max:255',
            'content_description' => 'nullable|string',
            'pdf'   => 'nullable|file|mimes:pdf|max:10240', // 10 MB
            'word'  => 'nullable|file|mimes:doc,docx|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/ogg,video/webm|max:51200', // 50 MB
        ]);
          $data = $request->only([
            'module_title_id',
            'content_title',
            'content_description',
        ]);
          if ($request->hasFile('pdf')) {
           $fileName = time() . '_' . $request->file('pdf')->getClientOriginalName();
        $request->file('pdf')->move(public_path('contents/pdf'), $fileName);
        $data['pdf'] = 'contents/pdf/' . $fileName;
        }
        if ($request->hasFile('word')) {
             $fileName = time() . '_' . $request->file('word')->getClientOriginalName();
        $request->file('word')->move(public_path('contents/word'), $fileName);
        $data['word'] = 'contents/word/' . $fileName;

        }
        if ($request->hasFile('video')) {
             $fileName = time() . '_' . $request->file('video')->getClientOriginalName();
        $request->file('video')->move(public_path('contents/video'), $fileName);
        $data['video'] = 'contents/video/' . $fileName;
        }

        Content::create($data);

        return redirect()->back()->with('success', 'Content uploaded successfully!');
    }

    // public function index()
    // {
    //     $contents = Content::with('module')->latest()->get();
    //     return view('contents.index', compact('contents'));
    // }





}
