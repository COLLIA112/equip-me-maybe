
<section aria-labelledby="profile-delete-heading"
         class="space-y-5">

    <header class="flex items-start gap-4">

        <span class="profile-danger-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
              aria-hidden="true">

            <svg class="h-6 w-6"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.75"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M12 3 2 21h20L12 3z"/>
                <path d="M12 9v4 M12 17h.01"/>

            </svg>

        </span>

        <div class="min-w-0">

            <p class="profile-danger-text mb-1 text-xs font-bold uppercase tracking-widest">

                Danger zone

            </p>

            <h2 id="profile-delete-heading"
                class="text-xl font-bold text-slate-950">

                {{ __('Delete Account') }}

            </h2>

            <p class="mt-2 text-sm leading-relaxed text-slate-600">

                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}

            </p>

        </div>

    </header>

    <div class="profile-danger-notice rounded-xl border p-4">

        <p class="text-sm font-bold">

            Permanent account deletion

        </p>

        <p class="mt-2 text-sm leading-relaxed">

            This action cannot be undone. Your password is required to confirm your identity.

        </p>

    </div>

    {{-- Open account deletion confirmation --}}

    <button type="button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="profile-delete-button inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border px-5 py-3 text-sm font-semibold">

        <svg class="h-5 w-5 shrink-0"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.75"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true">

            <path d="M3 6h18 M8 6V3h8v3 M5 6l1 15h12l1-15 M10 10v7 M14 10v7"/>

        </svg>

        {{ __('Delete Account') }}

    </button>

    {{-- Confirmation modal --}}

    <x-modal name="confirm-user-deletion"
             :show="$errors->userDeletion->isNotEmpty()"
             label="Confirm account deletion"
             focusable>

        <form method="post"
              action="{{ route('profile.destroy') }}"
              class="profile-delete-dialog p-5 sm:p-7">

            @csrf
            @method('delete')

            <span class="profile-danger-icon mb-5 flex h-14 w-14 items-center justify-center rounded-2xl"
                  aria-hidden="true">

                <svg class="h-7 w-7"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.75"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M12 3 2 21h20L12 3z"/>
                    <path d="M12 9v4 M12 17h.01"/>

                </svg>

            </span>

            <h2 class="text-xl font-bold text-slate-950">

                {{ __('Are you sure you want to delete your account?') }}

            </h2>

            <p class="mt-3 text-sm leading-relaxed text-slate-600">

                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}

            </p>

            <div class="mt-6">

                <x-input-label for="password"
                               :value="__('Password')" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    class="mt-2 block min-h-12 w-full rounded-xl"
                    placeholder="{{ __('Password') }}"
                    :aria-invalid="$errors->userDeletion->has('password') ? 'true' : 'false'"
                    aria-describedby="delete-password-help"
                    required
                />

                <div id="delete-password-help">

                    <x-input-error
                        :messages="$errors->userDeletion->get('password')"
                        class="mt-2"
                    />

                    <p class="mt-2 text-xs text-slate-600">

                        Enter your current password to confirm account deletion.

                    </p>

                </div>

            </div>

            <div class="profile-form-footer mt-6 flex flex-wrap justify-end gap-3 border-t pt-5">

                <button type="button"
                        x-data=""
                        x-on:click="$dispatch('close')"
                        autofocus
                        class="reservation-action-secondary inline-flex min-h-11 items-center justify-center rounded-xl border px-5 py-3 text-sm font-semibold">

                    {{ __('Cancel') }}

                </button>

                <button type="submit"
                        class="profile-confirm-delete inline-flex min-h-11 items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white">

                    {{ __('Delete Account') }}

                </button>

            </div>

        </form>

    </x-modal>

</section>
