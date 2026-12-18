<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Home · {{ config('app.name', 'Tweeter') }}</title>

        @fonts
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="{{ asset('js/dashboard_profile.js') }}"></script>
    </head>
    <body class="bg-white/85 text-slate-950 antialiased">
        <div class="mx-auto min-h-screen max-w-7xl lg:grid lg:grid-cols-[260px_minmax(0,600px)] xl:grid-cols-[260px_minmax(0,600px)_320px]">
            @include('templates.dashboardleftsidebar')

            <main class="min-h-screen min-w-0 border-slate-200 lg:border-x">
                <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/85 backdrop-blur-md">
                    <div class="flex items-center justify-between px-4 py-3 lg:hidden">
                        <div class="flex size-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700" aria-label="Alex Morgan profile">AM</div>
                        <a href="{{ url('/dashboard') }}" class="font-bold">Home</a>
                        <button type="button" data-action="open-post" class="rounded-full bg-sky-500 px-4 py-2 text-sm font-bold text-white">Post</button>
                    </div>
                    <div class="grid grid-cols-2">
                        <button type="button" id="for-you-button" class="relative px-4 py-4 text-center text-sm font-bold hover:bg-slate-100">For you<span class="absolute inset-x-1/3 bottom-0 h-1 rounded-full bg-sky-500"></span></button>
                        {{-- <button type="button" class="px-4 py-4 text-center text-sm font-medium text-slate-500 hover:bg-slate-100">Following</button> --}}
                    </div>
                </header>

                <section class="border-b border-slate-200 bg-white px-4 py-4 text-lg font-bold sm:px-4" aria-label="Create a post">
                    <div class="flex gap-3">
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">
                           @if (filled(auth()->user()->profile) && Str::contains(auth()->user()->profile, 'users/'))
                                <img 
                                    data-post-image="" 
                                    alt="Image attached to post" 
                                    class="max-h-110 rounded-full object-cover" 
                                    loading="lazy" 
                                    src="/storage/{{ auth()->user()->profile }}"
                                >
                            @elseif (filled(auth()->user()->profile))
                                <img 
                                    data-post-image="" 
                                    alt="Image attached to post" 
                                    class="max-h-110 rounded-full object-cover" 
                                    loading="lazy" 
                                    src="{{ auth()->user()->profile }}"
                                >
                            @else
                                <img 
                                    data-post-image="" 
                                    alt="Image attached to post" 
                                    class="max-h-110 rounded-full object-cover" 
                                    loading="lazy" 
                                    src="/images/defaultuser.jpg"
                                >
                            @endif
                        </div>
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

                <section id="feed" aria-label="Home feed">
                    {{-- Tweets main feed posted here --}}
                </section>
            </main>

            @include('templates.dashboardrightsidebar')
        </div>

    </body>
</html>