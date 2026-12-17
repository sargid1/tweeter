document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('live-search-input');
    const results = document.getElementById('live-search-results');

    if (!input || !results) {
        return;
    }

    let debounceTimer;
    let activeRequest;

    const closeResults = () => {
        results.classList.add('hidden');
        input.setAttribute('aria-expanded', 'false');
    };

    const showMessage = (message) => {
        results.replaceChildren();
        const row = document.createElement('p');
        row.className = 'px-4 py-3 text-sm text-slate-500';
        row.textContent = message;
        results.append(row);
        results.classList.remove('hidden');
        input.setAttribute('aria-expanded', 'true');
    };

    const addSection = (title, items, renderItem) => {
        if (items.length === 0) {
            return;
        }

        const heading = document.createElement('h2');
        heading.className = 'border-b border-slate-100 px-4 py-2 text-xs font-bold uppercase tracking-wide text-slate-500';
        heading.textContent = title;
        results.append(heading);

        items.forEach((item) => results.append(renderItem(item)));
    };

    const createLink = (href, label, detail = '') => {
        const link = document.createElement('a');
        link.href = href;
        link.className = 'block border-b border-slate-100 px-4 py-3 text-sm hover:bg-slate-50';

        const title = document.createElement('span');
        title.className = 'block font-semibold text-slate-900';
        title.textContent = label;
        link.append(title);

        if (detail) {
            const description = document.createElement('span');
            description.className = 'mt-1 block truncate text-slate-500';
            description.textContent = detail;
            link.append(description);
        }

        return link;
    };

    const search = async (term) => {
        if (activeRequest) {
            activeRequest.abort();
        }

        activeRequest = new AbortController();

        try {
            const response = await fetch(`/services/search?q=${encodeURIComponent(term)}&limit=5`, {
                headers: { Accept: 'application/json' },
                signal: activeRequest.signal,
            });

            if (!response.ok) {
                throw new Error(`Search failed (${response.status})`);
            }

            const data = await response.json();
            results.replaceChildren();
            addSection('People', data.users, (user) =>
                createLink(`/profile/${user.user_id}`, `${user.firstname ?? ''} ${user.lastname ?? ''}`.trim() || 'User'),
            );
            addSection('Posts', data.posts, (post) =>
                createLink(`/post/${post.post_id}`, post.user
                    ? `${post.user.firstname ?? ''} ${post.user.lastname ?? ''}`.trim() || 'Post'
                    : 'Post', post.post_text ?? ''),
            );

            if (results.childElementCount === 0) {
                showMessage('No users or posts found.');
            } else {
                results.classList.remove('hidden');
                input.setAttribute('aria-expanded', 'true');
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            showMessage('Search is unavailable. Please try again.');
        }
    };

    input.addEventListener('input', () => {
        const term = input.value.trim();
        window.clearTimeout(debounceTimer);

        if (term.length < 2) {
            if (activeRequest) {
                activeRequest.abort();
            }
            closeResults();
            return;
        }

        debounceTimer = window.setTimeout(() => search(term), 250);
    });

    input.addEventListener('focus', () => {
        if (input.value.trim().length >= 2 && results.childElementCount > 0) {
            results.classList.remove('hidden');
            input.setAttribute('aria-expanded', 'true');
        }
    });

    document.addEventListener('click', (event) => {
        if (!results.contains(event.target) && event.target !== input) {
            closeResults();
        }
    });
});
