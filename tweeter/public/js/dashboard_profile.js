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
        const segments = window.location.pathname.split('/').filter(Boolean);
        
        // /profile/9 URL if /dashboard/ default null
        // segments[0] is "profile"
        // segments[1] is "9"
        const profile_user_id = segments[1] || null;

        let replyTarget = null;
        let selectedImage = '';

        // Fetching tweets for lazy loading
        let offset = 0;
        const limit = 5;
        let isLoading = false;
        let hasMore = true;
        let hasTriggered = false
        let lastScrollTop = 0; // Track previous scroll position

        // Body on load, fetch initial data
        loadTweets(profile_user_id);
        $('#for-you-button').on('click', function (e) {
            e.preventDefault();
            $('html, body').animate({ scrollTop: 0 }, 500);
        });

        // Trigger load when scrolling within 200px of the bottom
        $(window).on('scroll', function () {
            const currentScrollTop = $(this).scrollTop();
            const isNearBottom = currentScrollTop + $(window).height() >= $(document).height() - 200;

            // 1. Check if scrolling downward
            if (currentScrollTop > lastScrollTop) {
                if (isNearBottom && !hasTriggered) {
                    loadTweets(profile_user_id);
                    hasTriggered = true; // Lock immediately so it fires only once
                }
            }

            // 2. Reset the lock once the user leaves the bottom zone (e.g. scrolls up or new items load)
            if (!isNearBottom) {
                hasTriggered = false;
            }

            lastScrollTop = currentScrollTop <= 0 ? 0 : currentScrollTop;
        });
        
        // Create a new post or Edit an existing one
        $('#post-form').on('submit', function (event) {
            event.preventDefault();
            const content = post_text.value.trim();
            if (!content && !selectedImage) {
                postError.textContent = 'Write something or add an image before posting.';
                postError.classList.remove('hidden');
                return;
            }

            const post_element = postId.value
                ? feed.querySelector(`[data-post-id="${CSS.escape(postId.value)}"]`)
                : null;
            const post_id = post_element ? post_element.dataset.postId : null;
                
                event.preventDefault();
                let formData = new FormData(this);

                formData.append('status', 1);
                formData.append('post_id', post_id);
                
                $.ajax({
                    url: '/services/createOrUpdateTweet',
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
                            const $post = buildPostElement(response.tweet, content);
                            const $existing = $(`#feed [data-post-id="${response.tweet.post_id}"]`);
                            if ($existing.length) {
                                $existing.replaceWith($post);
                            } else {
                                $('#feed').prepend($post);
                            }
                        } else {
                            console.error('Unexpected response code:', response.code + response.message);
                        }
                    },
                    error: function(response) {
                        console.error('Error:', response.responseText);
                    }
                });
            // }

            hideModal(postModal);
            resetPostForm();
        });

        function loadTweets(profile_user_id) {
            var url = '/services/getAllTweets';
            var data = {
                offset: offset,
                limit: limit
            }
            if (!hasMore) {
                return;
            }

            if (profile_user_id) {
                data.user_id = profile_user_id;
            }


            // $('#loading-spinner').show();
            $.ajax({
                url: url, // e.g., '/tweets'
                type: 'GET',
                data: data,
                success: function(response) {
                    offset += response.tweets.length;
                    if (response.tweets.length < limit) {
                        hasMore = false;
                    }
                    $.each(response.tweets, function(index, tweet) {
                        const $tweetElement = buildPostElement(tweet);
                        $('#feed').append($tweetElement);
                    });
                },
                error: function(xhr) {
                    console.error('Failed to load initial data:', xhr.responseText);
                }
            });
        }

        function buildReplyElement(response) {
            var reply = document.getElementById('reply-template').content.firstElementChild.cloneNode(true);
            reply.querySelector('[data-replypost-content]').textContent = response.comment.comment_text;
            reply.querySelector('[data-replypost-user]').textContent = response.comment.user.firstname + ' ' + response.comment.user.lastname;
            reply.querySelector('[data-replypost-email]').textContent = response.comment.user.email;
            profileImage = response.comment.user.profile;
            if (profileImage) {
                reply.querySelector('[data-replypost-userimage]').src = '/storage/' + profileImage;
            } else {
                reply.querySelector('[data-replypost-userimage]').src = 'images/defaultuser.jpg';
            }
            return reply;
        }

        function buildPostElement(response) {
            
            if (!response.user.lastname) {
                response.user.lastname = '';
            }
            var fullname = response.user.firstname + ' ' + response.user.lastname;
            var email = response.user.email;

            const $clone = $($('#post-template').prop('content').firstElementChild).clone();
            var is_liked = response.is_liked ? true : false;
            var total_likes = response.likes ? response.likes : 0;
            $clone.attr({
                'data-post-id': response.post_id,
                'data-own': 'true',
                'data-author-name': fullname,
                'data-author-handle': email,
                'data-following': 'false',
                'data-liked': is_liked,
                'data-likes': total_likes,
            });

            var is_liked_txt = is_liked ? 'Unlike' : 'Like';

            var $button = $clone.find('[data-action="like"]');
            $button.attr('aria-pressed', is_liked).toggleClass('text-pink-600 hover:text-pink-700', is_liked);
            $clone.find('[data-like-icon]').toggleClass('fill-current', is_liked);
            $clone.find('[data-action="like"]').attr('aria-label', is_liked ? 'Unlike post' : 'Like post');
            $clone.find('[data-like-label]').text(is_liked_txt);
            $clone.find('[data-like-count]').text(total_likes);
            $clone.find('[data-reply-count]').text(response.total_comments);

            // 3. Update the visible text inside the inner spans
            $clone.find('[data-author]').text(fullname); // Updates the "Alex Morgan" span');
            $clone.find('[data-author] + span').text('@' + email); // Updates the @alexmorgan span next to it

            // 4. Update the remaining fields
            $clone.find('[data-post-text]').text(response.post_text);
            $clone.find('[data-menu] [data-action="follow"]').text('Follow @' + email);
            $clone.find('[data-post-posted]').text(response.time_ago);
            $clone.find('[data-post-user]').attr('href', '/profile/' + response.user.user_id);
            $clone.find('[data-post-details]').attr('href', '/post/' + response.post_id);
            
            $clone.find('[data-action="reply"]').attr('data-post-comment-id', response.post_id);

            profileImage = response.user.profile;
            if (profileImage) {
                $clone.find('[data-post-userimage]').attr('src', '/storage/' + profileImage);
            } else {
                $clone.find('[data-post-userimage]').attr('src', 'images/defaultuser.jpg');
            }
            
            if (!response.can_delete) {
                $clone.find('#delete-button').remove();
                $clone.find('#post-options').remove();
            }

            if (response.post_image) {
                $clone.find('[data-post-image]').attr('src', '/storage/' + response.post_image);
                $clone.find('[data-image-wrap]').removeClass('hidden').show();
            } else {
                $clone.find('[data-image-wrap]').addClass('hidden');
            }
             return $clone;
        }

        function hideOrDeletePost(post_id, post_text, status = 2) {
            $.ajax({
                url: '/services/hideOrDeleteTweet',
                type: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                data: {
                    post_text: post_text,
                    post_id: post_id,
                    status: status
                },
                
                success: function(response) {
                    if (response.code === 200) {
                        return true;
                    } else {
                        console.error('Unexpected response code:', response.code + response.message);
                        return false;
                    }
                },
                error: function(response) {
                    console.error('Error:', response.responseText);
                }
            });
        }


        function showModal(modal, post_id = null) {
            $('#reply-post-id').val(post_id);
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
            const post_id = $(post).attr('data-post-id');
            button.setAttribute('aria-pressed', String(liked));
            button.setAttribute('aria-label', liked ? 'Unlike post' : 'Like post');
            post.querySelector('[data-like-label]').textContent = liked ? 'Unlike' : 'Like';
            post.querySelector('[data-like-count]').textContent = post.dataset.likes;
            button.classList.toggle('text-pink-600', liked);
            button.classList.toggle('hover:text-pink-700', liked);
            post.querySelector('[data-like-icon]').classList.toggle('fill-current', liked);

            $.ajax({
                url: '/services/likeOrUnlikeTweet',
                type: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                data: {
                    post_id: post_id,
                    status: liked ? 1 : 0
                },
                
                success: function(response) {
                    if (response.code === 200) {
                        console.log(true);
                    } else {
                        console.error('Unexpected response code:', response.code + response.message);
                        console.log(false);
                    }
                },
                error: function(response) {
                    console.error('Error:', response.responseText);
                }
            });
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
                $('#remove_image').val(0);
            } else if (action === 'remove-image') {
                $('#remove_image').val(1);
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
                var post_id = `${post.dataset.postId}`;
                showModal(replyModal, post_id);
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
                var status = (action === 'hide') ? 2 : 3;
                var post_id = `${post.dataset.postId}`;
                var post_text = `${post.querySelector('[data-post-text]').textContent}`;
                hideOrDeletePost(post_id, post_text, status);
                
                if (hideOrDeletePost) {
                    // Delete or Hide
                    post.remove();
                }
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
            

            var post_id = $('#reply-post-id').val();

            formData = $(this).serialize();
            $.ajax({
                url: '/services/createOrUpdateComment',
                type: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                data: {
                    post_id: post_id,
                    comment_text: content,
                    status: 1
                },
                success: function(response) {
                    if (response.code === 200) {
                        const replyElement = buildReplyElement(response);
                        replyTarget.querySelector('[data-replies]').append(replyElement);
                        const count = replyTarget.querySelector('[data-reply-count]');
                        count.textContent = String(Number(count.textContent) + 1);
                        hideModal(replyModal);
                        replyForm.reset();
                        replyTarget = null;
                    } else {
                        console.error('Unexpected response code:', response.code + response.message);
                    }
                },
                error: function(response) {
                    console.error('Error:', response.responseText);
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                hideModal(postModal);
                hideModal(replyModal);
                closeMenus();
            }
        });
    });