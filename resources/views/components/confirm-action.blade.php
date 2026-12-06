
<dialog
    id="confirm-action"
    x-data="confirmation"
    aria-modal="true"
    aria-labelledby="confirm-action-title"
    aria-describedby="confirm-action-text"
    @click.self="cancel()"
    @cancel.prevent="cancel()"
    @close="reset()"
    class="ui-confirm-dialog confirm-redesign m-auto w-[calc(100%-2rem)] max-w-md overflow-y-auto rounded-2xl border p-6 shadow-xl">

    <div class="confirm-header">

        <div class="confirm-symbol" aria-hidden="true">

            <svg width="28"
                 height="28"
                 class="h-7 w-7 shrink-0"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 focusable="false">

                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4M12 16h.01"/>

            </svg>

        </div>

        <button type="button"
                @click="cancel()"
                aria-label="Close confirmation dialog"
                class="confirm-close inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg">

            <svg width="20"
                 height="20"
                 class="h-5 w-5"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 aria-hidden="true"
                 focusable="false">

                <path d="M6 6l12 12M18 6 6 18"/>

            </svg>

        </button>

    </div>

    <div class="confirm-content">

        <h2 id="confirm-action-title">
            Confirm action
        </h2>

        <p id="confirm-action-text"
           x-text="message">
        </p>

        <div class="confirm-information">

            <svg width="18"
                 height="18"
                 class="h-5 w-5 shrink-0"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 aria-hidden="true">

                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v5M12 7h.01"/>

            </svg>

            <p>
                Review the details before continuing.
                Select Go back to cancel this action.
            </p>

        </div>

    </div>

    <div class="confirm-actions">

        <button type="button"
                autofocus
                @click="cancel()"
                class="confirm-cancel-button">

            Go back

        </button>

        <button type="button"
                @click="confirm()"
                class="confirm-primary-button">

            Confirm

        </button>

    </div>

</dialog>
