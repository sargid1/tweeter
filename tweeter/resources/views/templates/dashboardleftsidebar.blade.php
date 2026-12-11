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
                    <a href="#profile" class="flex items-center gap-5 rounded-full px-3 py-3 text-xl transition hover:bg-slate-100">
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
                        <p class="truncate text-sm font-bold">{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}</p>
                        <p class="truncate text-sm text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-200 hover:text-slate-950">Log out</button>
                    </form>
                </div>
            </aside>