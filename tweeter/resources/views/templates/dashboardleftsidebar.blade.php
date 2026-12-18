            <aside class="sticky top-0 hidden h-screen flex-col px-4 py-4 lg:flex">
                <a href="{{ url('/dashboard') }}" class="mb-5 inline-flex size-12 items-center justify-center rounded-full transition hover:bg-slate-100" aria-label="Tweeter home">
                    <svg class="size-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 5.9a8.2 8.2 0 0 1-2.4.7 4.2 4.2 0 0 0 1.8-2.3 8.3 8.3 0 0 1-2.7 1 4.1 4.1 0 0 0-7 3.7 11.7 11.7 0 0 1-8.5-4.3 4.1 4.1 0 0 0 1.3 5.5 4.1 4.1 0 0 1-1.9-.5v.1a4.1 4.1 0 0 0 3.3 4 4.2 4.2 0 0 1-1.9.1 4.1 4.1 0 0 0 3.8 2.9A8.3 8.3 0 0 1 2 18.5a11.7 11.7 0 0 0 17.9-9.9v-.5A8.4 8.4 0 0 0 22 5.9Z" /></svg>
                </a>

                <nav aria-label="Main navigation" class="space-y-1">
                    <a href="{{ url('/dashboard') }}" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl font-bold transition hover:bg-slate-100" aria-current="page">
                        <svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="m22 5.8-7.1 16.4c-.5 1.1-1.9 1.1-2.4 0L9.2 16l-6.3-3.3c-1.1-.6-1.1-2 0-2.5L19.3 3c1.7-.7 3.4 1.1 2.7 2.8ZM9.8 14.2l2.2 4.5 5.6-12.8-7.8 8.3Z" />
                            </svg>
                        Home
                    </a>
                    {{-- <a href="#" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.8" cy="10.8" r="7.2" /><path d="m16 16 5 5M8.2 10.8h5.2M10.8 8.2v5.2" /></svg>
                        Explore
                    </a> --}}
                    {{-- <a href="#" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" /></svg>
                        Notifications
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
                
                
                @if (empty($user->user_id))
                    <button type="button" data-action="open-post" class="mt-5 rounded-full bg-sky-500 px-6 py-3.5 text-lg font-bold text-white shadow-sm transition hover:bg-sky-600 focus:outline-none focus:ring-4 focus:ring-sky-200">Post</button>
                @elseif (auth()->id() === $user->user_id)
                    <button type="button" data-action="open-post" class="mt-5 rounded-full bg-sky-500 px-6 py-3.5 text-lg font-bold text-white shadow-sm transition hover:bg-sky-600 focus:outline-none focus:ring-4 focus:ring-sky-200">Post</button>
                @endif
                
                <div id="profile" class="mt-auto flex items-center gap-2 p-2 hover:bg-slate-100">
                    <a href="/profile/{{auth()->id()}}">
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">
                            
                            @if (filled(auth()->user()->profile) && Str::contains(auth()->user()->profile, 'users/'))
                                <img 
                                    data-post-image="" 
                                    alt="Image attached to post" 
                                    class="max-h-110 rounded-full object-cover" 
                                    loading="lazy" 
                                    src="{{ auth()->user()->profile_url }}"
                                >
                            @elseif (filled(auth()->user()->profile_url))
                                <img 
                                    data-post-image="" 
                                    alt="Image attached to post" 
                                    class="max-h-110 rounded-full object-cover" 
                                    loading="lazy" 
                                    src="{{ auth()->user()->profile_url }}"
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
                    </a>
                        <div class="min-w-0 flex-1">
                            <a href="/profile/{{auth()->id()}}">
                                <p class="truncate text-sm font-bold" id="tweet_fullname">{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}</p>
                                <p class="truncate text-sm text-slate-500" id="tweet_email">{{ auth()->user()->email }}</p>
                            </a>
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
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">
                            
                            @if (filled(auth()->user()->profile_url) && Str::contains(auth()->user()->profile_url, 'users/'))
                                <img 
                                    data-post-userimage="" 
                                    alt="Image attached to post" 
                                    class="max-h-110 max-w-full w-auto object-contain rounded-lg" 
                                    loading="lazy" 
                                    src="{{ auth()->user()->profile_url }}"
                                >
                            @elseif (filled(auth()->user()->profile_url))
                                <img 
                                    data-post-userimage="" 
                                    alt="Image attached to post" 
                                    class="max-h-110 max-w-full w-auto object-contain rounded-lg" 
                                    loading="lazy" 
                                    src="{{ auth()->user()->profile_url }}"
                                >
                            @else
                                <img 
                                    data-post-userimage="" 
                                    alt="Image attached to post" 
                                    class="max-h-110 max-w-full w-auto object-contain rounded-lg" 
                                    loading="lazy" 
                                    src="/images/defaultuser.jpg"
                                >
                            @endif
                        </div>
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

        @include('templates.post_reply_modal')
        @include('templates.post_template')
        
        <template id="reply-template">
            <div class="flex gap-2 border-l-2 border-slate-200 pl-3"><div class="flex size-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700" aria-hidden="true">
                <img 
                    data-replypost-userimage="" 
                    alt="Image attached to post" 
                    class="max-h-110 max-w-full w-auto object-contain rounded-lg" 
                    loading="lazy" 
                    src="/images/defaultuser.jpg"
                >
            </div><p class="min-w-0 textdata-replypost-user-sm leading-5">
            <span class="font-bold" data-replypost-user>Alex Morgan</span> <span data-replypost-email class="text-slate-500">
                @alexmorgan
                </span> <span data-replypost-content></span></p></div>
        </template>