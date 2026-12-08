<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Scholarship;
use App\Models\Submission;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'published' => Scholarship::query()->published()->count(),
                'drafts' => Scholarship::query()->where('status', Scholarship::STATUS_DRAFT)->count(),
                'closing_this_week' => Scholarship::query()->closingSoon(7)->count(),
                'pending_submissions' => Submission::query()->where('status', Submission::STATUS_PENDING)->count(),
                'unread_messages' => ContactMessage::query()->unread()->count(),
                'needs_verification' => Scholarship::query()->needsVerification()->count(),
            ],
            'closingSoon' => Scholarship::query()
                ->with('country')
                ->closingSoon(7)
                ->limit(5)
                ->get(),
            'recentScholarships' => Scholarship::query()
                ->with('country')
                ->latest('updated_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
