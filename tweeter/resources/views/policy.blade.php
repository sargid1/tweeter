<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Privacy Policy · {{ config('app.name', 'Tweeter') }}</title>

        @fonts
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="min-h-screen bg-teal-50 text-slate-900 antialiased">
        <main class="mx-auto flex min-h-screen w-full max-w-3xl flex-col justify-center px-6 py-12">
            <a href="{{ route('login') }}" class="mb-8 text-xl font-bold tracking-tight text-slate-900">
                {{ config('app.name', 'Tweeter') }}
            </a>

            <section class="rounded-2xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/60 sm:p-10" aria-labelledby="policy-heading">
                <h1 id="policy-heading" class="text-3xl font-bold tracking-tight">Tweeter Privacy Policy</h1>
                <p class="mt-2 text-sm text-slate-500">Last updated: December 18, 2026</p>

                <div class="mt-8 space-y-8 text-base leading-7 text-slate-600">
                    <section aria-labelledby="purpose-heading">
                        <h2 id="purpose-heading" class="text-xl font-semibold text-slate-900">1. Purpose of This Application</h2>
                        <p class="mt-2">
                            Tweeter is a portfolio demonstration project built to showcase backend web development features,
                            including user authentication, posts, comments, and likes.
                        </p>
                    </section>

                    <section aria-labelledby="information-heading">
                        <h2 id="information-heading" class="text-xl font-semibold text-slate-900">2. Information We Collect</h2>
                        <p class="mt-2">
                            When you register or sign in using Google or Facebook OAuth, we only collect basic profile
                            information necessary to create and identify your account:
                        </p>
                        <ul class="mt-3 list-disc space-y-2 pl-6">
                            <li>Your first and last name</li>
                            <li>Your email address</li>
                            <li>Your public profile picture (cached locally for display on your profile and posts)</li>
                            <li>Content you voluntarily create on the platform (posts, comments, likes, and uploaded images)</li>
                        </ul>
                    </section>

                    <section aria-labelledby="use-heading">
                        <h2 id="use-heading" class="text-xl font-semibold text-slate-900">3. How We Use Your Information</h2>
                        <p class="mt-2">
                            Your information is used strictly to authenticate your session, display your profile and posts
                            within the application, and prevent duplicate accounts. We do not sell, rent, or share your
                            personal data with third parties for marketing or advertising purposes.
                        </p>
                    </section>

                    <section aria-labelledby="retention-heading">
                        <h2 id="retention-heading" class="text-xl font-semibold text-slate-900">4. Data Retention &amp; Account Deletion</h2>
                        <p class="mt-2">
                            You may update your profile details or delete your posts at any time within the application.
                            If you wish to have your account and all associated data permanently removed, please contact
                            the site administrator at
                            <a href="mailto:cuello.renz1@gmail.com" class="font-medium text-sky-700 underline">cuello.renz1@gmail.com</a>,
                            and your records will be deleted promptly.
                        </p>
                    </section>
                </div>

                <a href="{{ route('login') }}" class="mt-10 inline-flex font-medium text-sky-700 hover:text-sky-800">
                    &larr; Back to Home
                </a>
            </section>
        </main>
    </body>
</html>
