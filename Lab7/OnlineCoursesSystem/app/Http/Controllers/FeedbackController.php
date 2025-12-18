<?php

namespace App\Http\Controllers;

use App\Http\Requests\Feedback\StoreFeedbackRequest;
use App\Repositories\FeedbackRepository\FeedbackRepositoryInterface;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    protected $feedbackRepository;

    public function __construct(FeedbackRepositoryInterface $feedbackRepository)
    {
        $this->feedbackRepository = $feedbackRepository;
    }

    public function filterByStatus(Request $request, Course $course)
    {
        $status = $request->query('status');

        $feedbacks = $course->feedbacks()
            ->where('status', $status)
            ->get();

        return view('courses.show', compact('course', 'feedbacks'));
    }


    /**
     * Show the form for creating a new resource.
     */
//    public function create()
//    {
//        return view('feedback.create');
//        //
//    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFeedbackRequest $request, Course $course)
    {
        $course->feedbacks()->create($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Feedback added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course, Feedback $feedback)
    {
        return view('feedback.show', compact('feedback', 'course'));
    }

}
