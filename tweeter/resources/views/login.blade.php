<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sign in · {{ config('app.name', 'Tweeter') }}</title>

        @fonts
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="min-h-screen bg-teal-50 text-slate-900 antialiased">
        <main class="flex min-h-screen flex-col items-center justify-center px-6 py-12">
            <a href="{{ url('/') }}" class="mb-8 inline-flex items-center gap-3 text-xl font-bold tracking-tight text-slate-900">
                <span class="flex size-10 items-center justify-center rounded-xl bg-sky-500 text-white" aria-hidden="true">
                    <svg class="size-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M22 5.9a8.2 8.2 0 0 1-2.4.7 4.2 4.2 0 0 0 1.8-2.3 8.3 8.3 0 0 1-2.7 1 4.1 4.1 0 0 0-7 3.7 11.7 11.7 0 0 1-8.5-4.3 4.1 4.1 0 0 0 1.3 5.5 4.1 4.1 0 0 1-1.9-.5v.1a4.1 4.1 0 0 0 3.3 4 4.2 4.2 0 0 1-1.9.1 4.1 4.1 0 0 0 3.8 2.9A8.3 8.3 0 0 1 2 18.5a11.7 11.7 0 0 0 17.9-9.9v-.5A8.4 8.4 0 0 0 22 5.9Z" />
                    </svg>
                </span>
                {{ config('app.name', 'Tweeter') }}
            </a>

            <section class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/60 sm:p-10" aria-labelledby="login-heading">
                <div class="mb-8">
                    <h1 id="login-heading" class="text-2xl font-bold tracking-tight">Welcome back</h1>
                    <p class="mt-2 text-sm text-slate-600">Sign in to continue to your account.</p>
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

                <form method="POST" action="{{ url('/login') }}" class="space-y-5">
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

                    <label for="remember" class="flex items-center gap-2 text-sm text-slate-600">
                        <input id="remember" name="remember" type="checkbox" class="size-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                        Remember me
                    </label>

                    <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-sky-700 focus:outline-none focus:ring-4 focus:ring-sky-500/30">
                        Sign in
                    </button>
                </form>

                <div class="my-6 flex items-center gap-4" aria-hidden="true">
                    <span class="h-px flex-1 bg-slate-200"></span>
                    <span class="text-xs font-medium uppercase tracking-wide text-slate-400">or continue with</span>
                    <span class="h-px flex-1 bg-slate-200"></span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ url('/auth/google') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                        <svg class="size-5" viewBox="0 0 48 48" aria-hidden="true">
                            <path fill="#4285F4" d="M47.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h13.2c-.6 2.9-2.2 5.3-4.7 6.9l7.3 5.7c4.3-4 6.7-9.9 6.7-17.1Z" />
                            <path fill="#34A853" d="M24 48c6.5 0 12-2.1 16-5.8l-7.3-5.7c-2 1.4-4.6 2.3-8.7 2.3-6.3 0-11.6-4.3-13.5-10.1l-7.9 6.1C6.5 42.6 14.6 48 24 48Z" />
                            <path fill="#FBBC05" d="M10.5 28.7a14.5 14.5 0 0 1 0-9.3l-7.9-6.1a24 24 0 0 0 0 21.5l7.9-6.1Z" />
                            <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.4 0 24 0 14.6 0 6.5 5.4 2.6 13.3l7.9 6.1C12.4 13.8 17.7 9.5 24 9.5Z" />
                        </svg>
                        Google
                    </a>
                    <a href="{{ url('/auth/facebook') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                        <svg class="size-5 text-[#1877F2]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M24 12a12 12 0 1 0-13.875 11.85v-8.38H7.078V12h3.047V9.356c0-3.007 1.792-4.668 4.533-4.668 1.312 0 2.686.234 2.686.234v2.953h-1.513c-1.49 0-1.956.925-1.956 1.874V12h3.328l-.532 3.47h-2.796v8.38A12 12 0 0 0 24 12Z" />
                        </svg>
                        Facebook
                    </a>
                </div>

                <div class="mt-8 border-t border-slate-100 pt-6 text-center">
                    <p class="text-sm text-slate-600">Don't have an account?</p>
                    <a href="{{ url('/register') }}" class="mt-3 inline-flex w-full items-center justify-center rounded-lg border border-sky-600 px-4 py-3 text-sm font-semibold text-sky-700 transition hover:bg-sky-50 focus:outline-none focus:ring-4 focus:ring-sky-500/20">
                        Create an account
                    </a>
                </div>

                <p class="mt-6 text-center text-xs text-slate-500">Your conversations are waiting.</p>
            </section>
        </main>
    </body>
</html>
