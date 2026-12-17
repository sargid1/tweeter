document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const post = document.querySelector('[data-post]');
    const replyModal = document.getElementById('reply-modal');
    const replyForm = document.getElementById('reply-form');
    const replyPostId = document.getElementById('reply-post-id');
    const replyContext = document.getElementById('reply-context');
    const editModal = document.getElementById('edit-comment-modal');
    const editForm = document.getElementById('edit-comment-form');
    const editCommentId = document.getElementById('edit-comment-id');
    const editCommentText = document.getElementById('edit-comment-text');
    const editError = document.getElementById('edit-comment-error');
    const commentsSection = document.querySelector('[aria-labelledby="replies-heading"]');

    function showModal(modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
    }

    function hideModal(modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
    }

    function updateLikeState(liked, count) {
        post.dataset.liked = String(liked);
        post.dataset.likes = String(count);

        const button = post.querySelector('[data-action="like"]');
        button.setAttribute('aria-pressed', String(liked));
        button.setAttribute('aria-label', liked ? 'Unlike post' : 'Like post');
        button.classList.toggle('text-pink-600', liked);
        button.classList.toggle('hover:text-pink-700', liked);
        button.classList.toggle('hover:text-pink-600', !liked);
        post.querySelector('[data-like-label]').textContent = liked ? 'Unlike' : 'Like';
        post.querySelector('[data-like-icon]').classList.toggle('fill-current', liked);
        post.querySelector('[data-like-count]').textContent = String(count);
        post.querySelector('[data-post-like-count]').textContent = String(count);
    }

    function appendComment(comment) {
        const user = comment.user;
        const article = document.createElement('article');
        article.className = 'border-b border-slate-200 px-4 py-4';
        article.dataset.commentId = comment.comment_id;

        const row = document.createElement('div');
        row.className = 'flex items-start gap-3';
        const image = document.createElement('img');
        image.src = user.profile ? `/storage/${user.profile}` : '/images/defaultuser.jpg';
        image.alt = '';
        image.className = 'size-10 shrink-0 rounded-full object-cover';

        const content = document.createElement('div');
        content.className = 'min-w-0 flex-1';
        const header = document.createElement('div');
        header.className = 'flex items-start justify-between gap-3';
        const author = document.createElement('p');
        author.className = 'text-sm font-bold';
        const lastName = (user.lastname ?? '').trim();
        author.textContent = `${user.firstname}` + ' ' + lastName;
        const details = document.createElement('span');
        details.className = 'font-normal text-slate-500';
        details.textContent = ` @${user.email} · Just now`;
        author.append(details);

        const actions = document.createElement('div');
        actions.className = 'flex shrink-0 gap-3';
        actions.innerHTML = '<button type="button" data-edit-comment class="text-sm text-slate-500 hover:text-sky-600" aria-label="Edit your reply">Edit</button><button type="button" data-delete-comment class="text-sm text-slate-500 hover:text-red-600" aria-label="Delete your reply">Delete</button>';
        header.append(author, actions);

        const text = document.createElement('p');
        text.dataset.commentText = '';
        text.className = 'mt-1 whitespace-pre-wrap text-[15px] leading-6';
        text.textContent = comment.comment_text;
        const time = document.createElement('time');
        time.className = 'mt-2 block text-xs text-slate-500';
        time.textContent = 'Just now';
        content.append(header, text, time);
        row.append(image, content);
        article.append(row);

        const firstComment = commentsSection.querySelector('[data-comment-id]');
        if (firstComment) commentsSection.insertBefore(article, firstComment);
        else commentsSection.append(article);
    }

    function submitReply(form, isModal) {
        const textarea = form.querySelector('textarea[name="comment_text"]');
        const error = form.querySelector('[data-reply-error]');
        const submitButton = form.querySelector('button[type="submit"]');
        const commentText = textarea.value.trim();
        const postId = isModal ? replyPostId.value : post.dataset.postId;
        if (!commentText) return;

        error.textContent = '';
        error.classList.add('hidden');
        submitButton.disabled = true;

        $.ajax({
            url: '/services/createOrUpdateComment',
            type: 'POST',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            dataType: 'json',
            data: { post_id: postId, comment_text: commentText, status: 1 },
            success: (response) => {
                if (response.code !== 200 || !response.comment) {
                    error.textContent = response.message || 'Unable to post this reply.';
                    error.classList.remove('hidden');
                    return;
                }

                appendComment(response.comment);
                const count = document.getElementById('total-comments-count');
                count.textContent = String(Number(count.textContent) + 1);
                form.reset();
                if (isModal) hideModal(replyModal);
            },
            error: (response) => {
                error.textContent = response.responseJSON?.message || 'Unable to post this reply.';
                error.classList.remove('hidden');
            },
            complete: () => {
                submitButton.disabled = false;
            }
        });
    }

    document.addEventListener('click', (event) => {
        const closeCommentModal = event.target.closest('[data-close-comment-modal]');
        if (closeCommentModal || event.target === editModal) {
            hideModal(editModal);
            return;
        }

        if (event.target === replyModal) {
            hideModal(replyModal);
            return;
        }

        const actionButton = event.target.closest('[data-action]');
        if (actionButton?.dataset.action === 'close-modal' && actionButton.closest('#reply-modal')) {
            hideModal(replyModal);
            return;
        }

        const editButton = event.target.closest('[data-edit-comment]');
        if (editButton) {
            const article = editButton.closest('[data-comment-id]');
            editCommentId.value = article.dataset.commentId;
            editCommentText.value = article.querySelector('[data-comment-text]').textContent;
            showModal(editModal);
            editCommentText.focus();
            return;
        }

        const deleteButton = event.target.closest('[data-delete-comment]');
        if (deleteButton) {
            const article = deleteButton.closest('[data-comment-id]');
            $.ajax({
                url: '/services/deleteComment',
                type: 'POST',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
                dataType: 'json',
                data: { comment_id: article.dataset.commentId },
                success: () => {
                    article.remove();
                    const count = document.getElementById('total-comments-count');
                    count.textContent = String(Math.max(0, Number(count.textContent) - 1));
                },
                error: (response) => {
                    window.alert(response.responseJSON?.message || 'Unable to delete this reply.');
                }
            });
            return;
        }

        if (actionButton?.dataset.action === 'reply') {
            replyForm.reset();
            const replyError = replyForm.querySelector('[data-reply-error]');
            replyError.textContent = '';
            replyError.classList.add('hidden');
            replyPostId.value = post.dataset.postId;
            replyContext.textContent = `Replying to ${post.dataset.authorName}: “${post.querySelector('[data-post-text]').textContent}”`;
            showModal(replyModal);
            replyForm.querySelector('textarea[name="comment_text"]').focus();
            return;
        }

        if (actionButton?.dataset.action === 'like') {
            const wasLiked = post.dataset.liked === 'true';
            const previousCount = Number(post.dataset.likes);
            const newLiked = !wasLiked;
            const newCount = previousCount + (newLiked ? 1 : -1);
            actionButton.disabled = true;
            updateLikeState(newLiked, newCount);

            $.ajax({
                url: '/services/likeOrUnlikeTweet',
                type: 'POST',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
                dataType: 'json',
                data: { post_id: post.dataset.postId, status: newLiked ? 1 : 0 },
                success: (response) => {
                    if (response.code !== 200) {
                        updateLikeState(wasLiked, previousCount);
                        window.alert(response.message || 'Unable to update the like.');
                    }
                },
                error: (response) => {
                    updateLikeState(wasLiked, previousCount);
                    window.alert(response.responseJSON?.message || 'Unable to update the like.');
                },
                complete: () => {
                    actionButton.disabled = false;
                }
            });
        }
    });

    replyForm.addEventListener('submit', (event) => {
        event.preventDefault();
        submitReply(replyForm, true);
    });

    document.getElementById('post-comment').addEventListener('submit', (event) => {
        event.preventDefault();
        submitReply(event.currentTarget, false);
    });

    editForm.addEventListener('submit', (event) => {
        event.preventDefault();
        editError.classList.add('hidden');

        $.ajax({
            url: '/services/createOrUpdateComment',
            type: 'POST',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
            dataType: 'json',
            data: $(editForm).serialize(),
            success: (response) => {
                const article = document.querySelector(`[data-comment-id="${editCommentId.value}"]`);
                article.querySelector('[data-comment-text]').textContent = response.comment.comment_text;
                hideModal(editModal);
            },
            error: (response) => {
                editError.textContent = response.responseJSON?.message || 'Unable to update this reply.';
                editError.classList.remove('hidden');
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            hideModal(replyModal);
            hideModal(editModal);
        }
    });
});
