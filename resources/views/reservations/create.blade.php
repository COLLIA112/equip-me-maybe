
<x-app-layout>

    @php
        $packageIcon = 'M12 3 3 8l9 5 9-5-9-5z M3 8v8l9 5 9-5V8 M12 13v8';

        $calendarIcon = 'M8 2v4 M16 2v4 M3 10h18 M3 4h18v17H3z';

        $documentIcon = 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z M14 2v6h6 M8 13h8 M8 17h8';
    @endphp

    <x-slot name="header">

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">
                    New Reservation
                </p>

                <h1 class="page-title">
                    {{ isset($prefill) ? 'Reserve again: ' : 'Reserve ' }}
                    {{ $equipment->name }}
                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    Choose your preferred borrowing and return schedule.
                </p>

            </div>

            <x-badge :status="$equipment->status" />

        </div>

    </x-slot>

    <div class="reservation-create-page space-y-6">

        {{-- Back navigation --}}

        <a href="{{ route('equipment.show', $equipment) }}"
           class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-blue-700 underline underline-offset-4">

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

            Back to equipment details

        </a>

        {{-- Booking introduction --}}

        <section aria-labelledby="booking-welcome-heading"
                 class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8">

            <div class="dashboard-hero-decoration"
                 aria-hidden="true">
            </div>

            <div class="relative flex items-center justify-between gap-5">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-100">
                        Equipment booking
                    </p>

                    <h2 id="booking-welcome-heading"
                        class="mt-3 text-2xl font-bold text-white sm:text-3xl">

                        Plan your next project.

                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100">

                        Choose a borrowing schedule, review the existing bookings
                        and submit your request for approval.

                    </p>

                </div>

                <div class="hidden shrink-0 sm:block"
                     aria-hidden="true">

                    <svg viewBox="0 0 140 120"
                         class="h-28 w-36"
                         fill="none"
                         focusable="false">

                        <circle cx="70" cy="60" r="55"
                                fill="white"
                                fill-opacity=".07"/>

                        <rect x="15" y="22"
                              width="90" height="82"
                              rx="12"
                              fill="#1E3A8A"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <path d="M15 48h90 M38 14v20 M82 14v20"
                              stroke="#DBEAFE"
                              stroke-width="4"
                              stroke-linecap="round"/>

                        <rect x="28" y="61"
                              width="16" height="13"
                              rx="3"
                              fill="#60A5FA"/>

                        <rect x="52" y="61"
                              width="16" height="13"
                              rx="3"
                              fill="#DBEAFE"/>

                        <rect x="76" y="61"
                              width="16" height="13"
                              rx="3"
                              fill="#60A5FA"/>

                        <rect x="28" y="82"
                              width="16" height="13"
                              rx="3"
                              fill="#60A5FA"/>

                        <circle cx="103" cy="90"
                                r="28"
                                fill="#DBEAFE"/>

                        <path d="m90 90 9 9 17-19"
                              stroke="#1D4ED8"
                              stroke-width="4"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                    </svg>

                </div>

            </div>

        </section>

        {{-- Booking process --}}

        <section aria-label="Reservation process">

            <ol class="booking-process grid gap-3 sm:grid-cols-3">

                @foreach ([
                    [
                        'number' => '01',
                        'title' => 'Choose schedule',
                        'description' => 'Set your borrowing and return dates.',
                    ],
                    [
                        'number' => '02',
                        'title' => 'Submit request',
                        'description' => 'Send your reservation for review.',
                    ],
                    [
                        'number' => '03',
                        'title' => 'Await approval',
                        'description' => 'Track the decision in My Reservations.',
                    ],
                ] as $step)

                    <li class="booking-process-step flex items-start gap-3 rounded-xl border p-4"
                        @if ($loop->first) aria-current="step" @endif>

                        <span class="booking-step-number flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-sm font-bold"
                              aria-hidden="true">

                            {{ $step['number'] }}

                        </span>

                        <div class="min-w-0">

                            <p class="text-sm font-bold text-slate-950">
                                {{ $step['title'] }}
                            </p>

                            <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                {{ $step['description'] }}
                            </p>

                        </div>

                    </li>

                @endforeach

            </ol>

        </section>

        {{-- Main booking layout --}}

        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">

            {{-- Reservation form --}}

            <x-card class="booking-form-card">

                <section aria-labelledby="booking-form-heading">

                    <div class="mb-6 flex items-start gap-3">

                        <span class="reservation-panel-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                              aria-hidden="true">

                            <svg class="h-6 w-6"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.75"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="{{ $calendarIcon }}"/>

                            </svg>

                        </span>

                        <div class="min-w-0">

                            <h2 id="booking-form-heading"
                                class="text-xl font-bold text-slate-950">

                                Reservation schedule

                            </h2>

                            <p class="mt-1 text-sm text-slate-600">

                                Complete the required fields to submit your reservation.

                            </p>

                        </div>

                    </div>

                    <form method="POST"
                          action="{{ route('reservations.store', $equipment) }}"
                          class="space-y-6"
                          data-reservation-dates
                          data-reservation-timezone="{{ config('app.display_timezone') }}">

                        @csrf

                        {{-- Start date --}}

                        <div class="booking-field-panel rounded-xl border p-4 sm:p-5">

                            <div class="mb-4 flex items-start gap-3">

                                <span class="booking-step-number flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-sm font-bold"
                                      aria-hidden="true">

                                    1

                                </span>

                                <div>

                                    <h3 class="text-base font-bold text-slate-950">

                                        Borrowing schedule

                                    </h3>

                                    <p class="mt-1 text-xs text-slate-600">

                                        When do you need the equipment?

                                    </p>

                                </div>

                            </div>

                            <label for="starts_at"
                                   class="mb-2 block text-sm font-semibold">

                                Start date and time
                                <span class="text-xs text-slate-600">(required)</span>

                            </label>

                            <input type="datetime-local"
                                   id="starts_at"
                                   name="starts_at"
                                   value="{{ old('starts_at', $prefill['starts_at'] ?? '') }}"
                                   min="{{ \App\Support\ScheduleTime::localNow()->addMinute()->startOfMinute()->format('Y-m-d\TH:i') }}"
                                   aria-describedby="reservation-date-help reservation-conflict @error('starts_at') starts_at-error @enderror"
                                   @error('starts_at') aria-invalid="true" @enderror
                                   required
                                   class="booking-datetime-input min-h-12 min-w-0 w-full rounded-xl border-slate-300 text-base tabular-nums">

                            @error('starts_at')

                                <p id="starts_at-error"
                                   role="alert"
                                   class="mt-2 text-sm font-medium text-red-700">

                                    {{ $message }}

                                </p>

                            @enderror

                        </div>

                        {{-- End date --}}

                        <div class="booking-field-panel rounded-xl border p-4 sm:p-5">

                            <div class="mb-4 flex items-start gap-3">

                                <span class="booking-step-number flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-sm font-bold"
                                      aria-hidden="true">

                                    2

                                </span>

                                <div>

                                    <h3 class="text-base font-bold text-slate-950">

                                        Return schedule

                                    </h3>

                                    <p class="mt-1 text-xs text-slate-600">

                                        When will you return the equipment?

                                    </p>

                                </div>

                            </div>

                            <label for="ends_at"
                                   class="mb-2 block text-sm font-semibold">

                                End date and time
                                <span class="text-xs text-slate-600">(required)</span>

                            </label>

                            <input type="datetime-local"
                                   id="ends_at"
                                   name="ends_at"
                                   value="{{ old('ends_at', $prefill['ends_at'] ?? '') }}"
                                   min="{{ \App\Support\ScheduleTime::localNow()->addMinute()->startOfMinute()->format('Y-m-d\TH:i') }}"
                                   aria-describedby="reservation-date-help reservation-conflict @error('ends_at') ends_at-error @enderror"
                                   @error('ends_at') aria-invalid="true" @enderror
                                   required
                                   class="booking-datetime-input min-h-12 min-w-0 w-full rounded-xl border-slate-300 text-base tabular-nums">

                            @error('ends_at')

                                <p id="ends_at-error"
                                   role="alert"
                                   class="mt-2 text-sm font-medium text-red-700">

                                    {{ $message }}

                                </p>

                            @enderror

                        </div>

                        {{-- Schedule information --}}

                        <div class="booking-information rounded-xl border border-blue-200 bg-blue-50 p-4">

                            <div class="flex items-start gap-3">

                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-700"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 11v5 M12 8h.01"/>

                                </svg>

                                <div class="min-w-0">

                                    <h3 class="text-sm font-bold text-blue-800">

                                        Schedule information

                                    </h3>

                                    <p id="reservation-date-help"
                                       class="mt-1 text-sm leading-relaxed text-slate-700">

                                        Times are shown in {{ config('app.display_timezone') }}.
                                        End defaults to one hour after start.
                                        Reservation times are checked again when you submit.

                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- Conflict detection --}}

                        <p id="reservation-conflict"
                           role="status"
                           aria-live="polite"
                           class="hidden rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm leading-relaxed tabular-nums text-amber-900">
                        </p>

                        @php
                            $bookingWindows = $booked->map(fn ($booking) => [
                                'start' => \App\Support\ScheduleTime::toLocal($booking->starts_at)->format('Y-m-d\TH:i'),
                                'end' => \App\Support\ScheduleTime::toLocal($booking->ends_at)->format('Y-m-d\TH:i'),
                                'label' => \App\Support\ScheduleTime::toLocal($booking->starts_at)->format('M j, Y g:i A')
                                    .' to '.
                                    \App\Support\ScheduleTime::toLocal($booking->ends_at)->format('M j, Y g:i A')
                            ])->values();
                        @endphp

                        <script type="application/json" data-booked-windows>
                            @json($bookingWindows)
                        </script>

                        {{-- Faculty class session --}}

                        @if (auth()->user()->hasRole(\App\Enums\Role::Faculty))

                            <div class="booking-faculty-panel rounded-xl border p-4 sm:p-5">

                                <div class="mb-3 flex items-center gap-3">

                                    <span class="booking-faculty-icon flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
                                          aria-hidden="true">

                                        <svg class="h-5 w-5"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.75"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="m2 9 10-5 10 5-10 5-10-5z"/>
                                            <path d="M6 11v6c4 3 8 3 12 0v-6"/>
                                            <path d="M22 9v6"/>

                                        </svg>

                                    </span>

                                    <h3 class="text-base font-bold text-slate-950">

                                        Faculty booking options

                                    </h3>

                                </div>

                                <label for="is_class_session"
                                       class="flex min-h-11 cursor-pointer items-center gap-3 rounded-lg border border-slate-300 p-3 text-sm font-semibold">

                                    <input type="checkbox"
                                           id="is_class_session"
                                           name="is_class_session"
                                           value="1"
                                           aria-describedby="faculty-session-help"
                                           @checked(old('is_class_session'))
                                           class="h-5 w-5 shrink-0 rounded border-slate-400">

                                    Faculty class session

                                </label>

                                <p id="faculty-session-help"
                                   class="mt-3 text-sm leading-relaxed text-slate-600">

                                    A class-session request displaces overlapping
                                    pending student requests. Approved and checked-out
                                    bookings still block the time slot.

                                </p>

                            </div>

                        @endif

                        {{-- Required documents reminder --}}

                        <div class="booking-information rounded-xl border border-blue-200 bg-blue-50 p-4">

                            <div class="flex items-start gap-3">

                                <svg class="h-5 w-5 shrink-0 text-blue-700"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="{{ $documentIcon }}"/>

                                </svg>

                                <div class="min-w-0">

                                    <h3 class="text-sm font-bold text-blue-800">

                                        Required documents

                                    </h3>

                                    <p class="mt-1 text-sm leading-relaxed text-slate-700">

                                        Download and acknowledge the required documents
                                        before the lab manager can approve your request.

                                    </p>

                                    <a href="{{ route('equipment.show', $equipment) }}#equipment-documents-heading"
                                       class="mt-2 inline-flex min-h-11 items-center text-sm font-semibold text-blue-700 underline underline-offset-4">

                                        View equipment documents

                                    </a>

                                </div>

                            </div>

                        </div>

                        {{-- Form actions --}}

                        <div class="booking-submit-panel border-t border-slate-200 pt-5">

                            <p class="mb-4 text-sm leading-relaxed text-slate-600">

                                Your request will be reviewed by the lab manager.
                                Submitting a request does not automatically confirm your booking.

                            </p>

                            <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_auto]">

                                <button type="submit"
                                        class="booking-submit-button inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800">

                                    Request reservation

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

                                <a href="{{ route('equipment.show', $equipment) }}"
                                   class="reservation-action-secondary inline-flex min-h-12 items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold">

                                    Cancel

                                </a>

                            </div>

                        </div>

                    </form>

                </section>

            </x-card>

            {{-- Equipment summary and existing bookings --}}

            <div class="min-w-0 space-y-5">

                {{-- Selected equipment --}}

                <x-card class="booking-equipment-card">

                    <section aria-labelledby="selected-equipment-heading">

                        <h2 id="selected-equipment-heading"
                            class="text-lg font-bold text-slate-950">

                            Selected equipment

                        </h2>

                        <p class="mt-1 text-sm text-slate-600">

                            Review the equipment you are requesting.

                        </p>

                        <div class="booking-equipment-media equipment-detail-media mt-4">

                            @if ($equipment->photo_url)

                                <img src="{{ $equipment->photo_url }}"
                                     alt="{{ $equipment->name }}"
                                     class="h-full w-full object-contain">

                            @else

                                <div class="catalog-placeholder flex flex-col items-center gap-3">

                                    <svg class="h-16 w-16"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.25"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="{{ $packageIcon }}"/>

                                    </svg>

                                    <span class="text-xs text-slate-600">

                                        No equipment image available

                                    </span>

                                </div>

                            @endif

                        </div>

                        <h3 class="mt-4 break-words text-xl font-bold text-slate-950">

                            {{ $equipment->name }}

                        </h3>

                        <p class="mt-1 text-sm text-slate-600">

                            {{ $equipment->lab->name }}

                        </p>

                        <div class="mt-4">

                            <x-badge :status="$equipment->status" />

                        </div>

                        <dl class="mt-5 space-y-3 border-t border-slate-200 pt-4">

                            <div>

                                <dt class="text-xs font-semibold text-slate-600">

                                    Serial number

                                </dt>

                                <dd class="mt-1 break-words text-sm font-semibold text-slate-950">

                                    {{ $equipment->serial_number }}

                                </dd>

                            </div>

                            <div>

                                <dt class="text-xs font-semibold text-slate-600">

                                    Department

                                </dt>

                                <dd class="mt-1 break-words text-sm font-semibold text-slate-950">

                                    {{ $equipment->lab->department->name }}

                                </dd>

                            </div>

                        </dl>

                        <div class="catalog-availability mt-4 rounded-xl border border-slate-200 p-4">

                            <p class="mb-2 text-xs font-semibold text-slate-600">

                                Current availability

                            </p>

                            <x-availability-glance :equipment="$equipment" />

                        </div>

                    </section>

                </x-card>

                {{-- Existing booked windows --}}

                <x-card class="booking-schedule-card">

                    <section aria-labelledby="booked-schedule-heading">

                        <div class="flex items-start gap-3">

                            <span class="reservation-panel-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                                  aria-hidden="true">

                                <svg class="h-6 w-6"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="{{ $calendarIcon }}"/>

                                </svg>

                            </span>

                            <div class="min-w-0">

                                <h2 id="booked-schedule-heading"
                                    class="text-lg font-bold text-slate-950">

                                    Already booked

                                </h2>

                                <p class="mt-1 text-sm text-slate-600">

                                    Review existing booking windows before choosing a schedule.

                                </p>

                            </div>

                        </div>

                        <div class="mt-5 space-y-3">

                            @forelse ($booked as $b)

                                <article class="booking-window equipment-info-item">

                                    <div class="mb-3 flex items-center gap-2">

                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">

                                            Reserved time slot

                                        </span>

                                    </div>

                                    <div class="flex flex-wrap items-start gap-3">

                                        <div class="dashboard-calendar-date flex min-w-14 shrink-0 flex-col items-center rounded-xl p-2"
                                             aria-hidden="true">

                                            <span class="text-xs font-bold uppercase">

                                                {{ \App\Support\ScheduleTime::toLocal($b->starts_at)->format('M') }}

                                            </span>

                                            <span class="text-2xl font-bold">

                                                {{ \App\Support\ScheduleTime::toLocal($b->starts_at)->format('d') }}

                                            </span>

                                        </div>

                                        <div class="min-w-0 flex-1">

                                            <p class="text-xs font-semibold text-slate-600">

                                                Booking starts

                                            </p>

                                            <p class="mt-1 text-sm font-semibold">

                                                <time datetime="{{ $b->starts_at->toIso8601String() }}">

                                                    {{ \App\Support\ScheduleTime::toLocal($b->starts_at)->format('M j, Y g:i A') }}

                                                </time>

                                            </p>

                                            <div class="my-3 border-t border-slate-200"></div>

                                            <p class="text-xs font-semibold text-slate-600">

                                                Booking ends

                                            </p>

                                            <p class="mt-1 text-sm font-semibold">

                                                <time datetime="{{ $b->ends_at->toIso8601String() }}">

                                                    {{ \App\Support\ScheduleTime::toLocal($b->ends_at)->format('M j, Y g:i A') }}

                                                </time>

                                            </p>

                                        </div>

                                    </div>

                                </article>

                            @empty

                                <x-empty-state>

                                    No upcoming bookings.

                                </x-empty-state>

                            @endforelse

                        </div>

                    </section>

                </x-card>

                {{-- Booking reminders --}}

                <x-card>

                    <section aria-labelledby="booking-reminders-heading">

                        <h2 id="booking-reminders-heading"
                            class="text-base font-bold text-slate-950">

                            Before you reserve

                        </h2>

                        <ul class="mt-4 space-y-3">

                            @foreach ([
                                'Choose a schedule that does not overlap an unavailable booking window.',
                                'Review the required equipment documents.',
                                'Check your reservation status after submitting.',
                                'Return borrowed equipment by the scheduled end time.',
                            ] as $reminder)

                                <li class="flex items-start gap-3 text-sm leading-relaxed text-slate-600">

                                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-green-700"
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

                                    <span>{{ $reminder }}</span>

                                </li>

                            @endforeach

                        </ul>

                    </section>

                </x-card>

            </div>

        </div>

    </div>

</x-app-layout>
