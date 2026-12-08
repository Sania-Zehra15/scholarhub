<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreSubmissionRequest;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function create(): View
    {
        return view('public.submit');
    }

    public function store(StoreSubmissionRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['website']);
        $data['status'] = Submission::STATUS_PENDING;

        Submission::query()->create($data);

        return redirect()
            ->route('submissions.create')
            ->with('status', 'Thank you! Your scholarship submission has been sent to our admin team for verification.');
    }
}
