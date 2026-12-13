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
                    <a href="/profile/{{ auth()->user()->user_id }}" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" /></svg>
                        Profile
                    </a>
                    {{-- <button type="button" class="flex w-full items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="5" cy="12" r="1" /><circle cx="12" cy="12" r="1" /><circle cx="19" cy="12" r="1" /></svg>
                        More
                    </button> --}}
                </nav>

                <button type="button" data-action="open-post" class="mt-5 rounded-full bg-sky-500 px-6 py-3.5 text-lg font-bold text-white shadow-sm transition hover:bg-sky-600 focus:outline-none focus:ring-4 focus:ring-sky-200">Post</button>

                <div id="profile" class="mt-auto flex items-center gap-2 p-2 hover:bg-slate-100">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">AM</div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold" id="tweet_fullname">{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}</p>
                        <p class="truncate text-sm text-slate-500" id="tweet_email">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-200 hover:text-slate-950">Log out</button>
                    </form>
                </div>
            </aside>


        {{-- Post modal --}}
        <div id="post-modal" class="fixed inset-0 z-50 hidden items-start justify-center overflow-y-auto bg-slate-950/45 px-4 py-12" aria-hidden="true">
            <section role="dialog" aria-modal="true" aria-labelledby="post-modal-title" class="my-auto w-full max-w-xl rounded-2xl bg-white p-5 shadow-2xl sm:p-7">
                <div class="mb-5 flex items-center justify-between"><button type="button" data-action="close-modal" class="rounded-full p-2 text-xl leading-none hover:bg-slate-100" aria-label="Close dialog">×</button><span class="text-sm text-slate-500">Draft</span></div>
                <form id="post-form" class="space-y-4" enctype="multipart/form-data">
                    <input id="post-id" type="hidden">
                    <h2 id="post-modal-title" class="sr-only">Create a post</h2>
                    <div class="flex gap-3">
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">AM</div>
                        <div class="min-w-0 flex-1">
                            <textarea id="post_text" name="post_text" rows="5" maxlength="280" placeholder="What is happening?!" class="w-full resize-y border-0 p-0 text-xl leading-7 outline-none placeholder:text-slate-400 focus:ring-0"></textarea>
                            <div id="post-preview-wrap" class="relative mt-3 hidden overflow-hidden rounded-2xl border border-slate-200">
                                <img id="post_preview" name="post_preview" alt="Selected image preview" class="max-h-96 w-full object-cover">
                                <button type="button" data-action="remove-image" class="absolute right-2 top-2 rounded-full bg-slate-950/75 px-3 py-1 text-sm font-semibold text-white hover:bg-slate-950">Remove image</button>
                                <input type="hidden" id="remove_image" name="remove_image" value="0">
                            </div>
                        </div>
                    </div>
                    <p id="post-error" class="hidden text-sm text-red-600" role="alert"></p>
                    <div class="flex items-center justify-between border-t border-slate-200 pt-4">
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-full px-3 py-2 text-sm font-semibold text-sky-600 hover:bg-sky-50">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="8.5" cy="9" r="1.5" /><path d="m21 15-5-5L5 20" /></svg>
                            Add image
                            <input id="post_image" name="post_image" type="file" accept="image/*" class="sr-only">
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

        <template id="post-template" data-post-id>
            <article data-post class="relative border-b border-slate-200 px-4 py-4 transition hover:bg-slate-50/60">
                <div class="flex gap-3"><div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">AM</div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <p class="truncate text-sm"><span data-author class="font-bold">Alex Morgan</span> <span class="text-slate-500">@alexmorgan</span> <span class="text-slate-400">·</span> <time data-post-posted class="text-slate-500">Just now</time></p>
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