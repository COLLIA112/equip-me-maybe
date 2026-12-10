
<x-app-layout>

    @php
        $status = $reservation->status;

        $equipment = $reservation->equipment;

        $ended = in_array($status, [
            \App\Enums\ReservationStatus::Rejected,
            \App\Enums\ReservationStatus::Cancelled,
        ], true);

        $packageIcon = 'M12 3 3 8l9 5 9-5-9-5z M3 8v8l9 5 9-5V8 M12 13v8';

        $calendarIcon = 'M8 2v4 M16 2v4 M3 10h18 M3 4h18v17H3z';

        $steps = [
            [
                'Requested',
                true,
                $reservation->created_at,
                $reservation->user?->name,
                'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z M14 2v6h6 M8 13h8 M8 17h8',
            ],

            [
                'Approved',

                $reservation->approved_at !== null ||
                $reservation->approved_by !== null ||
                in_array($status, [
                    \App\Enums\ReservationStatus::Approved,
                    \App\Enums\ReservationStatus::CheckedOut,
                    \App\Enums\ReservationStatus::Returned,
                ], true),

                $reservation->approved_at,
                $reservation->approver?->name,

                'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z M8 12l3 3 5-6',
            ],

            [
                'Checked out',

                $reservation->handed_over_at !== null ||
                in_array($status, [
                    \App\Enums\ReservationStatus::CheckedOut,
                    \App\Enums\ReservationStatus::Returned,
                ], true),

                $reservation->handed_over_at,
                $reservation->handoverManager?->name,

                $packageIcon,
            ],

            [
                'Returned',

                $reservation->returned_at !== null ||
                $status === \App\Enums\ReservationStatus::Returned,

                $reservation->returned_at,
                $reservation->returnManager?->name,

                'M3 12a9 9 0 1 0 3-6.7 M3 4v6h6 M12 7v5l3 2',
            ],
        ];

        $completedSteps = collect($steps)
            ->filter(fn ($step) => $step[1])
            ->count();

        $progressPercent = round(
            ($completedSteps / count($steps)) * 100
        );

        $statusDescription = match ($status) {
            \App\Enums\ReservationStatus::Approved =>
                'Your reservation has been approved. Follow the scheduled borrowing arrangements.',

            \App\Enums\ReservationStatus::CheckedOut =>
                'The equipment has been checked out. Remember your scheduled return deadline.',

            \App\Enums\ReservationStatus::Returned =>
                'The equipment has been returned and your reservation is complete.',

            \App\Enums\ReservationStatus::Rejected =>
                'This reservation request was rejected. Review the information below.',

            \App\Enums\ReservationStatus::Cancelled =>
                'This reservation has been cancelled.',

            default =>
                'Your reservation request is awaiting review.',
        };
    @endphp

    {{-- PAGE HEADER --}}

    <x-slot name="header">

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">

                    Reservation Details

                </p>

                <h1 class="page-title">

                    Reservation #{{ $reservation->id }}

                </h1>

                <p class="mt-2 text-sm text-slate-600">

                    Review your reservation information and progress.

                </p>

            </div>

            <x-badge :status="$status" />

        </div>

    </x-slot>

    <div class="reservation-detail-page space-y-6">

        {{-- Back navigation --}}

        @if (auth()->user()->isBorrower())

            <a href="{{ route('reservations.index') }}"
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

                Back to my reservations

            </a>

        @elseif (auth()->user()->hasRole(\App\Enums\Role::LabManager))

            <a href="{{ route('reservations.queue') }}"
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

                Back to reservation queue

            </a>

        @endif

        {{-- RESERVATION SUMMARY BANNER --}}

        <section aria-labelledby="reservation-summary-heading"
                 class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8">

            <div class="dashboard-hero-decoration"
                 aria-hidden="true">
            </div>

            <div class="relative grid items-center gap-6 lg:grid-cols-[minmax(0,1fr)_12rem]">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-100">

                        Reservation tracking

                    </p>

                    <h2 id="reservation-summary-heading"
                        class="mt-3 break-words text-2xl font-bold text-white sm:text-3xl">

                        {{ $equipment->name }}

                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-blue-100">

                        {{ $statusDescription }}

                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-3">

                        <span class="rounded-full border border-white/30 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">

                            Reservation #{{ $reservation->id }}

                        </span>

                        <x-badge :status="$status" />

                    </div>

                    <div class="mt-6 max-w-lg">

                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2 text-xs font-semibold text-white">

                            <span>

                                {{ $ended ? 'Stages reached' : 'Reservation progress' }}

                            </span>

                            <span>

                                {{ $completedSteps }} of {{ count($steps) }} stages

                            </span>

                        </div>

                        <progress
                            class="reservation-summary-progress h-3 w-full"
                            value="{{ $completedSteps }}"
                            max="{{ count($steps) }}"
                            aria-label="Reservation stages completed"
                            aria-valuetext="{{ $completedSteps }} of {{ count($steps) }} stages completed">

                            {{ $completedSteps }} of {{ count($steps) }}

                        </progress>

                        @if ($ended)

                            <p class="mt-3 text-xs text-blue-100">

                                This reservation has ended before completing the full borrowing process.

                            </p>

                        @endif

                    </div>

                </div>

                <div class="hidden justify-center lg:flex"
                     aria-hidden="true">

                    <svg viewBox="0 0 180 180"
                         class="h-44 w-44"
                         fill="none"
                         focusable="false">

                        <circle cx="90" cy="90" r="83"
                                fill="white"
                                fill-opacity=".05"/>

                        <circle cx="90" cy="90" r="67"
                                stroke="#BFDBFE"
                                stroke-opacity=".35"
                                stroke-dasharray="4 6"/>

                        <circle cx="90" cy="90" r="53"
                                stroke="#60A5FA"
                                stroke-width="10"
                                stroke-opacity=".4"/>

                        <circle cx="90" cy="90" r="53"
                                pathLength="100"
                                stroke="#DBEAFE"
                                stroke-width="10"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $progressPercent }} 100"
                                transform="rotate(-90 90 90)"/>

                        <text x="90"
                              y="88"
                              fill="white"
                              font-size="29"
                              font-weight="700"
                              text-anchor="middle">

                            {{ $progressPercent }}%

                        </text>

                        <text x="90"
                              y="109"
                              fill="#DBEAFE"
                              font-size="10"
                              font-weight="600"
                              text-anchor="middle">

                            STAGES REACHED

                        </text>

                    </svg>

                </div>

            </div>

        </section>

        {{-- OVERDUE NOTICE --}}

        @if ($reservation->isOverdue())

            <div class="reservation-overdue-alert flex items-start gap-4 rounded-2xl border border-red-200 bg-red-50 p-5 text-red-800">

                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-100"
                      aria-hidden="true">

                    <svg class="h-6 w-6"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                    </svg>

                </span>

                <div class="min-w-0">

                    <h2 class="text-base font-bold">

                        Overdue reservation

                    </h2>

                    <p class="mt-1 text-sm leading-relaxed">

                        This reservation has passed its return deadline.

                    </p>

                    <p class="mt-2 text-sm font-semibold">

                        Return deadline:

                        <time datetime="{{ $reservation->ends_at->toIso8601String() }}">

                            {{ \App\Support\ScheduleTime::toLocal($reservation->ends_at)->format('M j, Y g:i A') }}

                        </time>

                    </p>

                </div>

            </div>

        @endif

        {{-- BOOKING WINDOW --}}

        <section aria-labelledby="reservation-window-heading">

            <h2 id="reservation-window-heading"
                class="mb-4 text-lg font-bold text-slate-950">

                Booking schedule

            </h2>

            <div class="grid gap-4 sm:grid-cols-2">

                @foreach ([
                    [
                        'label' => 'Start date and time',
                        'date' => \App\Support\ScheduleTime::toLocal($reservation->starts_at),
                        'tone' => 'blue',
                    ],
                    [
                        'label' => 'Return deadline',
                        'date' => \App\Support\ScheduleTime::toLocal($reservation->ends_at),
                        'tone' => 'amber',
                    ],
                ] as $window)

                    <x-card class="reservation-date-card"
                            data-tone="{{ $window['tone'] }}">

                        <div class="flex items-center gap-4">

                            <div class="reservation-date-tile flex min-w-16 shrink-0 flex-col items-center rounded-xl p-3"
                                 aria-hidden="true">

                                <span class="text-xs font-bold uppercase">

                                    {{ $window['date']->format('M') }}

                                </span>

                                <span class="text-3xl font-bold tabular-nums">

                                    {{ $window['date']->format('d') }}

                                </span>

                            </div>

                            <div class="min-w-0">

                                <p class="text-xs font-semibold text-slate-600">

                                    {{ $window['label'] }}

                                </p>

                                <time datetime="{{ $window['date']->toIso8601String() }}"
                                      class="mt-2 block font-bold tabular-nums text-slate-950">

                                    {{ $window['date']->format('M j, Y g:i A') }}

                                </time>

                                <p class="mt-1 text-xs text-slate-600">

                                    {{ $window['date']->format('l') }}

                                </p>

                            </div>

                        </div>

                    </x-card>

                @endforeach

            </div>

        </section>

        {{-- MAIN CONTENT --}}

        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">

            <div class="min-w-0 space-y-6">

                {{-- Equipment summary --}}

                <x-card class="reservation-detail-card">

                    <section aria-labelledby="reserved-equipment-heading">

                        <div class="mb-5 flex items-start gap-3">

                            <span class="reservation-panel-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                                  aria-hidden="true">

                                <svg class="h-6 w-6"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="{{ $packageIcon }}"/>

                                </svg>

                            </span>

                            <div>

                                <h2 id="reserved-equipment-heading"
                                    class="text-lg font-bold text-slate-950">

                                    Reserved equipment

                                </h2>

                                <p class="mt-1 text-sm text-slate-600">

                                    Equipment reservation information

                                </p>

                            </div>

                        </div>

                        <div class="reservation-equipment-preview grid items-center gap-5 rounded-2xl border p-4 sm:grid-cols-[10rem_minmax(0,1fr)]">

                            <div class="reservation-equipment-media equipment-detail-media">

                                @if ($equipment->photo_url)

                                    <img src="{{ $equipment->photo_url }}"
                                         alt="{{ $equipment->name }}"
                                         class="h-full w-full object-contain">

                                @else

                                    <div class="catalog-placeholder flex flex-col items-center gap-2">

                                        <svg class="h-14 w-14"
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

                            <div class="min-w-0">

                                <h3 class="break-words text-xl font-bold text-slate-950">

                                    {{ $equipment->name }}

                                </h3>

                                <p class="mt-2 text-sm text-slate-600">

                                    {{ $equipment->lab->name }}

                                </p>

                                <p class="mt-1 break-words text-xs text-slate-600">

                                    Serial number: {{ $equipment->serial_number }}

                                </p>

                                <div class="mt-3">

                                    <x-badge :status="$equipment->status" />

                                </div>

                                <a href="{{ route('equipment.show', $equipment) }}"
                                   class="mt-4 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-blue-700 underline underline-offset-4">

                                    View equipment details

                                    <svg class="h-4 w-4 shrink-0"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="M7 17 17 7 M7 7h10v10"/>

                                    </svg>

                                </a>

                            </div>

                        </div>

                    </section>

                </x-card>

                {{-- Reservation information --}}

                <x-card class="reservation-detail-card">

                    <section aria-labelledby="reservation-information-heading">

                        <h2 id="reservation-information-heading"
                            class="text-lg font-bold text-slate-950">

                            Reservation information

                        </h2>

                        <p class="mt-1 text-sm text-slate-600">

                            Identification and borrowing information.

                        </p>

                        <dl class="mt-5 grid min-w-0 gap-4 sm:grid-cols-2">

                            <div class="equipment-info-item">

                                <dt class="stat-label">

                                    Reservation ID

                                </dt>

                                <dd class="mt-2 text-sm font-semibold tabular-nums">

                                    #{{ $reservation->id }}

                                </dd>

                            </div>

                            <div class="equipment-info-item">

                                <dt class="stat-label">

                                    Current status

                                </dt>

                                <dd class="mt-2">

                                    <x-badge :status="$status" />

                                </dd>

                            </div>

                            <div class="equipment-info-item">

                                <dt class="stat-label">

                                    Laboratory

                                </dt>

                                <dd class="mt-2 break-words text-sm font-semibold">

                                    {{ $equipment->lab->name }}

                                </dd>

                            </div>

                            <div class="equipment-info-item">

                                <dt class="stat-label">

                                    Borrower

                                </dt>

                                <dd class="mt-2 break-words text-sm font-semibold">

                                    {{ $reservation->user->name }}

                                </dd>

                            </div>

                            @if ($reservation->approver)

                                <div class="equipment-info-item">

                                    <dt class="stat-label">

                                        Approved by

                                    </dt>

                                    <dd class="mt-2 break-words text-sm font-semibold">

                                        {{ $reservation->approver->name }}

                                    </dd>

                                </div>

                            @endif

                            @if ($reservation->is_class_session)

                                <div class="equipment-info-item">

                                    <dt class="stat-label">

                                        Purpose

                                    </dt>

                                    <dd class="mt-2 text-sm font-semibold">

                                        Faculty class session

                                    </dd>

                                </div>

                            @endif

                        </dl>

                        {{-- Rejection information --}}

                        @if ($reservation->rejection_reason)

                            <div role="note"
                                 class="reservation-decision-note mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">

                                <h3 class="text-sm font-bold">

                                    Rejection reason

                                </h3>

                                <p class="mt-2 break-words text-sm leading-relaxed">

                                    {{ $reservation->rejection_reason }}

                                </p>

                            </div>

                        @endif

                        {{-- Cancellation information --}}

                        @if ($reservation->cancellation_reason)

                            <div role="note"
                                 class="reservation-decision-note mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">

                                <h3 class="text-sm font-bold">

                                    Cancellation reason

                                </h3>

                                <p class="mt-2 break-words text-sm leading-relaxed">

                                    {{ $reservation->cancellation_reason }}

                                </p>

                            </div>

                        @endif

                        {{-- Return condition --}}

                        @if ($reservation->return_condition)

                            <div class="equipment-info-item mt-5">

                                <div class="flex items-start gap-3">

                                    <svg class="h-6 w-6 shrink-0 text-blue-700"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.75"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="M12 3 3 8l9 5 9-5-9-5z M3 8v8l9 5 9-5V8 M12 13v8"/>

                                    </svg>

                                    <div class="min-w-0">

                                        <h3 class="text-sm font-bold">

                                            Return condition

                                        </h3>

                                        <p class="mt-2 text-sm">

                                            {{ ucfirst(str_replace('_', ' ', $reservation->return_condition)) }}

                                        </p>

                                        @if ($reservation->return_notes)

                                            <p class="mt-2 break-words text-sm text-slate-600">

                                                {{ $reservation->return_notes }}

                                            </p>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        @endif

                    </section>

                </x-card>

                {{-- Reservation actions --}}

                <x-card class="reservation-detail-card">

                    <section aria-labelledby="reservation-actions-heading">

                        <h2 id="reservation-actions-heading"
                            class="text-lg font-bold text-slate-950">

                            Reservation actions

                        </h2>

                        <p class="mt-1 text-sm text-slate-600">

                            Manage this reservation using the available actions.

                        </p>

                        <div class="mt-5 grid gap-3 sm:grid-cols-2">

                            @if ($reservation->canReserveAgain(auth()->user()))

                                <a href="{{ route('reservations.again', $reservation) }}"
                                   class="reservation-action-primary inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white">

                                    <svg class="h-5 w-5 shrink-0"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.75"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="M3 12a9 9 0 1 0 3-6.7 M3 4v6h6"/>

                                    </svg>

                                    Reserve again

                                </a>

                            @endif

                            @if ($status === \App\Enums\ReservationStatus::Approved)

                                <a href="{{ route('reservations.calendar', $reservation) }}"
                                   class="reservation-action-secondary inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold">

                                    <svg class="h-5 w-5 shrink-0"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.75"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="{{ $calendarIcon }}"/>

                                    </svg>

                                    Add to calendar (.ics)

                                </a>

                            @endif

                            <a href="{{ route('equipment.show', $equipment) }}"
                               class="reservation-action-secondary inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold">

                                <svg class="h-5 w-5 shrink-0"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="{{ $packageIcon }}"/>

                                </svg>

                                View equipment details

                            </a>

                            @can('cancel', $reservation)

                                <form method="POST"
                                      action="{{ route('reservations.cancel', $reservation) }}"
                                      data-confirm="Cancel this reservation?">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="reservation-action-danger inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold">

                                        <svg class="h-5 w-5 shrink-0"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             stroke-linecap="round"
                                             aria-hidden="true">

                                            <path d="M6 6l12 12 M18 6L6 18"/>

                                        </svg>

                                        Cancel reservation

                                    </button>

                                </form>

                            @endcan

                        </div>

                    </section>

                </x-card>

            </div>

            {{-- RESERVATION TIMELINE --}}

            <x-card class="reservation-detail-card">

                <section aria-labelledby="reservation-timeline-heading">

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

                                <path d="M12 3v18"/>

                                <circle cx="12" cy="5" r="3"/>
                                <circle cx="12" cy="12" r="3"/>
                                <circle cx="12" cy="19" r="3"/>

                            </svg>

                        </span>

                        <div class="min-w-0">

                            <h2 id="reservation-timeline-heading"
                                class="text-lg font-bold text-slate-950">

                                Reservation timeline

                            </h2>

                            <p class="mt-1 text-sm text-slate-600">

                                Track each stage of the reservation process.

                            </p>

                        </div>

                    </div>

                    <ol class="premium-reservation-timeline">

                        @foreach ($steps as [$label, $reached, $time, $actor, $icon])

                            <li class="premium-timeline-step"
                                data-stage="{{ $reached ? 'complete' : ($ended ? 'ended' : 'waiting') }}">

                                <span class="premium-timeline-marker"
                                      aria-hidden="true">

                                    <svg class="h-5 w-5"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.75"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         focusable="false">

                                        @if ($reached)

                                            <path d="m5 12 4 4L19 6"/>

                                        @else

                                            <path d="{{ $icon }}"/>

                                        @endif

                                    </svg>

                                </span>

                                <div class="premium-timeline-content rounded-xl border p-4">

                                    <div class="flex flex-wrap items-center justify-between gap-2">

                                        <h3 class="text-sm font-bold text-slate-950">

                                            {{ $label }}

                                        </h3>

                                        @if ($reached)

                                            <x-badge status="completed" />

                                        @else

                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">

                                                {{ $ended ? 'Not reached' : 'Waiting' }}

                                            </span>

                                        @endif

                                    </div>

                                    <p class="mt-3 text-sm text-slate-600">

                                        @if ($time)

                                            <time datetime="{{ $time->toIso8601String() }}">

                                                {{ \App\Support\ScheduleTime::toLocal($time)->format('M j, Y g:i A') }}

                                            </time>

                                        @else

                                            {{ $reached
                                                ? 'Completed; time not recorded'
                                                : ($ended ? 'Not reached' : 'Waiting for this stage') }}

                                        @endif

                                    </p>

                                    @if ($reached)

                                        <div class="mt-3 flex items-start gap-2">

                                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-500"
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

                                            <p class="break-words text-xs text-slate-600">

                                                {{ $actor ? 'By '.$actor : 'Actor not recorded' }}

                                            </p>

                                        </div>

                                    @endif

                                </div>

                            </li>

                        @endforeach

                        {{-- Rejected or cancelled reservation --}}

                        @if ($ended)

                            @php
                                $endTime = $status === \App\Enums\ReservationStatus::Rejected
                                    ? $reservation->rejected_at
                                    : $reservation->cancelled_at;

                                $endActor = $status === \App\Enums\ReservationStatus::Rejected
                                    ? $reservation->rejector?->name
                                    : $reservation->canceller?->name;

                                if (
                                    ! $endActor &&
                                    $status === \App\Enums\ReservationStatus::Rejected &&
                                    $reservation->rejection_reason === \App\Services\ReservationService::FACULTY_PRIORITY_REASON
                                ) {
                                    $endActor = 'Faculty priority rule';
                                }
                            @endphp

                            <li class="premium-timeline-step"
                                data-stage="terminated">

                                <span class="premium-timeline-marker"
                                      aria-hidden="true">

                                    <svg class="h-5 w-5"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round">

                                        <path d="M6 6l12 12 M18 6L6 18"/>

                                    </svg>

                                </span>

                                <div class="premium-timeline-content rounded-xl border p-4">

                                    <x-badge :status="$status" />

                                    <p class="mt-3 text-sm font-semibold">

                                        @if ($endTime)

                                            <time datetime="{{ $endTime->toIso8601String() }}">

                                                {{ \App\Support\ScheduleTime::toLocal($endTime)->format('M j, Y g:i A') }}

                                            </time>

                                        @else

                                            Time not recorded

                                        @endif

                                    </p>

                                    <p class="mt-2 break-words text-sm">

                                        {{ $endActor ? 'By '.$endActor : 'Actor not recorded' }}

                                    </p>

                                </div>

                            </li>

                        @endif

                    </ol>

                </section>

            </x-card>

        </div>

    </div>

</x-app-layout>
