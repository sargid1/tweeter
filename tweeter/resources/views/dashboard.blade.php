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
    <body class="bg-teal-50 text-slate-950 antialiased">
        <div class="mx-auto min-h-screen max-w-[1280px] lg:grid lg:grid-cols-[260px_minmax(0,600px)] xl:grid-cols-[260px_minmax(0,600px)_320px]">
            @include('templates.dashboardleftsidebar')

            <main class="min-h-screen min-w-0 border-slate-200 lg:border-x">
                <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/85 backdrop-blur-md">
                    <div class="flex items-center justify-between px-4 py-3 lg:hidden">
                        <div class="flex size-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700" aria-label="Alex Morgan profile">AM</div>
                        <a href="{{ url('/dashboard') }}" class="font-bold">Home</a>
                        <button type="button" data-action="open-post" class="rounded-full bg-sky-500 px-4 py-2 text-sm font-bold text-white">Post</button>
                    </div>
                    <div class="grid grid-cols-2">
                        <button type="button" class="relative px-4 py-4 text-center text-sm font-bold hover:bg-slate-100">For you<span class="absolute inset-x-1/3 bottom-0 h-1 rounded-full bg-sky-500"></span></button>
                        <button type="button" class="px-4 py-4 text-center text-sm font-medium text-slate-500 hover:bg-slate-100">Following</button>
                    </div>
                </header>

                <section class="border-b border-slate-200 px-4 py-4" aria-label="Create a post">
                    <div class="flex gap-3">
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">AM</div>
                        <button type="button" data-action="open-post" class="min-w-0 flex-1 py-2 text-left text-xl text-slate-400 hover:text-slate-600">What is happening?!</button>
                    </div>
                    <div class="mt-3 flex items-center justify-between pl-14">
                        <div class="flex items-center gap-1 text-sky-600">
                            <span class="rounded-full p-2" aria-label="Attach an image">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="8.5" cy="9" r="1.5" /><path d="m21 15-5-5L5 20" /></svg>
                            </span>
                            <span class="text-xs font-medium text-slate-500">Text and images</span>
                        </div>
                        <button type="button" data-action="open-post" class="rounded-full bg-sky-500 px-5 py-2 text-sm font-bold text-white transition hover:bg-sky-600">Post</button>
                    </div>
                </section>

                <section id="feed" aria-label="Home feed">
                    <article data-post data-post-id="post-jordan" data-author-name="Jordan Lee" data-author-handle="@jordanlee" data-following="false" data-liked="false" data-likes="28" class="relative border-b border-slate-200 px-4 py-4 transition hover:bg-slate-50/60">
                        <div class="flex gap-3">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-amber-100 font-bold text-amber-800" aria-hidden="true">JL</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-3">
                                    <p class="truncate text-sm"><span data-author class="font-bold">Jordan Lee</span> <span class="text-slate-500">@jordanlee</span> <span class="text-slate-400">·</span> <time class="text-slate-500">12m</time></p>
                                    <div class="relative">
                                        <button type="button" data-action="options" class="rounded-full p-2 text-slate-500 hover:bg-sky-100 hover:text-sky-600" aria-label="Post options" aria-expanded="false"><svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.8" /><circle cx="12" cy="12" r="1.8" /><circle cx="19" cy="12" r="1.8" /></svg></button>
                                        <div data-menu class="absolute right-0 top-10 z-10 hidden w-52 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl">
                                            <button type="button" data-action="edit" class="hidden w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Edit post</button>
                                            <button type="button" data-action="follow" class="w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Follow @jordanlee</button>
                                            <button type="button" data-action="hide" class="w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Hide post</button>
                                            <button type="button" data-action="delete" class="w-full px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50">Delete post</button>
                                        </div>
                                    </div>
                                </div>
                                <p data-post-text class="mt-1 whitespace-pre-wrap text-[15px] leading-6">A small reminder for today: you don't have to have it all figured out to take the next step.</p>
                                <div data-image-wrap class="mt-3 hidden overflow-hidden rounded-2xl border border-slate-200"><img data-post-image alt="Image attached to Jordan Lee's post" class="max-h-[440px] w-full object-cover" loading="lazy"></div>
                                <div data-replies class="mt-2 space-y-3"></div>
                                <div class="mt-3 flex max-w-md items-center justify-between text-slate-500">
                                    <button type="button" data-action="reply" class="group inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-sky-600" aria-label="Reply"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l-2 2v-9.5A7.5 7.5 0 0 1 10.5 4H12a8 8 0 0 1 8 7.5Z" /></svg><span data-reply-count>4</span></button>
                                    <button type="button" data-action="like" class="group inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-pink-600" aria-label="Like post" aria-pressed="false"><svg data-like-icon class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.2a4.8 4.8 0 0 1 8.8 2.6Z" /></svg><span data-like-label>Like</span><span data-like-count>28</span></button>
                                    <span class="rounded-full p-2" aria-label="Share post"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 16V3m0 0L7 8m5-5 5 5M5 13v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6" /></svg></span>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article data-post data-post-id="post-maya" data-author-name="Maya Chen" data-author-handle="@mayachen" data-following="false" data-liked="true" data-likes="142" class="relative border-b border-slate-200 px-4 py-4 transition hover:bg-slate-50/60">
                        <div class="flex gap-3">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-rose-100 font-bold text-rose-700" aria-hidden="true">MC</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-3">
                                    <p class="truncate text-sm"><span data-author class="font-bold">Maya Chen</span> <span class="text-slate-500">@mayachen</span> <span class="text-slate-400">·</span> <time class="text-slate-500">38m</time></p>
                                    <div class="relative">
                                        <button type="button" data-action="options" class="rounded-full p-2 text-slate-500 hover:bg-sky-100 hover:text-sky-600" aria-label="Post options" aria-expanded="false"><svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.8" /><circle cx="12" cy="12" r="1.8" /><circle cx="19" cy="12" r="1.8" /></svg></button>
                                        <div data-menu class="absolute right-0 top-10 z-10 hidden w-52 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl">
                                            <button type="button" data-action="edit" class="hidden w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Edit post</button>
                                            <button type="button" data-action="follow" class="w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Follow @mayachen</button>
                                            <button type="button" data-action="hide" class="w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Hide post</button>
                                            <button type="button" data-action="delete" class="w-full px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50">Delete post</button>
                                        </div>
                                    </div>
                                </div>
                                <p data-post-text class="mt-1 whitespace-pre-wrap text-[15px] leading-6">Found a quiet trail and took the long way home. More afternoons like this, please.</p>
                                <div data-image-wrap class="mt-3 overflow-hidden rounded-2xl border border-slate-200"><img data-post-image src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" alt="Mountain lake surrounded by green hills" class="max-h-[440px] w-full object-cover" loading="lazy"></div>
                                <div data-replies class="mt-2 space-y-3"></div>
                                <div class="mt-3 flex max-w-md items-center justify-between text-slate-500">
                                    <button type="button" data-action="reply" class="group inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-sky-600" aria-label="Reply"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l-2 2v-9.5A7.5 7.5 0 0 1 10.5 4H12a8 8 0 0 1 8 7.5Z" /></svg><span data-reply-count>12</span></button>
                                    <button type="button" data-action="like" class="group inline-flex items-center gap-2 rounded-full p-2 text-sm text-pink-600 hover:text-pink-700" aria-label="Unlike post" aria-pressed="true"><svg data-like-icon class="size-5 fill-current" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.2a4.8 4.8 0 0 1 8.8 2.6Z" /></svg><span data-like-label>Unlike</span><span data-like-count>142</span></button>
                                    <span class="rounded-full p-2" aria-label="Share post"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 16V3m0 0L7 8m5-5 5 5M5 13v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6" /></svg></span>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article data-post data-post-id="post-alex" data-own="true" data-author-name="Alex Morgan" data-author-handle="@alexmorgan" data-following="false" data-liked="false" data-likes="7" class="relative border-b border-slate-200 px-4 py-4 transition hover:bg-slate-50/60">
                        <div class="flex gap-3">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">AM</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-3">
                                    <p class="truncate text-sm"><span data-author class="font-bold">Alex Morgan</span> <span class="text-slate-500">@alexmorgan</span> <span class="text-slate-400">·</span> <time class="text-slate-500">1h</time></p>
                                    <div class="relative">
                                        <button type="button" data-action="options" class="rounded-full p-2 text-slate-500 hover:bg-sky-100 hover:text-sky-600" aria-label="Post options" aria-expanded="false"><svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.8" /><circle cx="12" cy="12" r="1.8" /><circle cx="19" cy="12" r="1.8" /></svg></button>
                                        <div data-menu class="absolute right-0 top-10 z-10 hidden w-52 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl">
                                            <button type="button" data-action="edit" class="w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Edit post</button>
                                            <button type="button" data-action="follow" class="w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Follow @alexmorgan</button>
                                            <button type="button" data-action="hide" class="w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Hide post</button>
                                            <button type="button" data-action="delete" class="w-full px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50">Delete post</button>
                                        </div>
                                    </div>
                                </div>
                                <p data-post-text class="mt-1 whitespace-pre-wrap text-[15px] leading-6">Building something new, one small step at a time. What are you working on this week?</p>
                                <div data-image-wrap class="mt-3 hidden overflow-hidden rounded-2xl border border-slate-200"><img data-post-image alt="Image attached to Alex Morgan's post" class="max-h-[440px] w-full object-cover" loading="lazy"></div>
                                <div data-replies class="mt-2 space-y-3"></div>
                                <div class="mt-3 flex max-w-md items-center justify-between text-slate-500">
                                    <button type="button" data-action="reply" class="group inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-sky-600" aria-label="Reply"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l-2 2v-9.5A7.5 7.5 0 0 1 10.5 4H12a8 8 0 0 1 8 7.5Z" /></svg><span data-reply-count>2</span></button>
                                    <button type="button" data-action="like" class="group inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-pink-600" aria-label="Like post" aria-pressed="false"><svg data-like-icon class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.2a4.8 4.8 0 0 1 8.8 2.6Z" /></svg><span data-like-label>Like</span><span data-like-count>7</span></button>
                                    <span class="rounded-full p-2" aria-label="Share post"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 16V3m0 0L7 8m5-5 5 5M5 13v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6" /></svg></span>
                                </div>
                            </div>
                        </div>
                    </article>
                </section>
            </main>

            @include('templates.dashboardrightsidebar')
        </div>

    </body>
</html>