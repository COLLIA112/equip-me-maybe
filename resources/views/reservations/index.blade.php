
<x-app-layout>

    <x-slot name="header">

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">
                    Reservation Management
                </p>

                <h1 class="page-title">
                    My reservations
                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    Track requests, booking schedules and returns.
                </p>

            </div>

            <a href="{{ route('equipment.index') }}"
               class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                <svg class="h-5 w-5 shrink-0"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     aria-hidden="true">

                    <path d="M12 5v14 M5 12h14"/>

                </svg>

                New reservation

            </a>

        </div>

    </x-slot>

    <div class="reservations-page space-y-6">

        {{-- RESERVATION HERO --}}

        <section aria-labelledby="reservation-welcome-heading"
                 class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8">

            <div class="dashboard-hero-decoration"
                 aria-hidden="true">
            </div>

            <div class="relative flex items-center justify-between gap-6">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-100">
                        Your borrowing workspace
                    </p>

                    <h2 id="reservation-welcome-heading"
                        class="mt-3 text-2xl font-bold text-white sm:text-3xl">

                        Every reservation, in one place.

                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100">

                        Stay organized, monitor your requests and keep track of equipment return schedules.

                    </p>

                    <a href="#reservation-history"
                       class="dashboard-hero-button mt-5 inline-flex min-h-11 items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold">

                        View reservation history

                        <svg class="h-4 w-4"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M12 5v14 M5 12l7 7 7-7"/>

                        </svg>

                    </a>

                </div>

                {{-- Decorative calendar illustration --}}

                <div class="hidden shrink-0 lg:block"
                     aria-hidden="true">

                    <svg viewBox="0 0 190 160"
                         class="h-40 w-48"
                         fill="none"
                         focusable="false">

                        <circle cx="95" cy="80" r="72"
                                fill="white"
                                fill-opacity=".06"/>

                        <rect x="25" y="29"
                              width="128" height="112"
                              rx="15"
                              fill="#1E3A8A"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <path d="M25 64h128"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <path d="M55 20v25 M123 20v25"
                              stroke="#DBEAFE"
                              stroke-width="7"
                              stroke-linecap="round"/>

                        <rect x="43" y="78"
                              width="20" height="17"
                              rx="4" fill="#60A5FA"/>

                        <rect x="78" y="78"
                              width="20" height="17"
                              rx="4" fill="#DBEAFE"/>

                        <rect x="113" y="78"
                              width="20" height="17"
                              rx="4" fill="#60A5FA"/>

                        <rect x="43" y="109"
                              width="20" height="17"
                              rx="4" fill="#60A5FA"/>

                        <rect x="78" y="109"
                              width="20" height="17"
                              rx="4" fill="#60A5FA"/>

                        <rect x="113" y="109"
                              width="20" height="17"
                              rx="4" fill="#60A5FA"/>

                        <circle cx="151" cy="117" r="31"
                                fill="#DBEAFE"/>

                        <path d="m136 117 10 10 20-22"
                              stroke="#1D4ED8"
                              stroke-width="5"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                    </svg>

                </div>

            </div>

        </section>

        {{-- RESERVATION FILTERS --}}

        <form method="GET"
              data-instant-filters
              class="ui-card reservation-filter-panel">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-4">

                <div class="flex min-w-0 items-start gap-3">

                    <span class="reservation-panel-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                          aria-hidden="true">

                        <svg class="h-6 w-6"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M4 7h16 M4 12h16 M4 17h16"/>
                            <circle cx="8" cy="7" r="2"/>
                            <circle cx="16" cy="12" r="2"/>
                            <circle cx="10" cy="17" r="2"/>

                        </svg>

                    </span>

                    <div class="min-w-0">

                        <h2 class="text-lg font-bold text-slate-950">
                            Filter reservations
                        </h2>

                        <p id="reservation-filter-help"
                           class="mt-1 text-sm text-slate-600">

                            Results update automatically when you select a status.

                        </p>

                    </div>

                </div>

                <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">

                    {{ $reservations->total() }} matching reservations

                </span>

            </div>

            <div class="flex flex-wrap items-end gap-3">

                <div class="min-w-0 flex-1 sm:max-w-xs">

                    <label for="reservation-status"
                           class="mb-2 block text-sm font-semibold">

                        Reservation status

                    </label>

                    <select id="reservation-status"
                            name="status"
                            aria-describedby="reservation-filter-help"
                            onchange="this.form.requestSubmit()"
                            class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                        <option value="">All statuses</option>

                        @foreach (\App\Enums\ReservationStatus::cases() as $status)

                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                                {{ $status->label() }}
                            </option>

                        @endforeach

                    </select>

                </div>

                @foreach (['sort', 'direction', 'overdue'] as $key)

                    @if (isset($filters[$key]))

                        <input type="hidden"
                               name="{{ $key }}"
                               value="{{ $filters[$key] }}">

                    @endif

                @endforeach

                <button type="submit"
                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                    Apply filters

                </button>

                @if ($activeFilters)

                    <a href="{{ route('reservations.index', ['clear' => 1]) }}"
                       class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                        <svg class="h-4 w-4"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             aria-hidden="true">

                            <path d="M6 6l12 12 M18 6L6 18"/>

                        </svg>

                        Clear filters

                    </a>

                @endif

            </div>

        </form>

        {{-- RESERVATION HISTORY --}}

        <section id="reservation-history"
                 aria-labelledby="reservation-history-heading">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="reservation-history-heading"
                        class="text-xl font-bold text-slate-950">

                        Reservation history

                    </h2>

                    <p class="mt-1 text-sm text-slate-600">

                        Select an equipment name to view reservation details.

                    </p>

                </div>

                <span class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium tabular-nums text-slate-600">

                    Showing {{ $reservations->firstItem() ?? 0 }}–{{ $reservations->lastItem() ?? 0 }} of {{ $reservations->total() }}

                </span>

            </div>

            <p class="mb-3 text-xs text-slate-600">

                Scroll the table horizontally if needed.

            </p>

            <x-card role="region"
                    aria-label="Reservation history table"
                    tabindex="0"
                    class="responsive-table ui-table reservation-history-table p-0">

                <table class="w-full text-left text-sm">

                    <caption class="sr-only">
                        My equipment reservations
                    </caption>

                    <thead class="bg-slate-100 text-slate-700">

                        <tr>

                            @foreach ([
                                'equipment' => 'Equipment',
                                'starts_at' => 'Window',
                                'status' => 'Status'
                            ] as $key => $label)

                                <th scope="col"
                                    class="px-4 py-4"
                                    @if (($filters['sort'] ?? 'starts_at') === $key)
                                        aria-sort="{{ ($filters['direction'] ?? 'desc') === 'asc' ? 'ascending' : 'descending' }}"
                                    @endif>

                                    <a class="inline-flex items-center gap-2 underline underline-offset-4"
                                       href="{{ request()->fullUrlWithQuery([
                                            'sort' => $key,
                                            'direction' => ($filters['sort'] ?? 'starts_at') === $key && ($filters['direction'] ?? 'desc') === 'asc' ? 'desc' : 'asc',
                                            'page' => null
                                       ]) }}">

                                        {{ $label }}

                                        <svg class="h-3.5 w-3.5 shrink-0"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             stroke-linecap="round"
                                             stroke-linejoin="round"
                                             aria-hidden="true">

                                            @if (($filters['sort'] ?? 'starts_at') === $key)

                                                @if (($filters['direction'] ?? 'desc') === 'asc')

                                                    <path d="M12 19V5 M5 12l7-7 7 7"/>

                                                @else

                                                    <path d="M12 5v14 M5 12l7 7 7-7"/>

                                                @endif

                                            @else

                                                <path d="M8 18V6 M5 9l3-3 3 3 M16 6v12 M13 15l3 3 3-3"/>

                                            @endif

                                        </svg>

                                    </a>

                                </th>

                            @endforeach

                            <th scope="col" class="px-4 py-4">
                                Lab
                            </th>

                            <th scope="col" class="px-4 py-4">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($reservations as $r)

                            <tr class="border-t border-slate-200">

                                {{-- Equipment information --}}

                                <th scope="row"
                                    class="px-4 py-4 text-left font-medium">

                                    <div class="flex min-w-0 items-start gap-3">

                                        <span class="reservation-panel-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
                                              aria-hidden="true">

                                            <svg class="h-5 w-5"
                                                 viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="1.75"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">

                                                <path d="M12 3 3 8l9 5 9-5-9-5z"/>
                                                <path d="M3 8v8l9 5 9-5V8"/>
                                                <path d="M12 13v8"/>

                                            </svg>

                                        </span>

                                        <div class="min-w-0">

                                            <a href="{{ route('reservations.show', $r) }}"
                                               class="break-words font-bold text-blue-700 underline underline-offset-4">

                                                {{ $r->equipment->name }}

                                            </a>

                                            <p class="mt-1 text-xs font-normal text-slate-600">

                                                Reservation #{{ $r->id }}

                                            </p>

                                        </div>

                                    </div>

                                </th>

                                {{-- Booking window --}}

                                <td class="px-4 py-4">

                                    <div class="flex items-start gap-3">

                                        <div class="dashboard-calendar-date flex min-w-12 shrink-0 flex-col items-center rounded-lg p-2"
                                             aria-hidden="true">

                                            <span class="text-xs font-bold uppercase">
                                                {{ \App\Support\ScheduleTime::toLocal($r->starts_at)->format('M') }}
                                            </span>

                                            <span class="text-xl font-bold">
                                                {{ \App\Support\ScheduleTime::toLocal($r->starts_at)->format('d') }}
                                            </span>

                                        </div>

                                        <div class="min-w-0">

                                            <p class="text-xs font-semibold text-slate-600">
                                                Starts
                                            </p>

                                            <time datetime="{{ $r->starts_at->toIso8601String() }}"
                                                  class="block text-sm">

                                                {{ \App\Support\ScheduleTime::toLocal($r->starts_at)->format('M j, Y g:i A') }}

                                            </time>

                                            <p class="mt-2 text-xs font-semibold text-slate-600">
                                                Ends
                                            </p>

                                            <time datetime="{{ $r->ends_at->toIso8601String() }}"
                                                  class="block text-sm">

                                                {{ \App\Support\ScheduleTime::toLocal($r->ends_at)->format('M j, Y g:i A') }}

                                            </time>

                                        </div>

                                    </div>

                                </td>

                                {{-- Status --}}

                                <td class="px-4 py-4">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <x-badge :status="$r->status" />

                                        @if ($r->isOverdue())

                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">

                                                <svg class="h-3.5 w-3.5 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                                                </svg>

                                                Overdue

                                            </span>

                                        @endif

                                    </div>

                                    @if ($r->rejection_reason)

                                        <div class="mt-3 max-w-sm rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">

                                            <strong>Reason:</strong>

                                            {{ $r->rejection_reason }}

                                        </div>

                                    @endif

                                </td>

                                {{-- Laboratory --}}

                                <td class="px-4 py-4">

                                    <div class="flex items-center gap-2">

                                        <svg class="h-4 w-4 shrink-0 text-slate-500"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.75"
                                             stroke-linecap="round"
                                             stroke-linejoin="round"
                                             aria-hidden="true">

                                            <path d="M9 3h6 M10 3v7L4 19a1 1 0 0 0 1 2h14a1 1 0 0 0 1-2l-6-9V3 M7 15h10"/>

                                        </svg>

                                        <span class="break-words text-sm font-medium">

                                            {{ $r->equipment->lab->name }}

                                        </span>

                                    </div>

                                </td>

                                {{-- Reservation actions --}}

                                <td class="px-4 py-4">

                                    <div class="flex min-w-36 flex-col items-stretch gap-2">

                                        <a href="{{ route('reservations.show', $r) }}"
                                           class="reservation-action-primary inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-blue-700 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-800">

                                            View details

                                            <svg class="h-4 w-4 shrink-0"
                                                 viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="2"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round"
                                                 aria-hidden="true">

                                                <path d="M5 12h14 M12 5l7 7-7 7"/>

                                            </svg>

                                        </a>

                                        @if ($r->canReserveAgain(auth()->user()))

                                            <a href="{{ route('reservations.again', $r) }}"
                                               class="reservation-action-secondary inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                                                <svg class="h-4 w-4 shrink-0"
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

                                        @if ($r->status === \App\Enums\ReservationStatus::Approved)

                                            <a href="{{ route('reservations.calendar', $r) }}"
                                               class="reservation-action-secondary inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                                                <svg class="h-4 w-4 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.75"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <path d="M8 2v4 M16 2v4 M3 10h18 M3 4h18v17H3z"/>

                                                </svg>

                                                Add to calendar (.ics)

                                            </a>

                                        @endif

                                        @can('cancel', $r)

                                            <form method="POST"
                                                  action="{{ route('reservations.cancel', $r) }}"
                                                  data-confirm="Cancel this reservation?">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        aria-label="Cancel reservation {{ $r->id }}"
                                                        class="reservation-action-danger inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-red-300 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">

                                                    <svg class="h-4 w-4 shrink-0"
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

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="p-6">

                                    <x-empty-state>

                                        {{ $activeFilters
                                            ? 'No reservations match your filters.'
                                            : 'You have no reservations yet.' }}

                                    </x-empty-state>

                                    <div class="mt-4 flex justify-center">

                                        @if ($activeFilters)

                                            <a href="{{ route('reservations.index', ['clear' => 1]) }}"
                                               class="inline-flex min-h-11 items-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                                                Clear filters

                                            </a>

                                        @else

                                            <a href="{{ route('equipment.index') }}"
                                               class="inline-flex min-h-11 items-center rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">

                                                Browse equipment

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </x-card>

            <div class="mt-6">

                {{ $reservations->links() }}

            </div>

        </section>

    </div>

</x-app-layout>
