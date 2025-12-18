<?php

namespace App\Http\Controllers;


use App\Repositories\CourseRepository\CourseRepositoryInterface;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     *
     * Display a listing of the resource.
     */
    protected $courseRepository;

    public function __construct(CourseRepositoryInterface $courseRepository){
        $this->courseRepository = $courseRepository;
    }

    public function search(Request $request)
    {
        $term = $request->query('q');

        $courses = $this->courseRepository->search($term);

        return view('courses.index', compact('courses'));
    }

    public function index()
    {
        //
        $courses = $this->courseRepository->all();
        return view('courses.index', compact('courses'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('courses.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    {
        $this->courseRepository->create($request->validated());

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $course = $this->courseRepository->find($id);
        $course->load('feedbacks');
        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        //
        $course = $this->courseRepository->find($id);
        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, string $id)
    {
        //
        $course = $this->courseRepository->find($id);
        $this->courseRepository->update($course, $request->validated());

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = $this->courseRepository->find($id);
        $this->courseRepository->delete($course);

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
