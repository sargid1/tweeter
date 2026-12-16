<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Post · {{ config('app.name', 'Tweeter') }}</title>

        @fonts
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="bg-white/85 text-slate-950 antialiased">
        <div class="mx-auto min-h-screen max-w-7xl lg:grid lg:grid-cols-[260px_minmax(0,600px)] xl:grid-cols-[260px_minmax(0,600px)_320px]">
            @include('templates.dashboardleftsidebar')

            <main class="min-h-screen min-w-0 border-slate-200 lg:border-x">
                <header class="sticky top-0 z-20 flex items-center gap-8 border-b border-slate-200 bg-white/85 px-4 py-3 backdrop-blur-md">
                    <a href="{{ url('/dashboard') }}" class="flex size-9 items-center justify-center rounded-full hover:bg-slate-100" aria-label="Back to dashboard">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 18-6-6 6-6M9 12h12" /></svg>
                    </a>
                    <h1 class="text-xl font-bold">Post</h1>
                </header>

                <article class="border-b border-slate-200 px-4 py-5" aria-labelledby="post-author">
                    <div class="flex items-start gap-3">
                        <img src="/images/defaultuser.jpg" alt="" class="size-11 shrink-0 rounded-full object-cover">
                        <div class="min-w-0 flex-1">
                            <p id="post-author" class="font-bold">Alex Morgan <span class="font-normal text-slate-500">@alexmorgan</span></p>
                            <p class="mt-1 whitespace-pre-wrap text-[15px] leading-6">Spent the afternoon exploring the city and found a little bookshop tucked away on a side street. A good reminder to take the scenic route every once in a while.</p>
                            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" alt="Bookshelves inside a cozy bookshop" class="mt-3 max-h-96 w-full rounded-2xl border border-slate-200 object-cover" loading="lazy">
                            <time class="mt-3 block text-sm text-slate-500" datetime="2026-12-16T14:30:00">2:30 PM · Dec 16, 2026</time>

                            <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 border-y border-slate-200 py-3 text-sm text-slate-500">
                                <span><strong class="text-slate-950">12</strong> Likes</span>
                                <span><strong class="text-slate-950">3</strong> Replies</span>
                            </div>
                            <div class="flex max-w-sm items-center justify-between pt-2 text-slate-500">
                                <button type="button" class="inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-sky-600" aria-label="Reply to post">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l-2 2v-9.5A7.5 7.5 0 0 1 10.5 4H12a8 8 0 0 1 8 7.5Z" /></svg>
                                    Reply
                                </button>
                                <button type="button" class="inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-pink-600" aria-label="Like post">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.2a4.8 4.8 0 0 1 8.8 2.6Z" /></svg>
                                    Like
                                </button>
                                <button type="button" class="rounded-full p-2 hover:text-sky-600" aria-label="Share post">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 16V3m0 0L7 8m5-5 5 5M5 13v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <form class="border-b border-slate-200 px-4 py-4" aria-label="Write a reply">
                    <div class="flex gap-3">
                        <img src="/images/defaultuser.jpg" alt="" class="size-11 shrink-0 rounded-full object-cover">
                        <div class="min-w-0 flex-1">
                            <label for="reply-text" class="sr-only">Write a reply</label>
                            <textarea id="reply-text" rows="2" placeholder="Post your reply" class="w-full resize-none bg-transparent py-2 text-lg outline-none placeholder:text-slate-400"></textarea>
                            <div class="mt-2 flex justify-end">
                                <button type="button" class="rounded-full bg-sky-500 px-5 py-2 text-sm font-bold text-white hover:bg-sky-600">Reply</button>
                            </div>
                        </div>
                    </div>
                </form>

                <section aria-labelledby="replies-heading">
                    <h2 id="replies-heading" class="border-b border-slate-200 px-4 py-4 text-lg font-bold">Replies</h2>

                    <article class="border-b border-slate-200 px-4 py-4">
                        <div class="flex items-start gap-3">
                            <img src="/images/defaultuser.jpg" alt="" class="size-10 shrink-0 rounded-full object-cover">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-3">
                                    <p class="text-sm font-bold">Alex Morgan <span class="font-normal text-slate-500">@alexmorgan · 10m</span></p>
                                    <div class="flex shrink-0 gap-3">
                                        <button type="button" class="text-sm text-slate-500 hover:text-sky-600" aria-label="Edit your reply">Edit</button>
                                        <button type="button" class="text-sm text-slate-500 hover:text-red-600" aria-label="Delete your reply">Delete</button>
                                    </div>
                                </div>
                                <p class="mt-1 whitespace-pre-wrap text-[15px] leading-6">I almost walked right past it. Definitely going back to see what else they have!</p>
                                <time class="mt-2 block text-xs text-slate-500" datetime="2026-12-16T15:02:00">3:02 PM · Dec 16, 2026</time>
                            </div>
                        </div>
                    </article>

                    <article class="border-b border-slate-200 px-4 py-4">
                        <div class="flex items-start gap-3">
                            <img src="/images/defaultuser.jpg" alt="" class="size-10 shrink-0 rounded-full object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold">Riley Park <span class="font-normal text-slate-500">@rileycreates · 18m</span></p>
                                <p class="mt-1 whitespace-pre-wrap text-[15px] leading-6">That sounds lovely! What was the name of the bookshop?</p>
                                <time class="mt-2 block text-xs text-slate-500" datetime="2026-12-16T14:54:00">2:54 PM · Dec 16, 2026</time>
                            </div>
                        </div>
                    </article>

                    <article class="border-b border-slate-200 px-4 py-4">
                        <div class="flex items-start gap-3">
                            <img src="/images/defaultuser.jpg" alt="" class="size-10 shrink-0 rounded-full object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold">Devon Kim <span class="font-normal text-slate-500">@devonbuilds · 25m</span></p>
                                <p class="mt-1 whitespace-pre-wrap text-[15px] leading-6">The little places you discover by wandering are always the best ones.</p>
                                <time class="mt-2 block text-xs text-slate-500" datetime="2026-12-16T14:47:00">2:47 PM · Dec 16, 2026</time>
                            </div>
                        </div>
                    </article>
                </section>
            </main>

            @include('templates.dashboardrightsidebar')
        </div>
    </body>
</html>
