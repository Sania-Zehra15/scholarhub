<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\View\View;

class DeadlineController extends Controller
{
    public function __invoke(): View
    {
        $fixedGrouped = Scholarship::query()
            ->open()
            ->with(['country', 'degreeLevels'])
            ->where('deadline_type', Scholarship::DEADLINE_FIXED)
            ->whereNotNull('deadline')
            ->orderBy('deadline')
            ->get()
            ->groupBy(fn (Scholarship $scholarship) => $scholarship->deadline->format('F Y'));

        $rollingScholarships = Scholarship::query()
            ->open()
            ->with(['country', 'degreeLevels'])
            ->where('deadline_type', '!=', Scholarship::DEADLINE_FIXED)
            ->orderBy('title')
            ->get();

        return view('public.deadlines', compact('fixedGrouped', 'rollingScholarships'));
    }
}
