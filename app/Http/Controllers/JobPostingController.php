<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\Company;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    // ADMIN: CREATE FORM
    public function create()
    {
        $companies = Company::all();

        return view('admin.jobs.create', compact('companies'));
    }

    // ADMIN: STORE JOB
    public function store(Request $request)
{
    $request->validate([
        'company_id'   => 'required|exists:companies,id',
        'title'        => 'required|string|max:255',
        'description'  => 'required|string',
        'eligibility'  => 'required|string|max:255',
        'salary'       => 'required|string|max:255',
        'location'     => 'nullable|string|max:255',
        'skills'       => 'nullable|string',
        'deadline'     => 'required|date',
    ]);

    JobPosting::create([
        'company_id'  => $request->company_id,
        'title'       => $request->title,
        'description' => $request->description,
        'eligibility' => $request->eligibility,
        'salary'      => $request->salary,
        'location'    => $request->location,
        'skills'      => $request->skills,
        'deadline'    => $request->deadline,
    ]);

    return redirect()->back()
        ->with('success', 'Job posted successfully!');
}

    // ADMIN JOBS
    public function adminIndex()
    {
        $jobs = JobPosting::with('company')
            ->latest()
            ->paginate(5);

        return view('admin.jobs.index', compact('jobs'));
    }

    // STUDENT JOBS
    // STUDENT JOBS
public function index(Request $request)
{
    $user = auth()->user();

    $skills = [];

    if (!empty($user->skills)) {

        $skills = array_filter(
            array_map('trim', explode(',', strtolower($user->skills)))
        );
    }

    $query = JobPosting::with('company');

    /*
    |--------------------------------------------------------------------------
    | SEARCH FILTER
    |--------------------------------------------------------------------------
    */

    if ($request->filled('search')) {

        $search = strtolower(trim($request->search));

        $query->where(function ($q) use ($search) {

            $q->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"])
              ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
              ->orWhereRaw('LOWER(skills) LIKE ?', ["%{$search}%"]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | COMPANY FILTER
    |--------------------------------------------------------------------------
    */

    if ($request->filled('company_id')) {

        $query->where('company_id', $request->company_id);
    }

    /*
    |--------------------------------------------------------------------------
    | LOCATION FILTER
    |--------------------------------------------------------------------------
    */

    if ($request->filled('location')) {

        $location = strtolower(trim($request->location));

        $query->whereRaw(
            'LOWER(location) LIKE ?',
            ["%{$location}%"]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SALARY FILTER
    |--------------------------------------------------------------------------
    */

    if ($request->filled('salary')) {

        $salary = strtolower(trim($request->salary));

        $query->whereRaw(
            'LOWER(salary) LIKE ?',
            ["%{$salary}%"]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADVANCED SKILLS FILTER
    |--------------------------------------------------------------------------
    */

    if ($request->filled('skills')) {

        $skillInputs = array_filter(
            array_map(
                'trim',
                explode(',', strtolower($request->skills))
            )
        );

        $query->where(function ($q) use ($skillInputs) {

            foreach ($skillInputs as $skill) {

                $q->orWhereRaw(
                    'LOWER(skills) LIKE ?',
                    ["%{$skill}%"]
                );

                $q->orWhereRaw(
                    'LOWER(description) LIKE ?',
                    ["%{$skill}%"]
                );

                $q->orWhereRaw(
                    'LOWER(title) LIKE ?',
                    ["%{$skill}%"]
                );
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | JOB FETCH
    |--------------------------------------------------------------------------
    */

    $jobs = $query
        ->latest()
        ->paginate(5)
        ->appends($request->all());

    /*
    |--------------------------------------------------------------------------
    | RECOMMENDATION SCORE
    |--------------------------------------------------------------------------
    */

    $jobs->getCollection()->transform(function ($job) use ($skills) {

        $text = strtolower(
            $job->title . ' ' .
            $job->description . ' ' .
            $job->eligibility . ' ' .
            $job->skills . ' ' .
            $job->location
        );

        $score = 0;

        foreach ($skills as $skill) {

            if (!empty($skill) && str_contains($text, $skill)) {

                $score += 10;
            }
        }

        $job->score = $score;

        return $job;
    });

    /*
    |--------------------------------------------------------------------------
    | SORT RECOMMENDED FIRST
    |--------------------------------------------------------------------------
    */

    $sorted = $jobs->getCollection()
        ->sortByDesc('score')
        ->values();

    $jobs->setCollection($sorted);

    $recommendedJobs = $sorted
        ->filter(fn($job) => $job->score > 0);

    $otherJobs = $sorted
        ->filter(fn($job) => $job->score === 0);

    $companies = Company::all();

    return view('student.jobs.index', compact(
        'jobs',
        'recommendedJobs',
        'otherJobs',
        'companies'
    ));
}
}