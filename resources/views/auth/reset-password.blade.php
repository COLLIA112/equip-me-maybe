<x-guest-layout>
    <h1 class="page-title mb-5">Choose a new password</h1>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>


{{-- Password and confirmation fields --}}

<p class="mt-4 text-sm text-slate-600">Use at least 8 characters, including one uppercase letter, one lowercase letter, and one number.</p>

@foreach ([
    'password' => 'Password',
    'password_confirmation' => 'Confirm Password'
] as $field => $label)

    <div class="mt-4"
         x-data="{ showPassword: false }">

        <x-input-label
            for="{{ $field }}"
            :value="__($label)" />

        <div class="password-field-wrapper">

            <input id="{{ $field }}"
                   name="{{ $field }}"
                   type="password"
                   :type="showPassword ? 'text' : 'password'"
                   autocomplete="new-password"
                   spellcheck="false"
                   autocapitalize="none"
                   required
                   @if ($errors->has($field))
                       aria-invalid="true"
                       aria-describedby="{{ $field }}-error"
                   @endif
                   class="password-visibility-input block w-full rounded-xl border-slate-300">

            <button type="button"
                    x-cloak
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Hide {{ strtolower($label) }}' : 'Show {{ strtolower($label) }}'"
                    aria-controls="{{ $field }}"
                    class="password-visibility-toggle">

                {{-- Show password icon --}}

                <svg x-show="!showPassword"
                     width="20"
                     height="20"
                     class="h-5 w-5"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true"
                     focusable="false">

                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                    <circle cx="12" cy="12" r="3"/>

                </svg>

                {{-- Hide password icon --}}

                <svg x-show="showPassword"
                     width="20"
                     height="20"
                     class="h-5 w-5"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true"
                     focusable="false">

                    <path d="M3 3l18 18"/>
                    <path d="M10.5 10.5a2 2 0 0 0 3 3"/>
                    <path d="M9 5.5A11 11 0 0 1 12 5c6.5 0 10 7 10 7a18 18 0 0 1-3 4"/>
                    <path d="M6 6.5C3.5 8.5 2 12 2 12s3.5 7 10 7a10 10 0 0 0 5-1.3"/>

                </svg>

            </button>

        </div>

        <x-input-error
            id="{{ $field }}-error"
            :messages="$errors->get($field)"
            class="mt-2" />

    </div>

@endforeach


        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
