
<section aria-labelledby="profile-information-heading">

    <header class="mb-6 flex items-start gap-4">

        <span class="profile-section-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
              aria-hidden="true">

            <svg class="h-6 w-6"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.75"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

            </svg>

        </span>

        <div class="min-w-0">

            <h2 id="profile-information-heading"
                class="text-xl font-bold text-slate-950">

                {{ __('Profile Information') }}

            </h2>

            <p class="mt-1 text-sm leading-relaxed text-slate-600">

                {{ __("Update your account's profile information and email address.") }}

            </p>

        </div>

    </header>

    {{-- Existing email verification form --}}

    <form id="send-verification"
          method="post"
          action="{{ route('verification.send') }}">

        @csrf

    </form>

    <form method="post"
          action="{{ route('profile.update') }}"
          class="space-y-5">

        @csrf
        @method('patch')

        {{-- Name --}}

        <div class="profile-field-panel rounded-xl border p-4 sm:p-5">

            <x-input-label for="name"
                           :value="__('Name')" />

            <div class="relative mt-2">

                <svg class="profile-input-icon pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.75"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                </svg>

                <input id="name"
                       name="name"
                       type="text"
                       value="{{ old('name', $user->name) }}"
                       autocomplete="name"
                       required
                       @error('name')
                           aria-invalid="true"
                           aria-describedby="profile-name-error"
                       @enderror
                       class="profile-input block w-full">

            </div>

            @error('name')

                <div id="profile-name-error"
                     role="alert">

                    <x-input-error
                        :messages="$errors->get('name')"
                        class="mt-2"
                    />

                </div>

            @enderror

            <p class="mt-2 text-xs text-slate-600">

                Your name as displayed throughout the application.

            </p>

        </div>

        {{-- Email address --}}

        <div class="profile-field-panel rounded-xl border p-4 sm:p-5">

            <x-input-label for="email"
                           :value="__('Email')" />

            <div class="relative mt-2">

                <svg class="profile-input-icon pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.75"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <rect x="3" y="5"
                          width="18" height="14"
                          rx="2"/>

                    <path d="m3 7 9 6 9-6"/>

                </svg>

                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email', $user->email) }}"
                       autocomplete="username"
                       required
                       @error('email')
                           aria-invalid="true"
                           aria-describedby="profile-email-error"
                       @enderror
                       class="profile-input block w-full">

            </div>

            @error('email')

                <div id="profile-email-error"
                     role="alert">

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2"
                    />

                </div>

            @enderror

            <p class="mt-2 text-xs text-slate-600">

                The email address associated with your account.

            </p>

            {{-- Email verification --}}

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

                <div class="profile-verification-notice mt-4 rounded-xl border p-4">

                    <div class="flex items-start gap-3">

                        <svg class="h-5 w-5 shrink-0"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             aria-hidden="true">

                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 8v4 M12 16h.01"/>

                        </svg>

                        <div class="min-w-0">

                            <p class="text-sm font-semibold">

                                {{ __('Your email address is unverified.') }}

                            </p>

                            <button type="submit"
                                    form="send-verification"
                                    class="mt-2 min-h-11 text-left text-sm font-semibold underline underline-offset-4">

                                {{ __('Click here to re-send the verification email.') }}

                            </button>

                        </div>

                    </div>

                    @if (session('status') === 'verification-link-sent')

                        <p role="status"
                           class="mt-3 text-sm font-medium">

                            {{ __('A new verification link has been sent to your email address.') }}

                        </p>

                    @endif

                </div>

            @endif

        </div>

        {{-- Save changes --}}

        <div class="profile-form-footer flex flex-wrap items-center gap-4 border-t pt-5">

            <button type="submit"
                    class="profile-save-button inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-white">

                <svg class="h-5 w-5 shrink-0"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.75"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M4 3h13l4 4v14H3V3z"/>
                    <path d="M7 3v7h10V3 M7 21v-7h10v7"/>

                </svg>

                {{ __('Save') }}

            </button>

            @if (session('status') === 'profile-updated')

                <span role="status"
                      class="profile-success-message inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold">

                    <svg class="h-5 w-5 shrink-0"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 3 3 5-6"/>

                    </svg>

                    {{ __('Saved.') }}

                </span>

            @endif

        </div>

    </form>

</section>
