        {{-- @if (auth()->id() === $user->user_id) --}}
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

            <div id="change-password-modal" class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-950/45 px-4 py-8" aria-hidden="true">
                <section role="dialog" aria-modal="true" aria-labelledby="change-password-title" class="my-auto w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl sm:p-7">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 id="change-password-title" class="text-xl font-bold">Change password</h2>
                        <button type="button" data-password-close class="rounded-full p-2 text-xl leading-none hover:bg-slate-100" aria-label="Close dialog">×</button>
                    </div>
                    <form id="change-password-form" method="POST" action="" class="space-y-5">
                        <div class="space-y-5">
                            <div>
                                <label for="current-password" class="mb-1 block text-sm font-medium text-slate-700">Current password</label>
                                <div class="relative">
                                    <input id="current-password" name="current_password" type="password" autocomplete="current-password" required class="block w-full rounded-lg border border-slate-300 px-4 py-3 pr-20 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10">
                                    <button type="button" data-password-toggle data-password-name="current password" aria-label="Show current password" aria-pressed="false" class="absolute inset-y-0 right-0 px-4 text-sm font-semibold text-slate-600 hover:text-slate-900">Show</button>
                                </div>
                            </div>
                            <div>
                                <label for="new-password" class="mb-1 block text-sm font-medium text-slate-700">New password</label>
                                <div class="relative">
                                    <input id="new-password" name="new_password" type="password" autocomplete="new-password" minlength="8" required class="block w-full rounded-lg border border-slate-300 px-4 py-3 pr-20 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10">
                                    <button type="button" data-password-toggle data-password-name="new password" aria-label="Show new password" aria-pressed="false" class="absolute inset-y-0 right-0 px-4 text-sm font-semibold text-slate-600 hover:text-slate-900">Show</button>
                                </div>
                            </div>
                            <div>
                                <label for="confirm-password" class="mb-1 block text-sm font-medium text-slate-700">Re-enter new password</label>
                                <div class="relative">
                                    <input id="confirm-password" name="new_password_confirmation" type="password" autocomplete="new-password" minlength="8" required class="block w-full rounded-lg border border-slate-300 px-4 py-3 pr-20 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10">
                                    <button type="button" data-password-toggle data-password-name="password confirmation" aria-label="Show password confirmation" aria-pressed="false" class="absolute inset-y-0 right-0 px-4 text-sm font-semibold text-slate-600 hover:text-slate-900">Show</button>
                                </div>
                            </div>
                            <div class="flex justify-end">
                                <button type="button" data-password-close class="rounded-full px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                                <button type="submit" class="rounded-full bg-sky-500 px-5 py-2 text-sm font-bold text-white transition hover:bg-sky-600">Save</button>
                            </div>
                        </div>
                    </form>
                </section>
            </div>
        {{-- @endif --}}
        
                <div id="error-toast" class="fixed right-4 top-4 z-60 hidden max-w-sm rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 shadow-lg" role="alert" aria-live="assertive" aria-hidden="true">
                </div>
                <div id="success-toast" class="fixed right-4 top-4 z-60 hidden max-w-sm rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800 shadow-lg" role="alert" aria-live="assertive" aria-hidden="true">
                </div>