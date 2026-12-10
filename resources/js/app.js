
import './bootstrap';
import './qol';
import './reservation-dates';
import './shell';
import './counter-scanner';
import './document-downloads';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// ==========================================
// Responsive Workspace Navigation
// ==========================================


Alpine.data('workspaceNavigation', () => ({
    sidebar: false,
    previousOverflow: '',

    openMenu() {
        if (this.sidebar) return;

        this.previousOverflow = document.body.style.overflow;
        this.sidebar = true;

        document.body.style.overflow = 'hidden';

        this.$nextTick(() => {
            this.$refs.closeMenu?.focus();
        });
    },

    closeMenu(restoreFocus = true) {
        if (!this.sidebar) return;

        this.sidebar = false;

        document.body.style.overflow = this.previousOverflow;

        this.$nextTick(() => {
            if (restoreFocus && this.$refs.openMenu?.offsetWidth) {
                this.$refs.openMenu.focus();
            }
        });
    },

    resetOnDesktop() {
        if (
            this.sidebar &&
            window.matchMedia('(min-width: 1024px)').matches
        ) {
            this.closeMenu(false);
        }
    },

    trapNavigationFocus(event) {
        if (!this.sidebar || event.key !== 'Tab') {
            return;
        }

        const sidebar = this.$refs.navigationSidebar;

        if (!sidebar) return;

        const focusable = Array.from(
            sidebar.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex="0"]'
            )
        ).filter(element =>
            element.getClientRects().length > 0 &&
            !element.closest('[inert]')
        );

        if (!focusable.length) {
            event.preventDefault();
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        const active = document.activeElement;

        if (event.shiftKey &&
            (active === first || !sidebar.contains(active))) {
            event.preventDefault();
            last.focus();
        } else if (
            !event.shiftKey &&
            (active === last || !sidebar.contains(active))
        ) {
            event.preventDefault();
            first.focus();
        }
    },

    destroy() {
        if (this.sidebar) {
            document.body.style.overflow = this.previousOverflow;
        }
    },
}));


// ==========================================
// Accessible Confirmation and Form Feedback
// ==========================================

Alpine.data('confirmation', () => ({
    dialog: null,
    form: null,
    submitter: null,
    message: '',
    submitListener: null,
    pageShowListener: null,

    init() {
        this.dialog = this.$el;

        this.submitListener = (event) => {
            this.handleSubmit(event);
        };

        this.pageShowListener = () => {
            this.resetSubmittingForms();
        };

        document.addEventListener(
            'submit',
            this.submitListener
        );

        window.addEventListener(
            'pageshow',
            this.pageShowListener
        );
    },

    destroy() {
        document.removeEventListener(
            'submit',
            this.submitListener
        );

        window.removeEventListener(
            'pageshow',
            this.pageShowListener
        );
    },

    handleSubmit(event) {
        const form = event.target;

        if (
            event.defaultPrevented ||
            !(form instanceof HTMLFormElement) ||
            form.method.toLowerCase() !== 'post'
        ) {
            return;
        }

        // Prevent duplicate submissions.

        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        // Request confirmation when required.

        if (
            form.dataset.confirm &&
            form.dataset.confirmed !== 'true'
        ) {
            event.preventDefault();

            if (this.dialog.open) {
                return;
            }

            this.form = form;
            this.submitter = event.submitter;
            this.message = form.dataset.confirm;

            this.$nextTick(() => {
                if (!this.dialog.open) {
                    this.dialog.showModal();
                }
            });

            return;
        }

        delete form.dataset.confirmed;

        // Wait until other submission handlers have run.

        queueMicrotask(() => {
            if (!event.defaultPrevented) {
                this.markSubmitting(form);
            }
        });
    },

    markSubmitting(form) {
        if (form.dataset.submitting === 'true') {
            return;
        }

        form.dataset.submitting = 'true';
        form.setAttribute('aria-busy', 'true');

        Array.from(form.elements).forEach((control) => {
            if (
                control.type !== 'submit' ||
                control.disabled
            ) {
                return;
            }

            control.setAttribute(
                'data-submitting-control',
                ''
            );

            if (control.hasAttribute('aria-disabled')) {
                control.dataset.previousAriaDisabled =
                    control.getAttribute('aria-disabled');
            }

            control.setAttribute('aria-disabled', 'true');

            control.classList.add(
                'cursor-wait',
                'opacity-70'
            );
        });

        const status = document.getElementById(
            'submission-status'
        );

        if (status) {
    const message = status.querySelector(
        '#submission-message'
    );

    status.hidden = false;

    if (message) {
        message.textContent =
            'Please wait while we complete your request.';
    } else {
        status.textContent =
            'Processing your request. Please wait.';
    }
}
    },

    resetSubmittingForms() {
        document.querySelectorAll(
            'form[data-submitting]'
        ).forEach((form) => {

            delete form.dataset.submitting;
            delete form.dataset.confirmed;

            form.removeAttribute('aria-busy');

            Array.from(form.elements).forEach((control) => {
                if (
                    !control.hasAttribute(
                        'data-submitting-control'
                    )
                ) {
                    return;
                }

                control.removeAttribute(
                    'data-submitting-control'
                );

                if (
                    control.hasAttribute(
                        'data-previous-aria-disabled'
                    )
                ) {
                    control.setAttribute(
                        'aria-disabled',
                        control.dataset.previousAriaDisabled
                    );

                    delete control.dataset.previousAriaDisabled;
                } else {
                    control.removeAttribute('aria-disabled');
                }

                control.classList.remove(
                    'cursor-wait',
                    'opacity-70'
                );
            });
        });

        const status = document.getElementById(
            'submission-status'
        );

        if (status) {
    const message = status.querySelector(
        '#submission-message'
    );

    status.hidden = true;

    if (message) {
        message.textContent = '';
    } else {
        status.textContent = '';
    }
}
    },

    confirm() {
        const form = this.form;
        const submitter = this.submitter;

        if (
            !(form instanceof HTMLFormElement) ||
            !form.isConnected
        ) {
            this.cancel();
            return;
        }

        if (this.dialog.open) {
            this.dialog.close();
        }

        form.dataset.confirmed = 'true';

        try {
            if (
                submitter &&
                submitter.form === form &&
                !submitter.disabled
            ) {
                form.requestSubmit(submitter);
            } else {
                form.requestSubmit();
            }
        } finally {
            delete form.dataset.confirmed;
        }
    },

    cancel() {
        if (this.dialog.open) {
            this.dialog.close();
        }
    },

    reset() {
        this.form = null;
        this.submitter = null;
        this.message = '';
    },
}));

Alpine.start();
