
<x-guest-layout>

    {{-- Login introduction --}}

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

                <path d="M10 17l5-5-5-5 M15 12H3"/>
                <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>

            </svg>

        </span>

        <p class="auth-eyebrow mb-2 text-xs font-bold uppercase tracking-widest">

            Account access

        </p>

        <h1 class="auth-title page-title">

            Welcome back!

        </h1>

        <p class="auth-muted mt-2 text-sm leading-relaxed">

            Sign in to your Equip Me Maybe account.

        </p>

    </div>

    {{-- Session status --}}

    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    {{-- LOGIN FORM --}}

    <form method="POST"
          action="{{ route('login') }}"
          class="space-y-5">

        @csrf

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
                       placeholder="Enter your email"
                       autocomplete="username"
                       @error('email')
                           aria-invalid="true"
                           aria-describedby="email-error"
                       @enderror
                       required
                       autofocus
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

        {{-- Password --}}

        <div x-data="{ showPassword: false }">

            <label for="password"
                   class="auth-label mb-2 block text-sm font-semibold">

                {{ __('Password') }}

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

                <input id="password"
                       type="password"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       placeholder="Enter your password"
                       autocomplete="current-password"
                       @error('password')
                           aria-invalid="true"
                           aria-describedby="password-error"
                       @enderror
                       required
                       class="auth-input auth-password-input w-full">

                <button type="button"
                        x-cloak
                        @click="showPassword = !showPassword"
                        :aria-label="showPassword ? 'Hide password' : 'Show password'"
                        aria-controls="password"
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

            @error('password')

                <div id="password-error" role="alert">

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2"
                    />

                </div>

            @enderror

        </div>

        {{-- Remember me and password reset --}}

        <div class="flex flex-wrap items-center justify-between gap-3">

            <label for="remember_me"
                   class="flex min-h-11 cursor-pointer items-center gap-2">

                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       class="auth-checkbox h-5 w-5 rounded"
                       @checked(old('remember'))>

                <span class="auth-muted text-sm">

                    {{ __('Remember me') }}

                </span>

            </label>

            @if (Route::has('password.request'))

                <a href="{{ route('password.request') }}"
                   class="auth-link inline-flex min-h-11 items-center text-sm font-semibold">

                    {{ __('Forgot your password?') }}

                </a>

            @endif

        </div>

        {{-- Submit button --}}

        <button type="submit"
                class="auth-submit-button flex min-h-12 w-full items-center justify-center gap-3 rounded-xl px-5 py-3 text-sm font-bold">

            {{ __('Log in') }}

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

    {{-- Registration shortcut --}}

    <div class="auth-divider mt-7 border-t pt-6">

        <p class="auth-muted text-center text-sm">

            New student borrower?

        </p>

        <a href="{{ route('register') }}"
           class="auth-secondary-button mt-3 flex min-h-12 w-full items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold">

            <svg class="h-5 w-5"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.75"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <circle cx="9" cy="7" r="4"/>
                <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                <path d="M20 8v6 M17 11h6"/>

            </svg>

            Create an account

        </a>

    </div>

</x-guest-layout>
