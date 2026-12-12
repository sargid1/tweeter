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
                    <h2 id="tweets-heading" class="border-b border-slate-200 bg-white px-4 py-4 text-lg font-bold sm:px-6">Tweets</h2>

                    {{-- @forelse ($user->posts as $tweet) --}}
                        <article class="border-b border-slate-200 px-4 py-5 transition hover:bg-slate-50/60 sm:px-6">
                            <div class="flex gap-3">
                                @if (filled(auth()->user()->profile_picture ?? null))
                                    <img
                                        src="{{ asset('storage/' . auth()->user()->profile_picture) }}"
                                        alt=""
                                        class="size-11 shrink-0 rounded-full object-cover"
                                    >
                                @else
                                    <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700" aria-hidden="true">
                                        {{ strtoupper(mb_substr(auth()->user()->firstname ?? '', 0, 1) . mb_substr(auth()->user()->lastname ?? '', 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-baseline gap-x-2">
                                        <span class="font-bold">{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}</span>
                                        {{-- @if ($tweet->created_at ? null : null)
                                            <time class="text-sm text-slate-500" datetime="{{ $tweet->created_at->toISOString() }}">{{ $tweet->created_at->diffForHumans() }}</time>
                                        @endif --}}
                                    </div>
                                    {{-- @if ($tweet->post_text ? null : null)
                                        <p class="mt-1 whitespace-pre-wrap break-words text-[15px] leading-6">{{ $tweet->post_text }}</p>
                                    @endif
                                    @if ($tweet->post_image ? null : null)
                                        <img
                                            src="{{ asset('storage/' . $tweet->post_image) }}"
                                            alt="Image attached to tweet"
                                            class="mt-3 max-h-[440px] w-full rounded-2xl border border-slate-200 object-cover"
                                            loading="lazy"
                                        >
                                    @endif --}}
                                </div>
                            </div>
                        </article>
                    {{-- @empty --}}
                        <p class="px-4 py-12 text-center text-sm text-slate-500 sm:px-6">No tweets yet.</p>
                    {{-- @endforelse --}}
                </section>
            </main>

            @include('templates.dashboardrightsidebar')
        </div>
    </body>
</html>
