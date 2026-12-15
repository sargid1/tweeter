<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sign in · {{ config('app.name', 'Tweeter') }}</title>

        @fonts
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="{{ asset('js/login_register.js') }}"></script>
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
                @include('templates.logintemplate')
            </section>
        </main>
        
        <div id="password-mismatch-toast" class="fixed right-4 top-4 z-60 hidden max-w-sm rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 shadow-lg" role="alert" aria-live="assertive" aria-hidden="true">
        </div>
    </body>
</html>
