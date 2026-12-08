<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('public.pages.about');
    }

    public function privacy(): View
    {
        return view('public.pages.privacy');
    }

    public function terms(): View
    {
        return view('public.pages.terms');
    }

    public function contact(): View
    {
        return view('public.pages.contact');
    }

    public function storeContact(StoreContactRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['website']);
        $data['is_read'] = false;

        ContactMessage::query()->create($data);

        return redirect()
            ->route('pages.contact')
            ->with('status', 'Thank you for reaching out. Your message has been received by the ScholarHub team.');
    }
}
