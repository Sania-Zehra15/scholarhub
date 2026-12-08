<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\Scholarship;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $nationalCount = Scholarship::query()->open()->where('type', Scholarship::TYPE_NATIONAL)->count();
        $internationalCount = Scholarship::query()->open()->where('type', Scholarship::TYPE_INTERNATIONAL)->count();

        $closingSoon = Scholarship::query()
            ->open()
            ->with(['country', 'degreeLevels'])
            ->where('deadline_type', Scholarship::DEADLINE_FIXED)
            ->whereNotNull('deadline')
            ->orderBy('deadline')
            ->limit(6)
            ->get();

        $latest = Scholarship::query()
            ->open()
            ->with(['country', 'degreeLevels'])
            ->latest('verified_at')
            ->latest('created_at')
            ->limit(6)
            ->get();

        $levels = DegreeLevel::query()
            ->ordered()
            ->withCount(['scholarships' => fn ($q) => $q->open()])
            ->get();

        $countries = Country::query()
            ->active()
            ->withCount(['scholarships' => fn ($q) => $q->open()])
            ->orderBy('name')
            ->get();

        return view('public.home', compact(
            'nationalCount',
            'internationalCount',
            'closingSoon',
            'latest',
            'levels',
            'countries'
        ));
    }
}
