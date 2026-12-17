            <aside class="hidden px-4 py-4 xl:block">
                <label class="fixed right-15 top-0 z-20 block w-80 px-2 py-4">
                    <span class="sr-only">Search</span>
                    <svg class="absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.8" cy="10.8" r="7.2" /><path d="m16 16 5 5" /></svg>
                    <input id="live-search-input" type="search" placeholder="Search" autocomplete="off" aria-controls="live-search-results" aria-expanded="false" class="w-full rounded-full bg-slate-100 py-3 pl-12 pr-4 text-sm outline-none focus:bg-white focus:ring-1 focus:ring-sky-500">
                    <div id="live-search-results" class="absolute left-2 right-2 top-full mt-1 hidden max-h-96 overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-lg" role="listbox" aria-label="Search results"></div>
                </label>
                <p class="fixed bottom-0 right-15 z-10 w-80 px-6 py-4 text-right text-xs leading-5 text-slate-500">Terms of Service · Privacy Policy · Cookie Policy<br>© 2026 Tweeter</p>
            </aside>
            <script src="{{ asset('js/live_search.js') }}" defer></script>