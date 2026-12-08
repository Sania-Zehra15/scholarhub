<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSubmissionRequest;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $submissions = Submission::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.submissions.index', compact('submissions', 'status'));
    }

    public function show(Submission $submission): View
    {
        return view('admin.submissions.show', compact('submission'));
    }

    public function update(UpdateSubmissionRequest $request, Submission $submission): RedirectResponse
    {
        $data = $request->validated();
        $data['reviewed_at'] = now();

        $submission->update($data);

        return redirect()
            ->route('admin.submissions.show', $submission)
            ->with('status', 'Submission status updated.');
    }

    public function destroy(Submission $submission): RedirectResponse
    {
        $submission->delete();

        return redirect()
            ->route('admin.submissions.index')
            ->with('status', 'Submission deleted.');
    }
}
