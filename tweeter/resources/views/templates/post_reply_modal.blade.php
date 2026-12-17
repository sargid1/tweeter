

        <div id="reply-modal" class="fixed inset-0 z-50 hidden items-start justify-center overflow-y-auto bg-slate-950/45 px-4 py-12" aria-hidden="true">
            <section role="dialog" aria-modal="true" aria-labelledby="reply-modal-title" class="my-auto w-full max-w-xl rounded-2xl bg-white p-5 shadow-2xl sm:p-7">
                <div class="mb-5 flex items-center justify-between"><button type="button" data-action="close-modal" class="rounded-full p-2 text-xl leading-none hover:bg-slate-100" aria-label="Close dialog">×</button><span class="text-sm text-slate-500">Reply</span></div>
                <div id="reply-context" class="mb-5 border-b border-slate-200 pb-4 text-sm text-slate-600"></div>
                <h2 id="reply-modal-title" class="sr-only">Write a reply</h2>
                <form id="reply-form" class="space-y-4">
                    <textarea id="reply-text" name="comment_text" rows="4" maxlength="255" required placeholder="Post your reply" class="w-full resize-y border-0 p-0 text-lg leading-7 outline-none placeholder:text-slate-400 focus:ring-0"></textarea>
                    <p data-reply-error class="hidden text-sm text-red-600" role="alert"></p>
                    <input type="hidden" id="reply-post-id" name="post_id">
                    <div class="flex justify-end"><button type="submit" class="rounded-full bg-sky-500 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-sky-600">Reply</button></div>
                </form>
            </section>
        </div>