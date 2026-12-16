 {{-- TEMPLATE FOR EACH POST --}}
        <template id="post-template" data-post-id>
            <article data-post class="relative border-b border-slate-200 px-4 py-4 transition hover:bg-slate-50/60">
                <div class="flex gap-3"><div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">
                    <img 
                        data-post-userimage="" 
                        alt="Image attached to post" 
                        class="max-h-110 max-w-full w-auto object-contain rounded-lg" 
                        loading="lazy" 
                        src="/images/defaultuser.jpg"
                    >
                </div>
                <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <a data-post-user href="">
                                <p class="truncate text-sm"><span data-author class="font-bold">Alex Morgan</span> <span class="text-slate-500">@alexmorgan</span> <span class="text-slate-400">·</span> <time data-post-posted class="text-slate-500">Just now</time></p>
                            </a>
                            <div class="relative">
                                <button type="button" data-action="options" class="rounded-full p-2 text-slate-500 hover:bg-sky-100 hover:text-sky-600" aria-label="Post options" aria-expanded="false"><svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.8" /><circle cx="12" cy="12" r="1.8" /><circle cx="19" cy="12" r="1.8" /></svg></button>
                                <div data-menu class="absolute right-0 top-10 z-10 hidden w-52 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl">
                                    <button type="button" data-action="edit" class="w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Edit post</button>
                                    <button type="button" data-action="follow" class="w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Follow @alexmorgan</button>
                                    <button type="button" data-action="hide" class="w-full px-4 py-3 text-left text-sm hover:bg-slate-50">Hide post</button>
                                    
                                    <button id="delete-button" type="button" data-action="delete" class="w-full px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50">Delete post</button>
                                
                                </div>
                            </div>
                        </div>
                        <p data-post-text class="mt-1 whitespace-pre-wrap text-[15px] leading-6"></p>
                        <div data-image-wrap class="mt-3 hidden overflow-hidden rounded-2xl border border-slate-200"><img data-post-image alt="Image attached to post" class="max-h-110 w-full object-cover" loading="lazy"></div>
                        <div data-replies class="mt-2 space-y-3"></div>
                        <div class="mt-3 flex max-w-md items-center justify-between text-slate-500">
                            <button type="button" data-post-comment-id data-action="reply" class="group inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-sky-600" aria-label="Reply"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l-2 2v-9.5A7.5 7.5 0 0 1 10.5 4H12a8 8 0 0 1 8 7.5Z" /></svg><span data-reply-count>0</span></button>
                            <button type="button" data-action="like" class="group inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-pink-600" aria-label="Like post" aria-pressed="false"><svg data-like-icon class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.2a4.8 4.8 0 0 1 8.8 2.6Z" /></svg><span data-like-label>Like</span><span data-like-count>0</span></button>
                            <span class="rounded-full p-2" aria-label="Share post"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 16V3m0 0L7 8m5-5 5 5M5 13v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6" /></svg></span>
                        </div>
                    </div>
                </div>
            </article>
        </template>