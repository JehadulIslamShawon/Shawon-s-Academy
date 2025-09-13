@extends('layouts.app')
@section('content')
  <div class="contt">
    <div class="container mb-5 mt-3">

        <style>
            /* Eye-catching table styles */
            .table th, .table td {
                vertical-align: middle;
                text-align: center;
            }

            .table-hover tbody tr:hover {
                background-color: #d1ecf1; /* light blue on hover */
                transition: 0.3s;
            }

            .table-striped tbody tr:nth-of-type(odd) {
                background-color: #f8f9fa; /* light gray stripe */
            }

            .table-bordered th, .table-bordered td {
                border: 1px solid #dee2e6;
            }

            /* Optional: adjust card padding for tables */
            .card-body table {
                width: 100%;
            }
        </style>

        {{-- Course Section --}}
        <section>
            <div class="row align-items-stretch">
                <div class="col-lg-6 d-flex">
                    <div class="card mb-4 flex-fill">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold">Add Course Information</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ Route('cour_cm') }}" method="post">
                                @csrf
                                <div class="mb-3">
                                    <label for="courseTitle" class="form-label">Course Title</label>
                                    <input type="text" class="form-control" id="courseTitle" name="course_title" required>
                                </div>
                                <div class="mb-3">
                                    <label for="courseDescription" class="form-label">Description</label>
                                    <textarea class="form-control" name="course_description" id="courseDescription" rows="3" required></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="courseCategory" class="form-label">Category</label>
                                        <select class="form-select" id="courseCategory" name="course_category" required>
                                            <option value="">Select a category</option>
                                            <option value="technology">Technology</option>
                                            <option value="business">Business</option>
                                            <option value="design">Design</option>
                                            <option value="marketing">Marketing</option>
                                        </select>
                                    </div>
                                </div>
                                <button class="button btn btn-success">Save</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 d-flex">
                    <div class="card mb-4 flex-fill">
                        <div class="card-header">Available Courses</div>
                        <div class="card-body">
                            <table class="table table-bordered table-hover table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>SL</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Category</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($courses as $course)
                                        <tr>
                                            <td>{{ $course->id }}</td>
                                            <td>{{ $course->title }}</td>
                                            <td>{{ $course->description }}</td>
                                            <td>{{ $course->category }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Module Section --}}
        <section>
            <div class="row align-items-stretch">
                <div class="col-lg-6 d-flex">
                    <div class="card mb-4 flex-fill">
                        <div class="card-header">Add Course Module</div>
                        <div class="card-body">
                            <form id="module-form" action="{{ route('module_post') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="moduleTitle" class="form-label">Module For</label>
                                    <select class="form-select" id="contentType" required name="course_id">
                                        <option value="">Select type</option>
                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="moduleTitle" class="form-label">Module Title</label>
                                    <input type="text" class="form-control" id="moduleTitle" name="title" required>
                                </div>
                                <div class="mb-3">
                                    <label for="moduleObjective" class="form-label">Learning Objectives</label>
                                    <textarea class="form-control" name="learning_object" id="moduleObjective" rows="3"></textarea>
                                </div>
                                <button type="submit" id="save-module" class="btn btn-primary">Save Module</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 d-flex">
                    <div class="card mb-4 flex-fill">
                        <div class="card-header">Available Modules</div>
                        <div class="card-body">
                            <table class="table table-bordered table-hover table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>SL</th>
                                        <th>Course for</th>
                                        <th>Course ID</th>
                                        <th>Title</th>
                                        <th>Learning Objective</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($modules as $module)
                                        <tr>
                                            <td>{{ $module->id }}</td>
                                            <td>{{ $module->course->title }}</td>
                                            <td>{{ $module->course_id }}</td>
                                            <td>{{ $module->title }}</td>
                                            <td>{{ $module->learning_object }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Content Section --}}
        <section>
            <div class="row align-items-stretch">
                <div class="col-lg-6 d-flex">
                    <div class="card mb-4 flex-fill">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold">Add Content</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ Route('content_post') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="moduleTitle" class="form-label">Content For Module</label>
                                    <select class="form-select" id="contentType" required name="module_title_id">
                                        <option value="">Select type of Module</option>
                                        @foreach ($modules as $module)
                                            <option value="{{ $module->id }}">{{ $module->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="courseTitle" class="form-label">Content Title</label>
                                    <input type="text" class="form-control" id="courseTitle" name="content_title" required>
                                </div>
                                <label for="pdf" class="form-label">PDF file</label>
                                <input class="form-select" type="file" name="pdf" accept="application/pdf">

                                <label for="word" class="form-label">Word file</label>
                                <input class="form-select" type="file" name="word" accept=".doc,.docx,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">

                                <label for="video" class="form-label">Video</label>
                                <input class="form-select" type="file" name="video" accept="video/*">

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" name="content_description" id="contentBody" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="button btn btn-success">Save</button>
                            </form>

                            <div id="preview"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 d-flex">
                    <div class="card mb-4 flex-fill">
                        <div class="card-header">Available Content</div>
                        <div class="card-body">
                            <h2>Course Contents</h2>
                            @foreach ($contents as $content)
                                <div style="border:1px solid #ddd; padding:10px; margin-bottom:15px;">
                                    <h4>Content Title: {{ $content->content_title }}</h4>
                                    <p>Content Description: {{ $content->content_description }}</p>
                                    <small>Module: {{ $content->module->title ?? 'N/A' }}</small>

                                    @if ($content->pdf)
                                        <p><a href="{{ asset($content->pdf) }}" target="_blank">View PDF</a></p>
                                    @endif

                                    @if ($content->word)
                                        <p><a href="{{ asset($content->word) }}" target="_blank">Download Word</a></p>
                                    @endif

                                    @if ($content->video)
                                        <video controls style="max-width:100%; height:300px;">
                                            <source src="{{ asset($content->video) }}">
                                        </video>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>


@endsection
