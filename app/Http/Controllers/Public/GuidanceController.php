<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DegreeLevel;
use App\Models\Scholarship;
use Illuminate\View\View;

class GuidanceController extends Controller
{
    public function howToApply(): View
    {
        $levels = DegreeLevel::query()->ordered()->get();

        $steps = [
            [
                'title' => 'Check eligibility',
                'description' => 'Confirm nationality, degree requirements, minimum GPA/percentage, age limits, and field restrictions on the official call.',
                'cta_label' => 'Browse Open Scholarships',
                'cta_url' => route('scholarships.index'),
            ],
            [
                'title' => 'Collect and attest documents',
                'description' => 'Gather academic transcripts, degrees, CNIC/passport, and arrange IBCC, HEC, or MOFA attestation where required.',
                'cta_label' => 'See National Scholarships',
                'cta_url' => route('scholarships.national'),
            ],
            [
                'title' => 'Take the language test, if required',
                'description' => 'Check whether IELTS/TOEFL is mandatory or if an English Proficiency Certificate (EPC) from your university is accepted.',
                'cta_label' => 'Filter IELTS-Waived Programs',
                'cta_url' => route('scholarships.index', ['ielts' => Scholarship::IELTS_WAIVED_EPC]),
            ],
            [
                'title' => 'Write the statement of purpose, CV and research proposal',
                'description' => 'Tailor your motivation letter or SOP to the host program, clearly connecting your background to future goals.',
                'cta_label' => 'Browse Sample Letters',
                'cta_url' => route('library.index', ['type' => 'sample']),
            ],
            [
                'title' => 'Request recommendation letters',
                'description' => 'Ask two or three professors or supervisors at least 3–4 weeks early and share your CV and target program details.',
                'cta_label' => 'View Sample Letters',
                'cta_url' => route('library.index', ['type' => 'sample']),
            ],
            [
                'title' => 'Contact a supervisor or university, if required',
                'description' => 'For Master\'s by research and PhD programs (e.g., CSC, MEXT, DAAD), email prospective professors early for acceptance letters.',
                'cta_label' => 'Read Application Guides',
                'cta_url' => route('library.index', ['type' => 'guide']),
            ],
            [
                'title' => 'Submit before the deadline',
                'description' => 'Review PDF file limits, verify portal timezones, and submit at least 48 hours before the closing date.',
                'cta_label' => 'View Deadlines Calendar',
                'cta_url' => route('deadlines.index'),
            ],
            [
                'title' => 'Prepare for the interview',
                'description' => 'Practice explaining your academic projects, why you chose the host country/university, and your post-study plans.',
                'cta_label' => 'Read Interview Guides',
                'cta_url' => route('library.index', ['type' => 'guide']),
            ],
            [
                'title' => 'Accept the offer and apply for the visa, if studying abroad',
                'description' => 'Confirm your scholarship award letter, prepare financial/medical documents, and book your embassy visa appointment early.',
                'cta_label' => 'Explore Country Visa Guides',
                'cta_url' => route('countries.index'),
            ],
        ];

        return view('public.guidance.how-to-apply', compact('levels', 'steps'));
    }

    public function level(DegreeLevel $degreeLevel): View
    {
        $levels = DegreeLevel::query()->ordered()->get();

        $scholarships = Scholarship::query()
            ->open()
            ->with(['country', 'degreeLevels'])
            ->whereHas('degreeLevels', fn ($q) => $q->where('degree_levels.id', $degreeLevel->id))
            ->orderByRaw('CASE WHEN deadline IS NULL THEN 1 ELSE 0 END')
            ->orderBy('deadline')
            ->limit(6)
            ->get();

        return view('public.guidance.level', compact('degreeLevel', 'levels', 'scholarships'));
    }
}
