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

                <article class="border-b border-slate-200 px-4 py-5" aria-labelledby="post-author" data-post data-post-id="{{ $post_details->post_id }}" data-author-name="{{ $post_details->user->firstname . ' ' . $post_details->user->lastname }}" data-liked="{{ $post_details->is_liked ? 'true' : 'false' }}" data-likes="{{ $post_details->likes_count }}">
                    <div class="flex items-start gap-3">
                        @if (filled($post_details->user->profile))
                        <img 
                            src="/storage/{{ $post_details->user->profile }}" 
                            alt="" 
                            class="size-11 shrink-0 rounded-full object-cover"
                        >
                        @else
                        <img 
                            src="/images/defaultuser.jpg" 
                            alt="" 
                            class="size-11 shrink-0 rounded-full object-cover"
                        >
                        @endif
                        <div class="min-w-0 flex-1">
                            <a data-post-user href="/profile/{{$post_details->user_id}}">
                                <p id="post-author" class="font-bold"> {{$post_details->user->firstname . ' ' . $post_details->user->lastname}}  
                                    <span class="font-normal text-slate-500">{{'@' . $post_details->user->email}}</span>
                                </p>
                            </a>
                            <p data-post-text class="mt-1 whitespace-pre-wrap text-[15px] leading-6">{{$post_details->post_text}}</p>
                            
                            @if (filled($post_details->post_image))
                            <img 
                                src="/storage/{{ $post_details->post_image }}?auto=format&amp;fit=crop&amp;w=1200&amp;q=80'"
                                alt="Bookshelves inside a cozy bookshop" 
                                class="mt-3 max-h-96 w-full rounded-2xl border border-slate-200 object-cover" 
                                loading="lazy"
                            >
                            @endif
                            <time class="mt-3 block text-sm text-slate-500" datetime="2026-12-16T14:30:00">{{ $post_details->created_at->format('g:i A · M j, Y') }}</time>

                            <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 border-y border-slate-200 py-3 text-sm text-slate-500">
                                <span><strong id="total-comments-count" class="text-slate-950">{{$post_details->total_comments}}</strong> Replies</span>
                                <span><strong data-post-like-count class="text-slate-950">{{$post_details->likes_count}}</strong> Likes</span>
                            </div>

                            <div id="action-{{$post_details->post_id}}" class="flex max-w-sm items-center justify-between pt-2 text-slate-500">
                                <button type="button" data-action="reply" data-post-comment-id="{{$post_details->post_id}}" class="inline-flex items-center gap-2 rounded-full p-2 text-sm hover:text-sky-600" aria-label="Reply to post">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l-2 2v-9.5A7.5 7.5 0 0 1 10.5 4H12a8 8 0 0 1 8 7.5Z" /></svg>
                                    Reply
                                </button>
                                <button type="button" data-action="like" class="inline-flex items-center gap-2 rounded-full p-2 text-sm {{ $post_details->is_liked ? 'text-pink-600 hover:text-pink-700' : 'hover:text-pink-600' }}" aria-label="{{ $post_details->is_liked ? 'Unlike post' : 'Like post' }}" aria-pressed="{{ $post_details->is_liked ? 'true' : 'false' }}">
                                    <svg data-like-icon class="size-5 {{ $post_details->is_liked ? 'fill-current' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.2a4.8 4.8 0 0 1 8.8 2.6Z" /></svg>
                                    <span data-like-label>{{ $post_details->is_liked ? 'Unlike' : 'Like' }}</span>
                                    <span data-like-count>{{ $post_details->likes_count }}</span>
                                </button>
                                <span class="rounded-full p-2 hover:text-sky-600" aria-label="Share post">
                                    
                                </span>
                            </div>
                        </div>
                    </div>
                </article>

                <form id="post-comment" class="border-b border-slate-200 px-4 py-4" aria-label="Write a reply">
                    <div class="flex gap-3">
                    
                        @if (filled(auth()->user()->profile))
                            <img 
                                src="/storage/{{ auth()->user()->profile }}" 
                                alt="" 
                                class="size-11 shrink-0 rounded-full object-cover"
                            >
                        @else
                            <img 
                                src="/images/defaultuser.jpg" 
                                alt="" 
                                class="size-11 shrink-0 rounded-full object-cover"
                            >
                        @endif
                        <div class="min-w-0 flex-1">
                            <label for="inline-reply-text" class="sr-only">Write a reply</label>
                            <textarea id="inline-reply-text" name="comment_text" rows="2" maxlength="255" placeholder="Post your reply" class="w-full resize-none bg-transparent py-2 text-lg outline-none placeholder:text-slate-400"></textarea>
                            <p data-reply-error class="hidden text-sm text-red-600" role="alert"></p>
                            <div class="mt-2 flex justify-end">
                                <button type="submit" class="rounded-full bg-sky-500 px-5 py-2 text-sm font-bold text-white hover:bg-sky-600">Reply</button>
                            </div>
                        </div>
                    </div>
                </form>

                <section aria-labelledby="replies-heading">
                    <h2 id="replies-heading" class="border-b border-slate-200 px-4 py-4 text-lg font-bold">Replies</h2>
                    @foreach ($post_details->comments as $comment)
                        <article class="border-b border-slate-200 px-4 py-4" data-comment-id="{{ $comment->comment_id }}">
                            <div class="flex items-start gap-3">
                                @if (filled($comment->user->profile))
                                    <img 
                                        src="/storage/{{ $comment->user->profile }}" 
                                        alt="" 
                                        class="size-10 shrink-0 rounded-full object-cover"
                                    >
                                @else
                                    <img 
                                        src="/images/defaultuser.jpg" 
                                        alt="" 
                                        class="size-10 shrink-0 rounded-full object-cover"
                                    >
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <a data-post-user href="/profile/{{$comment->user->user_id}}">
                                            <p class="text-sm font-bold">{{$comment->user->firstname . ' ' . $comment->user->lastname}}  
                                                <span class="font-normal text-slate-500">
                                                    {{'@' . $comment->user->email}} · {{$comment->time_ago}}
                                                </span>
                                            </p>
                                        </a>
                                        @if (auth()->id() === $comment->user_id)
                                            <div class="flex shrink-0 gap-3">
                                                <button type="button" data-edit-comment class="text-sm text-slate-500 hover:text-sky-600" aria-label="Edit your reply">Edit</button>
                                                <button type="button" data-delete-comment class="text-sm text-slate-500 hover:text-red-600" aria-label="Delete your reply">Delete</button>
                                            </div>
                                        @endif
                                    </div>
                                    <p data-comment-text class="mt-1 whitespace-pre-wrap text-[15px] leading-6">{{$comment->comment_text}}</p>
                                    <time class="mt-2 block text-xs text-slate-500" datetime="2026-12-16T15:02:00">{{ $comment->created_at->format('g:i A · M j, Y') }}</time>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>
            </main>

            @include('templates.dashboardrightsidebar')
        </div>
        
        @include('templates.post_reply_modal')

        <div id="edit-comment-modal" class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-950/45 px-4 py-8" aria-hidden="true">
            <section role="dialog" aria-modal="true" aria-labelledby="edit-comment-title" class="my-auto w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl sm:p-7">
                <div class="mb-5 flex items-center justify-between">
                    <h2 id="edit-comment-title" class="text-xl font-bold">Edit reply</h2>
                    <button type="button" data-close-comment-modal class="rounded-full p-2 text-xl leading-none hover:bg-slate-100" aria-label="Close dialog">×</button>
                </div>
                <form id="edit-comment-form" class="space-y-4">
                    <input type="hidden" name="comment_id" id="edit-comment-id">
                    <input type="hidden" name="post_id" value="{{ $post_details->post_id }}">
                    <label for="edit-comment-text" class="sr-only">Reply text</label>
                    <textarea id="edit-comment-text" name="comment_text" rows="4" maxlength="255" required class="w-full resize-y rounded-lg border border-slate-300 p-3 text-[15px] leading-6 outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10"></textarea>
                    <p id="edit-comment-error" class="hidden text-sm text-red-600" role="alert"></p>
                    <div class="flex justify-end gap-3">
                        <button type="button" data-close-comment-modal class="rounded-full px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                        <button type="submit" class="rounded-full bg-sky-500 px-5 py-2 text-sm font-bold text-white transition hover:bg-sky-600">Save</button>
                    </div>
                </form>
            </section>
        </div>
        

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="{{ asset('js/post_details.js') }}"></script>
    </body>
</html>
