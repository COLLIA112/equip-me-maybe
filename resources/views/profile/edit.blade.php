
<x-app-layout>

    @php
        $initials = collect(
            preg_split('/\s+/u', trim($user->name))
        )->filter()
          ->take(2)
          ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
          ->implode('');
    @endphp

    <x-slot name="header">

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">
                    Personal Workspace
                </p>

                <h1 class="page-title">
                    {{ __('Profile') }}
                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    Manage your personal information, password and account settings.
                </p>

            </div>

            <a href="{{ route('dashboard') }}"
               class="reservation-action-secondary inline-flex min-h-11 items-center gap-2 rounded-xl border px-4 py-2 text-sm font-semibold">

                <svg class="h-4 w-4"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M19 12H5 M12 5l-7 7 7 7"/>

                </svg>

                Back to dashboard

            </a>

        </div>

    </x-slot>

    <div class="profile-page space-y-6">

        {{-- PROFILE BANNER --}}

        <section class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8"
                 aria-labelledby="profile-summary-heading">

            <div class="dashboard-hero-decoration"
                 aria-hidden="true">
            </div>

            <div class="relative flex flex-wrap items-center gap-6">

                <div class="profile-hero-avatar flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl text-4xl font-bold"
                     role="img"
                     aria-label="{{ $user->name }} initials avatar">

                    {{ $initials }}

                </div>

                <div class="min-w-0 flex-1">

                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-100">
                        My account
                    </p>

                    <h2 id="profile-summary-heading"
                        class="mt-2 break-words text-3xl font-bold text-white">

                        {{ $user->name }}

                    </h2>

                    <p class="mt-2 break-words text-sm text-blue-100">

                        {{ $user->email }}

                    </p>

                    <span class="mt-4 inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">

                        <svg class="h-4 w-4"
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

                        Equip Me Maybe account

                    </span>

                </div>

                <div class="hidden lg:block"
                     aria-hidden="true">

                    <svg viewBox="0 0 140 140"
                         class="h-32 w-32"
                         fill="none">

                        <circle cx="70" cy="70" r="65"
                                fill="white"
                                fill-opacity=".06"/>

                        <circle cx="70" cy="48" r="24"
                                fill="#93C5FD"/>

                        <path d="M25 120v-9a45 45 0 0 1 90 0v9Z"
                              fill="#60A5FA"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <circle cx="109" cy="102" r="24"
                                fill="#EFF6FF"/>

                        <path d="m98 102 7 7 15-16"
                              stroke="#1D4ED8"
                              stroke-width="4"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                    </svg>

                </div>

            </div>

        </section>

        {{-- ACCOUNT SETTINGS LAYOUT --}}

        <div class="grid items-start gap-6 xl:grid-cols-[15rem_minmax(0,1fr)]">

            {{-- Settings shortcuts --}}

            <x-card class="profile-navigation">

                <nav aria-label="Account settings">

                    <h2 class="mb-4 text-xs font-bold uppercase tracking-wider text-slate-600">

                        Account settings

                    </h2>

                    <ul class="space-y-2">

                        <li>

                            <a href="#profile-information"
                               class="profile-navigation-link flex min-h-11 items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold">

                                <svg class="h-5 w-5 shrink-0"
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

                                Personal information

                            </a>

                        </li>

                        <li>

                            <a href="#profile-security"
                               class="profile-navigation-link flex min-h-11 items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold">

                                <svg class="h-5 w-5 shrink-0"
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

                                </svg>

                                Password and security

                            </a>

                        </li>

                        <li>
                            <a href="#profile-display-settings"
                               class="profile-navigation-link flex min-h-11 items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold">
                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="13" rx="2"/>
                                    <path d="M8 21h8 M12 17v4"/>
                                </svg>
                                Display settings
                            </a>
                        </li>

                        <li>

                            <a href="#profile-danger-zone"
                               class="profile-navigation-link profile-danger-link flex min-h-11 items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold">

                                <svg class="h-5 w-5 shrink-0"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                                </svg>

                                Danger zone

                            </a>

                        </li>

                    </ul>

                </nav>

            </x-card>

            {{-- Account settings panels --}}

            <div class="min-w-0 space-y-6">

                <x-card id="profile-information"
                        class="profile-settings-card">

                    @include('profile.partials.update-profile-information-form')

                </x-card>

                <x-card id="profile-security"
                        class="profile-settings-card">

                    @include('profile.partials.update-password-form')

                </x-card>

                <x-card id="profile-display-settings"
                        class="profile-settings-card">
                    <section aria-labelledby="profile-display-heading">
                        <h2 id="profile-display-heading" class="text-xl font-bold text-slate-950">Display settings</h2>
                        <p class="mt-2 text-sm text-slate-600">Personalize your appearance and equipment list preferences.</p>

                        @php
                            $preferences = $user->preferences ?? [];
                            $theme = in_array($preferences['theme'] ?? 'system', ['light', 'dark', 'system'], true)
                                ? ($preferences['theme'] ?? 'system') : 'system';
                        @endphp

                        <form method="POST" action="{{ route('preferences.update') }}" id="display-preferences-form" class="mt-6 space-y-5">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="display-theme" class="block text-sm font-semibold">Color theme</label>
                                <select id="display-theme" name="theme" class="mt-2 min-h-11 w-full rounded-xl border-slate-300 text-base sm:text-sm">
                                    @foreach (['system' => 'Use device setting', 'light' => 'Light', 'dark' => 'Dark'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('theme', $theme) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('theme')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <input type="hidden" name="remember_filters" value="0">
                            <label class="flex min-h-11 items-center gap-3 text-sm">
                                <input type="checkbox" name="remember_filters" value="1" @checked(old('remember_filters', $preferences['remember_filters'] ?? true)) class="shrink-0 rounded border-slate-300">
                                <span>Remember my sort and filter choices</span>
                            </label>
                            @error('remember_filters')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <p id="display-preferences-status" role="status" aria-live="polite" class="text-sm text-slate-600">Changes are saved automatically.</p>
                            <noscript>
                                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white">
                                    Save preferences
                                </button>
                            </noscript>
                        </form>
                        <script>
                            (() => {
                                const form = document.getElementById('display-preferences-form');
                                const theme = form.elements.namedItem('theme');
                                const remember = form.querySelector('input[type="checkbox"][name="remember_filters"]');
                                const status = document.getElementById('display-preferences-status');
                                const root = document.documentElement;
                                let saved = { theme: root.dataset.theme || 'system', remember: remember.checked };
                                let saving = false;

                                const applyTheme = (value) => {
                                    root.dataset.theme = value;
                                    root.classList.toggle('dark', value === 'dark' ||
                                        (value === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches));
                                };

                                const save = async () => {
                                    if (saving) return;
                                    const requested = { theme: theme.value, remember: remember.checked };
                                    const body = new FormData(form);
                                    body.set('remember_filters', requested.remember ? '1' : '0');
                                    saving = true;
                                    theme.disabled = true;
                                    remember.disabled = true;
                                    form.setAttribute('aria-busy', 'true');
                                    status.textContent = 'Saving preferences…';
                                    applyTheme(requested.theme);
                                    try {
                                        const response = await fetch(form.action, {
                                            method: 'POST',
                                            headers: { 'Accept': 'application/json' },
                                            credentials: 'same-origin',
                                            body
                                        });
                                        if (!response.ok || response.redirected) throw new Error('Save failed');
                                        const data = await response.json();
                                        if (data.theme !== requested.theme || data.remember_filters !== requested.remember) {
                                            throw new Error('Unexpected response');
                                        }
                                        saved = requested;
                                        status.textContent = 'Preferences saved automatically.';
                                    } catch (error) {
                                        theme.value = saved.theme;
                                        remember.checked = saved.remember;
                                        applyTheme(saved.theme);
                                        status.textContent = 'Could not save preferences. Please try again.';
                                    } finally {
                                        saving = false;
                                        theme.disabled = false;
                                        remember.disabled = false;
                                        form.removeAttribute('aria-busy');
                                    }
                                };

                                form.addEventListener('change', save);
                                form.addEventListener('submit', (event) => {
                                    event.preventDefault();
                                    save();
                                });
                            })();
                        </script>
                    </section>
                </x-card>

                <x-card id="profile-danger-zone"
                        class="profile-settings-card profile-danger-card">

                    @include('profile.partials.delete-user-form')

                </x-card>

            </div>

        </div>

    </div>

</x-app-layout>
