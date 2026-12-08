<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — ScholarHub')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Mobile top bar --}}
        <div class="lg:hidden bg-white border-b border-slate-200 px-4 h-14 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="text-lg font-extrabold tracking-tight">
                <span class="text-indigo-600">Scholar</span>Hub <span class="text-xs font-semibold text-slate-500">Admin</span>
            </a>
            <button type="button" data-sidebar-toggle class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700">
                Menu
            </button>
        </div>

        {{-- Sidebar --}}
        <aside data-admin-sidebar class="hidden lg:flex lg:w-64 lg:flex-col bg-slate-900 text-slate-100 shrink-0">
            <div class="h-16 px-6 flex items-center border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-extrabold tracking-tight text-white">
                    <span class="text-indigo-400">Scholar</span>Hub <span class="text-xs font-medium text-slate-400">Admin</span>
                </a>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                   class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>

                <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Scholarships
                </div>
                <a href="{{ route('admin.scholarships.index') }}"
                   class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.scholarships.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    All Scholarships
                </a>
                <a href="{{ route('admin.verification.index') }}"
                   class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.verification.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Verification Queue
                </a>

                <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Content &amp; Inbox
                </div>
                <a href="{{ route('admin.articles.index') }}"
                   class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.articles.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Guides &amp; Samples
                </a>
                <a href="{{ route('admin.submissions.index') }}"
                   class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.submissions.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Submissions
                </a>
                <a href="{{ route('admin.messages.index') }}"
                   class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.messages.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Contact Messages
                </a>

                <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Lookups
                </div>
                <a href="{{ route('admin.countries.index') }}"
                   class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.countries.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Countries &amp; Guides
                </a>
                <a href="{{ route('admin.degree-levels.index') }}"
                   class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.degree-levels.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Degree Levels
                </a>
                <a href="{{ route('admin.fields-of-study.index') }}"
                   class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.fields-of-study.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Fields of Study
                </a>

                <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Account
                </div>
                <a href="{{ route('admin.password.edit') }}"
                   class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.password.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Change Password
                </a>
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                   class="block rounded-lg px-3 py-2 font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
                    View Public Site ↗
                </a>
            </nav>

            <div class="p-4 border-t border-slate-800">
                <div class="text-xs text-slate-400 truncate">{{ auth()->user()->name }}</div>
                <div class="text-xs text-slate-500 truncate mb-3">{{ auth()->user()->email }}</div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-lg border border-slate-700 px-3 py-1.5 text-xs font-medium text-slate-200 hover:bg-slate-800">
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main content --}}
        <div class="flex-1 min-w-0">
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">@yield('heading', 'Dashboard')</h1>
                    @hasSection('subheading')
                        <p class="text-sm text-slate-500">@yield('subheading')</p>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    @yield('header_actions')
                </div>
            </header>

            <main class="p-6 max-w-7xl">
                @if (session('status'))
                    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold">Please fix the following errors:</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
