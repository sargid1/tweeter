    <div class="mb-8">
        <h1 id="login-heading" class="text-2xl font-bold tracking-tight">Get started</h1>
        <p class="mt-2 text-sm text-slate-600">Create an account to join the conversation.</p>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form id="register-form" method="POST" action="" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                autofocus
                class="block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10"
                placeholder="you@example.com"
            >
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                class="block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10"
                placeholder="Enter your password"
            >
        </div>

        <div>
            <label for="firstname" class="mb-2 block text-sm font-medium text-slate-700">First Name</label>
            <input
                id="firstname"
                name="firstname"
                type="text"
                autocomplete="firstname"
                required
                class="block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10"
                placeholder="Enter your first name"
            >
        </div>
        <div>
            <label for="lastname" class="mb-2 block text-sm font-medium text-slate-700">Last Name</label>
            <input
                id="lastname"
                name="lastname"
                type="text"
                autocomplete="lastname"
                required
                class="block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10"
                placeholder="Enter your last name"
            >
        </div>

        <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-sky-700 focus:outline-none focus:ring-4 focus:ring-sky-500/30">
            Submit
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-slate-500">Your conversations are waiting.</p>


    <!-- Success toast notification -->
    <div id="success-toast" class="hidden fixed bottom-5 right-5 z-50 flex items-center w-full max-w-sm p-4 text-gray-800 bg-white border border-emerald-200 rounded-xl shadow-lg transition-opacity duration-300" role="alert">
    <div class="inline-flex items-center justify-center w-8 h-8 text-emerald-600 bg-emerald-100 rounded-lg shrink-0">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
        </svg>
    </div>
    <div id="success-toast-message" class="ms-3 text-sm font-medium">
        Saved successfully!
    </div>
    <button type="button" id="close-toast" class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-700 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8" aria-label="Close">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
    </div>

    <!-- Error toast notification -->
    <div id="alert-toast" class="hidden fixed bottom-5 right-5 -translate-x-1/2 z-50 flex items-center w-[calc(100%-2rem)] max-w-sm p-4 text-gray-800 bg-white border rounded-xl shadow-lg" role="alert">
        <!-- Icon Wrapper -->
        <div id="alert-toast-icon" class="inline-flex items-center justify-center w-8 h-8 rounded-lg shrink-0"></div>

        <!-- Message Text -->
        <div id="alert-toast-message" class="ms-3 text-sm font-medium"></div>

        <!-- Close Button -->
        <button type="button" id="close-toast" class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-700 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8" aria-label="Close">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

   
    <div id="error-toast" class="fixed right-4 top-4 z-60 hidden max-w-sm rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 shadow-lg" role="alert" aria-live="assertive" aria-hidden="true">
    </div>
    <div id="success-toast" class="fixed right-4 top-4 z-60 hidden max-w-sm rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800 shadow-lg" role="alert" aria-live="assertive" aria-hidden="true">
    </div>

    