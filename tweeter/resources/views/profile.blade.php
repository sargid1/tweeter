<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ auth()->user()->firstname }} {{ auth()->user()->lastname }} · {{ config('app.name', 'Tweeter') }}</title>

        @fonts
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="{{ asset('js/login_register.js') }}"></script>
        <script src="{{ asset('js/dashboard_profile.js') }}"></script>
    </head>
    <body class="bg-white/85 text-slate-950 antialiased">
        <div class="mx-auto min-h-screen max-w-7xl lg:grid lg:grid-cols-[260px_minmax(0,600px)] xl:grid-cols-[260px_minmax(0,600px)_320px]">
            @include('templates.dashboardleftsidebar')

            <main class="min-h-screen min-w-0 border-slate-200 lg:border-x">
                <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/85 px-4 py-4 backdrop-blur-md">
                    <a href="{{ url('/dashboard') }}" class="text-xl font-bold hover:text-sky-600">Profile</a>
                </header>
                
                    <section class="border-b border-slate-200 bg-white px-4 py-6 sm:px-6" aria-label="User profile">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                            @if (filled(auth()->user()->profile) && auth()->id() === $user->user_id)
                                <img
                                    src="/storage/{{ auth()->user()->profile }}"
                                    alt="{{ $user->firstname }} {{ $user->lastname }}'s profile picture"
                                    class="size-24 shrink-0 rounded-full object-cover ring-4 ring-sky-100"
                                >
                            @elseif(filled($user->profile))
                                <img
                                    src="/storage/{{ $user->profile }}"
                                    alt="{{ $user->firstname }} {{ $user->lastname }}'s profile picture"
                                    class="size-24 shrink-0 rounded-full object-cover ring-4 ring-sky-100"
                                >
                            @else
                                <div class="flex size-24 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-2xl font-bold text-indigo-700 ring-4 ring-sky-100" role="img" aria-label="{{ $user->firstname }} {{ $user->lastname }} profile picture">
                                    <img 
                                        src="/images/defaultuser.jpg" 
                                        alt="{{ $user->firstname }} {{ $user->lastname }}'s profile picture"
                                        class="size-24 shrink-0 rounded-full object-cover ring-4 ring-sky-100"
                                    >
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h1 class="wrap-break-words text-2xl font-extrabold">{{ $user->firstname }} {{ $user->lastname }}</h1>
                                <p class="mt-1 break-all text-sm text-slate-600">{{ $user->email }}</p>
                                @if (auth()->id() === $user->user_id)
                                    <a href="#edit-profile" data-profile-open class="text-sm text-blue-600 underline hover:text-blue-800" aria-haspopup="dialog">
                                        Edit profile
                                    </a>
                                    <br>
                                    <a href="#change-password" data-profile-open class="text-sm text-blue-600 underline hover:text-blue-800" aria-haspopup="dialog">
                                        Change password
                                    </a>
                                @endif
                            </div>
                        </div>
                    </section>

                    @if (session('status'))
                        <p class="border-b border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('status') }}</p>
                    @endif

                    <section aria-labelledby="tweets-heading">
                        
                    @if (auth()->id() === $user->user_id)
                        <section class="border-b border-slate-200 bg-white px-4 py-4 text-lg font-bold sm:px-6" aria-label="Create a post">
                            <div class="flex gap-3">
                                <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">
                                    @if (filled(auth()->user()->profile))
                                        <img
                                            data-post-userimage="" 
                                            alt="Image attached to post" 
                                            class="max-h-110 max-w-full w-auto object-contain rounded-lg" 
                                            loading="lazy" 
                                            src="/storage/{{ auth()->user()->profile }}"
                                        >
                                    @else
                                        <img
                                            data-post-userimage="" 
                                            alt="Image attached to post" 
                                            class="max-h-110 max-w-full w-auto object-contain rounded-lg" 
                                            loading="lazy" 
                                            src="/images/defaultuser.jpg"
                                        >
                                    @endif
                                </div>
                                <button type="button" data-action="open-post" class="min-w-0 flex-1 py-2 text-left text-xl text-slate-400 hover:text-slate-600">What is happening?!</button>
                                {{-- <button type="button" data-action="open-post" class="rounded-full bg-sky-500 px-5 py-2 text-sm font-bold text-white transition hover:bg-sky-600">Post</button> --}}
                            </div>
                            <div class="mt-3 flex items-center justify-between pl-14">
                                <div class="flex items-center gap-1 text-sky-600">
                                    {{-- <span class="rounded-full p-2" aria-label="Attach an image">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="8.5" cy="9" r="1.5" /><path d="m21 15-5-5L5 20" /></svg>
                                    </span>
                                    <span class="text-xs font-medium text-slate-500">Text and images</span> --}}
                                </div>
                                </div>
                        </section>  
                    @endif
                        <h2 id="tweets-heading" class="border-b border-slate-200 bg-white px-4 py-4 text-lg font-bold sm:px-6">Tweets</h2>
                            
                        <section id="feed" aria-label="Home feed">
                            {{-- Tweets main feed posted here --}}
                        </section>
                    </section>
            </main>

            @include('templates.dashboardrightsidebar')
        </div>

        @if (auth()->id() === $user->user_id)
            <div id="edit-profile-modal" class="fixed inset-0 z-50 {{ $errors->any() ? 'flex' : 'hidden' }} items-center justify-center overflow-y-auto bg-slate-950/45 px-4 py-8" aria-hidden="{{ $errors->any() ? 'false' : 'true' }}">
                <section role="dialog" aria-modal="true" aria-labelledby="edit-profile-title" class="my-auto w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl sm:p-7">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 id="edit-profile-title" class="text-xl font-bold">Edit profile</h2>
                        <button type="button" data-profile-close class="rounded-full p-2 text-xl leading-none hover:bg-slate-100" aria-label="Close dialog">×</button>
                    </div>

                    <form id="edit-profile-form" method="POST" action="" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <div class="flex items-center gap-4">
                            @if (filled(auth()->user()->profile))
                            
                                {{-- <img id="profile-picture-preview" src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile picture preview" class="size-20 rounded-full object-cover ring-2 ring-slate-200"> --}}
                                <img 
                                    id="profile-picture-preview" 
                                    src="/storage/{{ auth()->user()->profile }}" 
                                    alt="Profile picture preview" 
                                    class="size-20 rounded-full object-cover ring-2 ring-slate-200"
                                >
                                <div data-profile-placeholder class="hidden size-20 items-center justify-center rounded-full bg-indigo-100 text-lg font-bold text-indigo-700" aria-hidden="true">{{ strtoupper(mb_substr($user->firstname ?? '', 0, 1) . mb_substr($user->lastname ?? '', 0, 1)) }}</div>
                            @else
                                {{-- <img id="profile-picture-preview" alt="Profile picture preview" class="hidden size-20 rounded-full object-cover ring-2 ring-slate-200" src="/"> --}}
                                <img id="profile-picture-preview" src="/images/defaultuser.jpg" alt="Profile picture preview" class="hidden size-20 rounded-full object-cover ring-2 ring-slate-200">
                                <div data-profile-placeholder class="flex size-20 items-center justify-center rounded-full bg-indigo-100 text-lg font-bold text-indigo-700" aria-hidden="true">{{ strtoupper(mb_substr($user->firstname ?? '', 0, 1) . mb_substr($user->lastname ?? '', 0, 1)) }}</div>
                            @endif
                            <div>
                                <label for="profile-picture" class="cursor-pointer rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Choose photo</label>
                                <input id="profile-picture" name="profile" type="file" accept="image/*" class="sr-only">
                                <button type="button" data-profile-remove class="ml-2 text-sm font-semibold text-red-600 hover:text-red-700 {{ filled(auth()->user()->profile_picture) ? '' : 'hidden' }}">Remove</button>
                                @error('profile_picture')
                                    <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="profile-email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                            <input id="profile-email" type="email" value="{{ $user->email }}" readonly disabled class="block w-full rounded-lg border border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-500">
                        </div>
                        <div>
                            <label for="profile-firstname" class="mb-1 block text-sm font-medium text-slate-700">First name</label>
                            <input id="profile-firstname" name="firstname" type="text" value="{{ old('firstname', $user->firstname) }}" required maxlength="100" class="block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10">
                            @error('firstname')
                                <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="profile-lastname" class="mb-1 block text-sm font-medium text-slate-700">Last name</label>
                            <input id="profile-lastname" name="lastname" type="text" value="{{ old('lastname', $user->lastname) }}" required maxlength="100" class="block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10">
                            <input type="hidden" id="remove-profile-picture" name="remove-profile-picture" value="0">
                            @error('lastname')
                                <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex justify-end gap-3">
                            <button type="button" data-profile-close class="rounded-full px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                            <button type="submit" class="rounded-full bg-sky-500 px-5 py-2 text-sm font-bold text-white transition hover:bg-sky-600">Save</button>
                        </div>
                    </form>
                </section>
            </div>
        @endif

        <script src="{{ asset('js/profile.js') }}"></script>
    </body>
</html>
