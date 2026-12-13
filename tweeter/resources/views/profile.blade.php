<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ auth()->user()->firstname }} {{ auth()->user()->lastname }} · {{ config('app.name', 'Tweeter') }}</title>

        @fonts
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="{{ asset('js/login_register.js') }}"></script>
        <script src="{{ asset('js/dashboard_profile.js') }}"></script>
    </head>
    <body class="bg-teal-50 text-slate-950 antialiased">
        <div class="mx-auto min-h-screen max-w-[1280px] lg:grid lg:grid-cols-[260px_minmax(0,600px)] xl:grid-cols-[260px_minmax(0,600px)_320px]">
            @include('templates.dashboardleftsidebar')

            <main class="min-h-screen min-w-0 border-slate-200 lg:border-x">
                <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/85 px-4 py-4 backdrop-blur-md">
                    <a href="{{ url('/dashboard') }}" class="text-xl font-bold hover:text-sky-600">Profile</a>
                </header>

                <section class="border-b border-slate-200 bg-white px-4 py-6 sm:px-6" aria-label="User profile">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                        @if (filled($user->profile_picture ?? null))
                            <img
                                {{-- src="{{ asset('storage/' . $user->profile_picture) }}" --}}
                                alt="{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}'s profile picture"
                                class="size-24 shrink-0 rounded-full object-cover ring-4 ring-sky-100"
                            >
                        @else
                            <div class="flex size-24 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-2xl font-bold text-indigo-700 ring-4 ring-sky-100" role="img" aria-label="{{ auth()->user()->firstname }} {{ auth()->user()->lastname }} profile picture">
                                {{ strtoupper(mb_substr(auth()->user()->firstname ?? '', 0, 1) . mb_substr(auth()->user()->lastname ?? '', 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <h1 class="break-words text-2xl font-extrabold">{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}</h1>
                            <p class="mt-1 break-all text-sm text-slate-600">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                </section>

                <section aria-labelledby="tweets-heading">
                  

                    <section class="border-b border-slate-200 bg-white px-4 py-4 text-lg font-bold sm:px-6" aria-label="Create a post">
                        <div class="flex gap-3">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">AM</div>
                            <button type="button" data-action="open-post" class="min-w-0 flex-1 py-2 text-left text-xl text-slate-400 hover:text-slate-600">What is happening?!</button>
                            {{-- <button type="button" data-action="open-post" class="rounded-full bg-sky-500 px-5 py-2 text-sm font-bold text-white transition hover:bg-sky-600">Post</button> --}}
                        </div>
                        <div class="mt-3 flex items-center justify-between pl-14">
                            <div class="flex items-center gap-1 text-sky-600">
                                {{-- <span class="rounded-full p-2" aria-label="Attach an image">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="8.5" cy="9" r="1.5" /><path d="m21 15-5-5L5 20" /></svg>
                                </span>
                                <span class="text-xs font-medium text-slate-500">Text and images</span> --}}
                            </div>
                            </div>
                    </section>  
                    <h2 id="tweets-heading" class="border-b border-slate-200 bg-white px-4 py-4 text-lg font-bold sm:px-6">Tweets</h2>
                        
                    <section id="feed" aria-label="Home feed">
                        {{-- Tweets main feed posted here --}}
                    </section>
                </section>
            </main>

            @include('templates.dashboardrightsidebar')
        </div>
    </body>
</html>
