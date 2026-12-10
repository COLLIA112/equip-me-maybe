
<x-guest-layout>

    {{-- Registration introduction --}}

    <div class="mb-7">

        <span class="auth-heading-icon mb-5 flex h-14 w-14 items-center justify-center rounded-2xl"
              aria-hidden="true">

            <svg class="h-7 w-7"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.75"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <circle cx="9" cy="7" r="4"/>
                <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                <path d="M20 8v6 M17 11h6"/>

            </svg>

        </span>

        <p class="auth-eyebrow mb-2 text-xs font-bold uppercase tracking-widest">

            Join the workspace

        </p>

        <h1 class="auth-title page-title">

            Create an account

        </h1>

        <p class="auth-muted mt-2 text-sm leading-relaxed">

            Register as a student borrower and start exploring
            laboratory equipment.

        </p>

    </div>

    {{-- REGISTRATION FORM --}}

    <form method="POST"
          action="{{ route('register') }}"
          class="space-y-5">

        @csrf

        {{-- Full name --}}

        <div>

            <label for="name"
                   class="auth-label mb-2 block text-sm font-semibold">

                {{ __('Name') }}

            </label>

            <div class="auth-input-wrapper relative">

                <svg class="auth-input-icon pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2"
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
                       type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter your full name"
                       autocomplete="name"
                       @error('name')
                           aria-invalid="true"
                           aria-describedby="name-error"
                       @enderror
                       required
                       autofocus
                       class="auth-input w-full">

            </div>

            @error('name')

                <div id="name-error" role="alert">

                    <x-input-error
                        :messages="$errors->get('name')"
                        class="mt-2"
                    />

                </div>

            @enderror

        </div>

        {{-- Email address --}}

        <div>

            <label for="email"
                   class="auth-label mb-2 block text-sm font-semibold">

                {{ __('Email') }}

            </label>

            <div class="auth-input-wrapper relative">

                <svg class="auth-input-icon pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2"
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
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Enter your email address"
                       autocomplete="username"
                       @error('email')
                           aria-invalid="true"
                           aria-describedby="email-error"
                       @enderror
                       required
                       class="auth-input w-full">

            </div>

            @error('email')

                <div id="email-error" role="alert">

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2"
                    />

                </div>

            @enderror

        </div>

        {{-- Password and confirmation --}}

        <p class="mb-3 text-sm text-slate-600">Use at least 8 characters, including one uppercase letter, one lowercase letter, and one number.</p>

        @foreach ([
            [
                'id' => 'password',
                'label' => 'Password',
                'placeholder' => 'Create a password',
            ],
            [
                'id' => 'password_confirmation',
                'label' => 'Confirm Password',
                'placeholder' => 'Confirm your password',
            ],
        ] as $field)

            <div x-data="{ showPassword: false }">

                <label for="{{ $field['id'] }}"
                       class="auth-label mb-2 block text-sm font-semibold">

                    {{ __($field['label']) }}

                </label>

                <div class="auth-input-wrapper relative">

                    <svg class="auth-input-icon pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <rect x="4" y="10"
                              width="16" height="11"
                              rx="2"/>

                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        <path d="M12 14v3"/>

                    </svg>

                    <input id="{{ $field['id'] }}"
                           type="password"
                           :type="showPassword ? 'text' : 'password'"
                           name="{{ $field['id'] }}"
                           placeholder="{{ $field['placeholder'] }}"
                           autocomplete="new-password"
                           @if ($errors->has($field['id']))
                               aria-invalid="true"
                               aria-describedby="{{ $field['id'] }}-error"
                           @endif
                           required
                           class="auth-input auth-password-input w-full">

                    <button type="button"
                            x-cloak
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Hide {{ strtolower($field['label']) }}' : 'Show {{ strtolower($field['label']) }}'"
                            aria-controls="{{ $field['id'] }}"
                            class="auth-password-toggle">

                        <svg x-show="!showPassword"
                             class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>

                        </svg>

                        <svg x-show="showPassword"
                             class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M3 3l18 18"/>
                            <path d="M10 5.2A10 10 0 0 1 12 5c6.5 0 10 7 10 7a16 16 0 0 1-3 4"/>
                            <path d="M6 6C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 5-1.5"/>

                        </svg>

                    </button>

                </div>

                @if ($errors->has($field['id']))

                    <div id="{{ $field['id'] }}-error"
                         role="alert">

                        <x-input-error
                            :messages="$errors->get($field['id'])"
                            class="mt-2"
                        />

                    </div>

                @endif

            </div>

        @endforeach

        {{-- Account information --}}

        <div class="auth-information flex items-start gap-3 rounded-xl border p-4">

            <svg class="mt-0.5 h-5 w-5 shrink-0"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.75"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v5 M12 8h.01"/>

            </svg>

            <div class="min-w-0">

                <p class="text-sm font-bold">

                    Student borrower account

                </p>

                <p class="mt-1 text-xs leading-relaxed">

                    Use your account to browse equipment, request
                    reservations and track your borrowing activity.

                </p>

            </div>

        </div>

        {{-- Submit registration --}}

        <button type="submit"
                class="auth-submit-button flex min-h-12 w-full items-center justify-center gap-3 rounded-xl px-5 py-3 text-sm font-bold">

            {{ __('Register') }}

            <svg class="h-5 w-5 shrink-0"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M5 12h14 M12 5l7 7-7 7"/>

            </svg>

        </button>

    </form>

    {{-- Existing account shortcut --}}

    <div class="auth-divider mt-7 border-t pt-6">

        <p class="auth-muted text-center text-sm">

            {{ __('Already registered?') }}

        </p>

        <a href="{{ route('login') }}"
           class="auth-secondary-button mt-3 flex min-h-12 w-full items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold">

            <svg class="h-5 w-5"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.75"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M10 17l5-5-5-5 M15 12H3"/>
                <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>

            </svg>

            Sign in instead

        </a>

    </div>

</x-guest-layout>
