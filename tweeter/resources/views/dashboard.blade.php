<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Home · {{ config('app.name', 'Tweeter') }}</title>

        @fonts
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="bg-teal-50 text-slate-950 antialiased">
        <div class="mx-auto min-h-screen max-w-[1280px] lg:grid lg:grid-cols-[260px_minmax(0,600px)] xl:grid-cols-[260px_minmax(0,600px)_320px]">
            <aside class="sticky top-0 hidden h-screen flex-col px-4 py-4 lg:flex">
                <a href="{{ url('/dashboard') }}" class="mb-5 inline-flex size-12 items-center justify-center rounded-full transition hover:bg-slate-100" aria-label="Tweeter home">
                    <svg class="size-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3L12 14.6 5.6 22H2.5l7.3-8.4L1.8 2h6.4l4.5 6.8L18.9 2Zm-1.1 18h1.7L7.3 3.9H5.5L17.8 20Z" /></svg>
                </a>

                <nav aria-label="Main navigation" class="space-y-1">
                    <a href="{{ url('/dashboard') }}" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl font-bold transition hover:bg-slate-100" aria-current="page">
                        <svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m22 5.8-7.1 16.4c-.5 1.1-1.9 1.1-2.4 0L9.2 16l-6.3-3.3c-1.1-.6-1.1-2 0-2.5L19.3 3c1.7-.7 3.4 1.1 2.7 2.8ZM9.8 14.2l2.2 4.5 5.6-12.8-7.8 8.3Z" /></svg>
                        Home
                    </a>
                    {{-- <a href="#" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.8" cy="10.8" r="7.2" /><path d="m16 16 5 5M8.2 10.8h5.2M10.8 8.2v5.2" /></svg>
                        Explore
                    </a> --}}
                    <a href="#" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" /></svg>
                        Notifications
                    </a>
                    {{-- <a href="#" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5.5h16v12H8l-4 3v-15Z" /><path d="M8 10h8M8 14h5" /></svg>
                        Messages
                    </a>
                    <a href="#" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 4h12v17l-6-4-6 4V4Z" /></svg>
                        Bookmarks
                    </a>
                    <a href="#" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8" cy="8" r="3" /><circle cx="17" cy="9" r="2.5" /><path d="M2.5 20v-1.5a5.5 5.5 0 0 1 11 0V20ZM14 15a4.5 4.5 0 0 1 7.5 3.3V20h-6" /></svg>
                        Communities
                    </a>
                    <a href="#" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 2 2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2Z" /></svg>
                        Premium
                    </a> --}}
                    <a href="#profile" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" /></svg>
                        Profile
                    </a>
                    {{-- <button type="button" class="flex w-full items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="5" cy="12" r="1" /><circle cx="12" cy="12" r="1" /><circle cx="19" cy="12" r="1" /></svg>
                        More
                    </button> --}}
                </nav>

                <button type="button" data-action="open-post" class="mt-5 rounded-full bg-sky-500 px-6 py-3.5 text-lg font-bold text-white shadow-sm transition hover:bg-sky-600 focus:outline-none focus:ring-4 focus:ring-sky-200">Post</button>

                <div id="profile" class="mt-auto flex items-center gap-3 rounded-full p-3 hover:bg-slate-100">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">AM</div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold">Alex Morgan</p>
                        <p class="truncate text-sm text-slate-500">@alexmorgan</p>
                    </div>
                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-200 hover:text-slate-950">Log out</button>
                    </form>
                </div>
            </aside>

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

            <aside class="hidden px-6 py-4 xl:block">
                <label class="relative block">
                    <span class="sr-only">Search</span>
                    <svg class="absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.8" cy="10.8" r="7.2" /><path d="m16 16 5 5" /></svg>
                    <input type="search" placeholder="Search" class="w-full rounded-full bg-slate-100 py-3 pl-12 pr-4 text-sm outline-none focus:bg-white focus:ring-1 focus:ring-sky-500">
                </label>
                {{-- <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                    <h2 class="px-4 py-3 text-xl font-extrabold">What’s happening</h2>
                    <a href="#" class="block px-4 py-3 transition hover:bg-slate-50"><p class="text-xs text-slate-500">Technology · Trending</p><p class="mt-1 font-bold">#BuildInPublic</p><p class="mt-1 text-xs text-slate-500">2,481 posts</p></a>
                    <a href="#" class="block px-4 py-3 transition hover:bg-slate-50"><p class="text-xs text-slate-500">Design · Trending</p><p class="mt-1 font-bold">Creative process</p><p class="mt-1 text-xs text-slate-500">1,203 posts</p></a>
                    <a href="#" class="block px-4 py-3 transition hover:bg-slate-50"><p class="text-xs text-slate-500">Trending</p><p class="mt-1 font-bold">Weekend plans</p><p class="mt-1 text-xs text-slate-500">938 posts</p></a>
                    <a href="#" class="block px-4 py-3 text-sm text-sky-600 transition hover:bg-slate-50">Show more</a>
                </section>
                <section class="mt-4 overflow-hidden rounded-2xl border border-slate-200">
                    <h2 class="px-4 py-3 text-xl font-extrabold">Who to follow</h2>
                    <div class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50"><div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-800">RP</div><div class="min-w-0 flex-1"><p class="truncate text-sm font-bold">Riley Park</p><p class="truncate text-sm text-slate-500">@rileycreates</p></div><button type="button" class="rounded-full bg-slate-950 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800">Follow</button></div>
                    <div class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50"><div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-violet-100 text-sm font-bold text-violet-800">DK</div><div class="min-w-0 flex-1"><p class="truncate text-sm font-bold">Devon Kim</p><p class="truncate text-sm text-slate-500">@devonbuilds</p></div><button type="button" class="rounded-full bg-slate-950 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800">Follow</button></div>
                    <a href="#" class="block px-4 py-3 text-sm text-sky-600 transition hover:bg-slate-50">Show more</a>
                </section> --}}
                <p class="px-2 py-4 text-xs leading-5 text-slate-500">Terms of Service · Privacy Policy · Cookie Policy<br>© 2026 Tweeter</p>
            </aside>
        </div>

        <div id="post-modal" class="fixed inset-0 z-50 hidden items-start justify-center overflow-y-auto bg-slate-950/45 px-4 py-12" aria-hidden="true">
            <section role="dialog" aria-modal="true" aria-labelledby="post-modal-title" class="my-auto w-full max-w-xl rounded-2xl bg-white p-5 shadow-2xl sm:p-7">
                <div class="mb-5 flex items-center justify-between"><button type="button" data-action="close-modal" class="rounded-full p-2 text-xl leading-none hover:bg-slate-100" aria-label="Close dialog">×</button><span class="text-sm text-slate-500">Draft</span></div>
                <form id="post-form" class="space-y-4">
                    <input id="post-id" type="hidden">
                    <h2 id="post-modal-title" class="sr-only">Create a post</h2>
                    <div class="flex gap-3">
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">AM</div>
                        <div class="min-w-0 flex-1">
                            <textarea id="post-text" rows="5" maxlength="280" placeholder="What is happening?!" class="w-full resize-y border-0 p-0 text-xl leading-7 outline-none placeholder:text-slate-400 focus:ring-0"></textarea>
                            <div id="post-preview-wrap" class="relative mt-3 hidden overflow-hidden rounded-2xl border border-slate-200">
                                <img id="post-preview" alt="Selected image preview" class="max-h-96 w-full object-cover">
                                <button type="button" data-action="remove-image" class="absolute right-2 top-2 rounded-full bg-slate-950/75 px-3 py-1 text-sm font-semibold text-white hover:bg-slate-950">Remove image</button>
                            </div>
                        </div>
                    </div>
                    <p id="post-error" class="hidden text-sm text-red-600" role="alert"></p>
                    <div class="flex items-center justify-between border-t border-slate-200 pt-4">
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-full px-3 py-2 text-sm font-semibold text-sky-600 hover:bg-sky-50">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="8.5" cy="9" r="1.5" /><path d="m21 15-5-5L5 20" /></svg>
                            Add image
                            <input id="post-image" type="file" accept="image/*" class="sr-only">
                        </label>
                        <div class="flex items-center gap-3">
                            <span id="post-char-count" class="text-xs text-slate-500">0 / 280</span>
                            <button id="post-submit" type="submit" class="rounded-full bg-sky-500 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-sky-600 disabled:cursor-not-allowed disabled:opacity-50">Post</button>
                        </div>
                    </div>
                </form>
            </section>
        </div>

        <div id="reply-modal" class="fixed inset-0 z-50 hidden items-start justify-center overflow-y-auto bg-slate-950/45 px-4 py-12" aria-hidden="true">
            <section role="dialog" aria-modal="true" aria-labelledby="reply-modal-title" class="my-auto w-full max-w-xl rounded-2xl bg-white p-5 shadow-2xl sm:p-7">
                <div class="mb-5 flex items-center justify-between"><button type="button" data-action="close-modal" class="rounded-full p-2 text-xl leading-none hover:bg-slate-100" aria-label="Close dialog">×</button><span class="text-sm text-slate-500">Reply</span></div>
                <div id="reply-context" class="mb-5 border-b border-slate-200 pb-4 text-sm text-slate-600"></div>
                <h2 id="reply-modal-title" class="sr-only">Write a reply</h2>
                <form id="reply-form" class="space-y-4">
                    <textarea id="reply-text" rows="4" maxlength="280" required placeholder="Post your reply" class="w-full resize-y border-0 p-0 text-lg leading-7 outline-none placeholder:text-slate-400 focus:ring-0"></textarea>
                    <div class="flex justify-end"><button type="submit" class="rounded-full bg-sky-500 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-sky-600">Reply</button></div>
                </form>
            </section>
        </div>

        <template id="post-template">
            <article data-post class="relative border-b border-slate-200 px-4 py-4 transition hover:bg-slate-50/60">
                <div class="flex gap-3"><div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">AM</div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <p class="truncate text-sm"><span data-author class="font-bold">Alex Morgan</span> <span class="text-slate-500">@alexmorgan</span> <span class="text-slate-400">·</span> <time class="text-slate-500">Just now</time></p>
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
                        <p data-post-text class="mt-1 whitespace-pre-wrap text-[15px] leading-6"></p>
                        <div data-image-wrap class="mt-3 hidden overflow-hidden rounded-2xl border border-slate-200"><img data-post-image alt="Image attached to post" class="max-h-[440px] w-full object-cover" loading="lazy"></div>
                        <div data-replies class="mt-2 space-y-3"></div>
                        <div class="mt-3 flex max-w-md items-center justify-between text-slate-500">
                            <button type="button" data-action="reply" class="group inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-sky-600" aria-label="Reply"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l-2 2v-9.5A7.5 7.5 0 0 1 10.5 4H12a8 8 0 0 1 8 7.5Z" /></svg><span data-reply-count>0</span></button>
                            <button type="button" data-action="like" class="group inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-pink-600" aria-label="Like post" aria-pressed="false"><svg data-like-icon class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.2a4.8 4.8 0 0 1 8.8 2.6Z" /></svg><span data-like-label>Like</span><span data-like-count>0</span></button>
                            <span class="rounded-full p-2" aria-label="Share post"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 16V3m0 0L7 8m5-5 5 5M5 13v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6" /></svg></span>
                        </div>
                    </div>
                </div>
            </article>
        </template>
        <template id="reply-template">
            <div class="flex gap-2 border-l-2 border-slate-200 pl-3"><div class="flex size-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700" aria-hidden="true">AM</div><p class="min-w-0 text-sm leading-5"><span class="font-bold">Alex Morgan</span> <span class="text-slate-500">@alexmorgan</span> <span data-reply-content></span></p></div>
        </template>

        <script>
            const feed = document.getElementById('feed');
            const postModal = document.getElementById('post-modal');
            const replyModal = document.getElementById('reply-modal');
            const postForm = document.getElementById('post-form');
            const postText = document.getElementById('post-text');
            const postId = document.getElementById('post-id');
            const postImage = document.getElementById('post-image');
            const postPreview = document.getElementById('post-preview');
            const postPreviewWrap = document.getElementById('post-preview-wrap');
            const postSubmit = document.getElementById('post-submit');
            const postCharCount = document.getElementById('post-char-count');
            const postError = document.getElementById('post-error');
            const replyForm = document.getElementById('reply-form');
            const replyText = document.getElementById('reply-text');
            let replyTarget = null;
            let selectedImage = '';

            function showModal(modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
            }

            function hideModal(modal) {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
            }

            function closeMenus() {
                document.querySelectorAll('[data-menu]').forEach((menu) => menu.classList.add('hidden'));
                document.querySelectorAll('[data-action="options"]').forEach((button) => button.setAttribute('aria-expanded', 'false'));
            }

            function setPostImage(post, src) {
                const wrapper = post.querySelector('[data-image-wrap]');
                const image = post.querySelector('[data-post-image]');
                wrapper.classList.toggle('hidden', !src);
                if (src) image.src = src;
                else image.removeAttribute('src');
            }

            function updateLikeButton(post) {
                const liked = post.dataset.liked === 'true';
                const button = post.querySelector('[data-action="like"]');
                button.setAttribute('aria-pressed', String(liked));
                button.setAttribute('aria-label', liked ? 'Unlike post' : 'Like post');
                post.querySelector('[data-like-label]').textContent = liked ? 'Unlike' : 'Like';
                post.querySelector('[data-like-count]').textContent = post.dataset.likes;
                button.classList.toggle('text-pink-600', liked);
                button.classList.toggle('hover:text-pink-700', liked);
                post.querySelector('[data-like-icon]').classList.toggle('fill-current', liked);
            }

            function resetPostForm() {
                postForm.reset();
                postId.value = '';
                selectedImage = '';
                postPreview.removeAttribute('src');
                postPreviewWrap.classList.add('hidden');
                postError.classList.add('hidden');
                postCharCount.textContent = '0 / 280';
                postSubmit.textContent = 'Post';
                postSubmit.disabled = false;
                document.getElementById('post-modal-title').textContent = 'Create a post';
            }

            function openPostModal(post = null) {
                resetPostForm();
                if (post) {
                    postId.value = post.dataset.postId;
                    postText.value = post.querySelector('[data-post-text]').textContent;
                    selectedImage = post.querySelector('[data-post-image]').getAttribute('src') || '';
                    if (selectedImage) {
                        postPreview.src = selectedImage;
                        postPreviewWrap.classList.remove('hidden');
                    }
                    postSubmit.textContent = 'Save';
                    document.getElementById('post-modal-title').textContent = 'Edit your post';
                }
                postCharCount.textContent = `${postText.value.length} / 280`;
                postSubmit.disabled = !postText.value.trim() && !selectedImage;
                showModal(postModal);
                postText.focus();
            }

            document.addEventListener('click', (event) => {
                const actionButton = event.target.closest('[data-action]');
                if (!actionButton) {
                    if (!event.target.closest('[data-menu]')) closeMenus();
                    if (event.target === postModal) hideModal(postModal);
                    if (event.target === replyModal) hideModal(replyModal);
                    return;
                }

                const action = actionButton.dataset.action;
                const post = actionButton.closest('[data-post]');
                if (action === 'open-post') {
                    openPostModal();
                } else if (action === 'close-modal') {
                    hideModal(actionButton.closest('#post-modal, #reply-modal'));
                } else if (action === 'remove-image') {
                    selectedImage = '';
                    postImage.value = '';
                    postPreview.removeAttribute('src');
                    postPreviewWrap.classList.add('hidden');
                    postSubmit.disabled = !postText.value.trim();
                } else if (action === 'options') {
                    const menu = post.querySelector('[data-menu]');
                    const opening = menu.classList.contains('hidden');
                    closeMenus();
                    menu.classList.toggle('hidden', !opening);
                    actionButton.setAttribute('aria-expanded', String(opening));
                } else if (action === 'edit') {
                    closeMenus();
                    openPostModal(post);
                } else if (action === 'reply') {
                    replyTarget = post;
                    document.getElementById('reply-context').textContent = `Replying to ${post.dataset.authorName}: “${post.querySelector('[data-post-text]').textContent}”`;
                    replyForm.reset();
                    showModal(replyModal);
                    replyText.focus();
                } else if (action === 'like') {
                    const liked = post.dataset.liked === 'true';
                    post.dataset.liked = String(!liked);
                    post.dataset.likes = String(Number(post.dataset.likes) + (liked ? -1 : 1));
                    updateLikeButton(post);
                } else if (action === 'follow') {
                    const following = post.dataset.following !== 'true';
                    post.dataset.following = String(following);
                    actionButton.textContent = `${following ? 'Unfollow' : 'Follow'} ${post.dataset.authorHandle}`;
                    closeMenus();
                } else if (action === 'hide' || action === 'delete') {
                    post.remove();
                }
            });

            postText.addEventListener('input', () => {
                postCharCount.textContent = `${postText.value.length} / 280`;
                postSubmit.disabled = !postText.value.trim() && !selectedImage;
                postError.classList.add('hidden');
            });

            postImage.addEventListener('change', () => {
                const file = postImage.files[0];
                if (!file) return;
                if (!file.type.startsWith('image/')) {
                    postError.textContent = 'Choose an image file.';
                    postError.classList.remove('hidden');
                    postImage.value = '';
                    return;
                }
                selectedImage = URL.createObjectURL(file);
                postPreview.src = selectedImage;
                postPreviewWrap.classList.remove('hidden');
                postSubmit.disabled = false;
                postError.classList.add('hidden');
            });

            postForm.addEventListener('submit', (event) => {
                event.preventDefault();
                const content = postText.value.trim();
                if (!content && !selectedImage) {
                    postError.textContent = 'Write something or add an image before posting.';
                    postError.classList.remove('hidden');
                    return;
                }

                const existing = postId.value
                    ? feed.querySelector(`[data-post-id="${CSS.escape(postId.value)}"]`)
                    : null;

                if (existing) {
                    existing.querySelector('[data-post-text]').textContent = content;
                    setPostImage(existing, selectedImage);
                } else {
                    const post = document.getElementById('post-template').content.firstElementChild.cloneNode(true);
                    post.dataset.postId = `post-${Date.now()}`;
                    post.dataset.own = 'true';
                    post.dataset.authorName = 'Alex Morgan';
                    post.dataset.authorHandle = '@alexmorgan';
                    post.dataset.following = 'false';
                    post.dataset.liked = 'false';
                    post.dataset.likes = '0';
                    post.querySelector('[data-post-text]').textContent = content;
                    post.querySelector('[data-menu] [data-action="follow"]').textContent = 'Follow @alexmorgan';
                    setPostImage(post, selectedImage);
                    feed.prepend(post);
                }

                hideModal(postModal);
                resetPostForm();
            });

            replyForm.addEventListener('submit', (event) => {
                event.preventDefault();
                const content = replyText.value.trim();
                if (!content || !replyTarget) return;
                const reply = document.getElementById('reply-template').content.firstElementChild.cloneNode(true);
                reply.querySelector('[data-reply-content]').textContent = ` ${content}`;
                replyTarget.querySelector('[data-replies]').append(reply);
                const count = replyTarget.querySelector('[data-reply-count]');
                count.textContent = String(Number(count.textContent) + 1);
                hideModal(replyModal);
                replyForm.reset();
                replyTarget = null;
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    hideModal(postModal);
                    hideModal(replyModal);
                    closeMenus();
                }
            });
        </script>
    </body>
</html>