    $(function () {
        const feed = document.getElementById('feed');
        const postModal = document.getElementById('post-modal');
        const replyModal = document.getElementById('reply-modal');
        const postForm = document.getElementById('post-form');
        const post_text = document.getElementById('post_text');
        const postId = document.getElementById('post-id');
        const post_image = document.getElementById('post_image');
        const post_preview = document.getElementById('post_preview');
        const post_previewWrap = document.getElementById('post-preview-wrap');
        const postSubmit = document.getElementById('post-submit');
        const postCharCount = document.getElementById('post-char-count');
        const postError = document.getElementById('post-error');
        const replyForm = document.getElementById('reply-form');
        const replyText = document.getElementById('reply-text');
        let replyTarget = null;
        let selectedImage = '';

        // Body on load, fetch initial data
        $.ajax({
            url: '/services/getAllTweets', // e.g., '/tweets'
            type: 'GET',
            dataType: 'json',
            data: {
                limit: 5,
                offset: 0
            },
            success: function(response) {
                console.log('Data received:', response);
                
                // Example: Loop through the returned items and render them
                // $.each(response.data, function(index, item) { ... });
            },
            error: function(xhr) {
            console.error('Failed to load initial data:', xhr.responseText);
            }
        });


        // Create a new post or Edit an existing one
        $('#post-form').on('submit', function (event) {
            event.preventDefault();
            var fullname;
            var email;
            const content = post_text.value.trim();
            if (!content && !selectedImage) {
                postError.textContent = 'Write something or add an image before posting.';
                postError.classList.remove('hidden');
                return;
            }

            const existing = postId.value
                ? feed.querySelector(`[data-post-id="${CSS.escape(postId.value)}"]`)
                : null;

            // Edit post
            if (existing) {
                existing.querySelector('[data-post-text]').textContent = content;
                // setpost_image(existing, selectedImage);

            // Create new post
            } else {
                
                event.preventDefault();
                let formData = new FormData(this);

                // 2. Append extra key-value pairs using .append() instead of '+='
                formData.append('status', 1);
                
                $.ajax({
                    url: '/services/createTweet',
                    type: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',                // Expects JSON back from the server
                    processData: false, // <-- ADD THIS: Prevents jQuery from processing FormData into a string
                    contentType: false,
                    data: formData,  
                    success: function(response) {
                        if (response.code === 200) {
                            fullname = $('#tweet_fullname').text();
                            email = $('#tweet_email').text();
                            // const email = $('#tweet_email').text();

                            const $post = $($('#post-template').prop('content').firstElementChild).clone();
                            // 2. Set the data-* attributes on the outer post wrapper
                            $post.attr({
                                'data-post-id': `post-${Date.now()}`,
                                'data-own': 'true',
                                'data-author-name': fullname,
                                'data-author-handle': email,
                                'data-following': 'false',
                                'data-liked': 'false',
                                'data-likes': '0'
                            });

                            // 3. Update the visible text inside the inner spans
                            $post.find('[data-author]').text(fullname); // Updates the "Alex Morgan" span');
                            $post.find('[data-author] + span').text('@' + email); // Updates the @alexmorgan span next to it

                            // 4. Update the remaining fields
                            $post.find('[data-post-text]').text(content);
                            $post.find('[data-menu] [data-action="follow"]').text('Follow @' + email);
                            console.log('Response Post Image:', response.tweet.post_image); // Log the post_image from the response
                            if (response.tweet.post_image) {
                                $post.find('[data-post-image]').attr('src', '/storage/' + response.tweet.post_image);
                                $post.find('[data-image-wrap]').removeClass('hidden').show();
                            } else {
                                $post.find('[data-image-wrap]').addClass('hidden');
                            }

                            $('#feed').prepend($post);
                        } else {
                            console.error('Unexpected response code:', response.code + response.message);
                        }
                    },
                    error: function(response) {
                        console.error('Error:', response.responseText);
                    }
                });
            }

            hideModal(postModal);
            resetPostForm();
        });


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

        function setpost_image(post, src) {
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
            post_preview.removeAttribute('src');
            post_previewWrap.classList.add('hidden');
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
                post_text.value = post.querySelector('[data-post-text]').textContent;
                selectedImage = post.querySelector('[data-post-image]').getAttribute('src') || '';
                if (selectedImage) {
                    post_preview.src = selectedImage;
                    post_previewWrap.classList.remove('hidden');
                }
                postSubmit.textContent = 'Save';
                document.getElementById('post-modal-title').textContent = 'Edit your post';
            }
            postCharCount.textContent = `${post_text.value.length} / 280`;
            postSubmit.disabled = !post_text.value.trim() && !selectedImage;
            showModal(postModal);
            post_text.focus();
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
                post_image.value = '';
                post_preview.removeAttribute('src');
                post_previewWrap.classList.add('hidden');
                postSubmit.disabled = !post_text.value.trim();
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

        post_text.addEventListener('input', () => {
            postCharCount.textContent = `${post_text.value.length} / 280`;
            postSubmit.disabled = !post_text.value.trim() && !selectedImage;
            postError.classList.add('hidden');
        });

        post_image.addEventListener('change', () => {
            const file = post_image.files[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                postError.textContent = 'Choose an image file.';
                postError.classList.remove('hidden');
                post_image.value = '';
                return;
            }
            selectedImage = URL.createObjectURL(file);
            post_preview.src = selectedImage;
            post_previewWrap.classList.remove('hidden');
            postSubmit.disabled = false;
            postError.classList.add('hidden');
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
    });