<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function __invoke(): View
    {
        $scholarships = Scholarship::query()
            ->with('country')
            ->needsVerification()
            ->orderByRaw('CASE WHEN verified_at IS NULL THEN 0 ELSE 1 END')
            ->orderBy('verified_at')
            ->paginate(20);

        return view('admin.verification.index', compact('scholarships'));
    }
}
