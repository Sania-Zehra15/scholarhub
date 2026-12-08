<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ScholarHub — National & International Scholarships')</title>
    <meta name="description" content="@yield('meta_description', 'Find verified national (Pakistan) and international scholarships with deadlines, eligibility, document checklists, and step-by-step guidance.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="ScholarHub">
    <meta property="og:title" content="@yield('title', 'ScholarHub — National & International Scholarships')">
    <meta property="og:description" content="@yield('meta_description', 'Find verified national (Pakistan) and international scholarships with deadlines, eligibility, document checklists, and step-by-step guidance.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/og-scholarhub.png'))">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'ScholarHub — National & International Scholarships')">
    <meta name="twitter:description" content="@yield('meta_description', 'Find verified national (Pakistan) and international scholarships with deadlines, eligibility, document checklists, and step-by-step guidance.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-scholarhub.png'))">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased">
    {{-- Navbar --}}
    <header class="no-print bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-slate-900 shrink-0">
                <span class="text-indigo-600">Scholar</span>Hub
            </a>

            <nav class="hidden lg:flex items-center gap-5 text-sm font-medium text-slate-700">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">Home</a>
                <a href="{{ route('scholarships.index') }}" class="{{ request()->routeIs('scholarships.index', 'scholarships.show') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">Scholarships</a>
                <a href="{{ route('scholarships.national') }}" class="{{ request()->routeIs('scholarships.national') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">National</a>
                <a href="{{ route('scholarships.international') }}" class="{{ request()->routeIs('scholarships.international') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">International</a>
                <a href="{{ route('deadlines.index') }}" class="{{ request()->routeIs('deadlines.index') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">Deadlines</a>
                <a href="{{ route('countries.index') }}" class="{{ request()->routeIs('countries.*') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">Countries</a>
                <a href="{{ route('library.index', ['type' => 'guide']) }}" class="{{ request()->routeIs('library.*') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">Guides &amp; Samples</a>
                <a href="{{ route('guidance.how-to-apply') }}" class="{{ request()->routeIs('guidance.how-to-apply', 'levels.show') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">How to Apply</a>
            </nav>

            <div class="flex items-center gap-3">
                <form action="{{ route('scholarships.index') }}" method="GET" class="hidden sm:flex items-center">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search scholarships..."
                           class="w-40 lg:w-48 rounded-l-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none">
                    <button type="submit" class="rounded-r-lg bg-indigo-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-indigo-700">
                        Go
                    </button>
                </form>

                <button type="button" data-mobile-nav-toggle aria-label="Toggle navigation"
                        class="lg:hidden rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700">
                    Menu
                </button>
            </div>
        </div>

        {{-- Mobile Nav --}}
        <div data-mobile-nav class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-2 text-sm">
            <a href="{{ route('home') }}" class="block py-1 font-medium text-slate-700 hover:text-indigo-600">Home</a>
            <a href="{{ route('scholarships.index') }}" class="block py-1 font-medium text-slate-700 hover:text-indigo-600">All Scholarships</a>
            <a href="{{ route('scholarships.national') }}" class="block py-1 font-medium text-slate-700 hover:text-indigo-600">National (Pakistan)</a>
            <a href="{{ route('scholarships.international') }}" class="block py-1 font-medium text-slate-700 hover:text-indigo-600">International</a>
            <a href="{{ route('deadlines.index') }}" class="block py-1 font-medium text-slate-700 hover:text-indigo-600">Deadlines</a>
            <a href="{{ route('countries.index') }}" class="block py-1 font-medium text-slate-700 hover:text-indigo-600">Country Guides</a>
            <a href="{{ route('library.index', ['type' => 'guide']) }}" class="block py-1 font-medium text-slate-700 hover:text-indigo-600">Guides &amp; Sample Letters</a>
            <a href="{{ route('guidance.how-to-apply') }}" class="block py-1 font-medium text-slate-700 hover:text-indigo-600">How to Apply</a>
            <a href="{{ route('submissions.create') }}" class="block py-1 font-medium text-slate-700 hover:text-indigo-600">Submit a Scholarship</a>
            <a href="{{ route('pages.contact') }}" class="block py-1 font-medium text-slate-700 hover:text-indigo-600">Contact</a>
            <form action="{{ route('scholarships.index') }}" method="GET" class="pt-2 flex">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search scholarships..."
                       class="flex-1 rounded-l-lg border border-slate-300 px-3 py-1.5 text-sm">
                <button type="submit" class="rounded-r-lg bg-indigo-600 px-3 py-1.5 text-sm font-semibold text-white">Go</button>
            </form>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="no-print bg-slate-900 text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
            <div>
                <div class="text-lg font-extrabold text-white">
                    <span class="text-indigo-400">Scholar</span>Hub
                </div>
                <p class="mt-2 text-slate-400 leading-relaxed">
                    Verified national (Pakistan) and international scholarships with clear eligibility, deadlines, and printable step-by-step guidance.
                </p>
            </div>
            <div>
                <h3 class="font-semibold text-white mb-2">Scholarships</h3>
                <ul class="space-y-1.5 text-slate-400">
                    <li><a href="{{ route('scholarships.index') }}" class="hover:text-white">All Scholarships</a></li>
                    <li><a href="{{ route('scholarships.national') }}" class="hover:text-white">National (Pakistan)</a></li>
                    <li><a href="{{ route('scholarships.international') }}" class="hover:text-white">International</a></li>
                    <li><a href="{{ route('deadlines.index') }}" class="hover:text-white">Deadlines Calendar</a></li>
                    <li><a href="{{ route('countries.index') }}" class="hover:text-white">Country Guides</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-white mb-2">Guidance &amp; Library</h3>
                <ul class="space-y-1.5 text-slate-400">
                    <li><a href="{{ route('guidance.how-to-apply') }}" class="hover:text-white">How to Apply</a></li>
                    <li><a href="{{ route('library.index', ['type' => 'guide']) }}" class="hover:text-white">Application Guides</a></li>
                    <li><a href="{{ route('library.index', ['type' => 'article']) }}" class="hover:text-white">Articles</a></li>
                    <li><a href="{{ route('library.index', ['type' => 'sample']) }}" class="hover:text-white">Sample Letters</a></li>
                    <li><a href="{{ route('submissions.create') }}" class="hover:text-white">Submit a Scholarship</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-white mb-2">ScholarHub</h3>
                <ul class="space-y-1.5 text-slate-400">
                    <li><a href="{{ route('pages.about') }}" class="hover:text-white">About</a></li>
                    <li><a href="{{ route('pages.contact') }}" class="hover:text-white">Contact</a></li>
                    <li><a href="{{ route('pages.privacy') }}" class="hover:text-white">Privacy Policy</a></li>
                    <li><a href="{{ route('pages.terms') }}" class="hover:text-white">Terms of Use</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} ScholarHub. Built for students.
        </div>
    </footer>
</body>
</html>
