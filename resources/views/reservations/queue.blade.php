
<x-app-layout>

    @php
        $summaryFilters = array_intersect_key($filters, array_flip(['q', 'sort', 'direction']));

        $queueStats = [
            [
                'label' => 'Pending requests',
                'value' => $queueCounts['pending'],
                'url' => route('reservations.queue', array_merge($summaryFilters, ['status' => 'pending'])),
                'tone' => 'amber',
                'icon' => 'M12 8v4l3 2 M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z',
            ],
            [
                'label' => 'Approved bookings',
                'value' => $queueCounts['approved'],
                'url' => route('reservations.queue', array_merge($summaryFilters, ['status' => 'approved'])),
                'tone' => 'emerald',
                'icon' => 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z M8 12l3 3 5-6',
            ],
            [
                'label' => 'Checked out',
                'value' => $queueCounts['checked_out'],
                'url' => route('reservations.queue', array_merge($summaryFilters, ['status' => 'checked_out'])),
                'tone' => 'blue',
                'icon' => 'M12 3 3 8l9 5 9-5-9-5z M3 8v8l9 5 9-5V8 M12 13v8',
            ],
            [
                'label' => 'Overdue returns',
                'value' => $queueCounts['overdue'],
                'url' => route('reservations.queue', array_merge($summaryFilters, ['overdue' => 1])),
                'tone' => 'rose',
                'icon' => 'M12 3 2 21h20L12 3z M12 9v4 M12 17h.01',
            ],
        ];
    @endphp

    {{-- PAGE HEADER --}}

    <x-slot name="header">

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">

                    Laboratory Management

                </p>

                <h1 class="page-title">

                    Reservation queue

                </h1>

                <p class="mt-2 text-sm text-slate-600">

                    Review requests and manage equipment handovers and returns.

                </p>

            </div>

            <a href="{{ route('reservations.counter') }}"
               class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                <svg class="h-5 w-5 shrink-0"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.75"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M3 7h18 M3 17h18 M7 3l-4 4 4 4 M17 13l4 4-4 4"/>

                </svg>

                Open handover and return counter

            </a>

        </div>

    </x-slot>

    <div class="reservation-queue-page space-y-6">

        {{-- MANAGEMENT OVERVIEW --}}

        <section aria-labelledby="queue-overview-heading">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="queue-overview-heading"
                        class="text-xl font-bold text-slate-950">

                        Queue overview

                    </h2>

                    <p class="mt-1 text-sm text-slate-600">

                        Open reservation activity across your assigned lab.

                    </p>

                </div>

                <span class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-600">

                    {{ $reservations->total() }} matching requests

                </span>

            </div>

            <div class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-4">

                @foreach ($queueStats as $stat)

                    <a href="{{ $stat['url'] }}"
                       class="group block cursor-pointer rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-700 focus-visible:ring-offset-2">

                        <x-card class="queue-stat-card transition-all duration-200 ease-out group-hover:-translate-y-0.5 group-hover:shadow-md"
                                data-tone="{{ $stat['tone'] }}">

                        <div class="flex items-start justify-between gap-3">

                            <dl class="min-w-0">

                                <dt class="stat-label">

                                    {{ $stat['label'] }}

                                </dt>

                                <dd class="stat-number">

                                    {{ $stat['value'] }}

                                </dd>

                            </dl>

                            <span class="queue-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                                  aria-hidden="true">

                                <svg class="h-6 w-6"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     focusable="false">

                                    <path d="{{ $stat['icon'] }}"/>

                                </svg>

                            </span>

                        </div>

                        <p class="mt-3 flex items-center justify-between gap-2 text-xs">

                            <span class="text-slate-600">In your lab</span>

                            <span class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 font-semibold text-blue-900 group-hover:bg-blue-100">

                                View queue

                                <svg class="h-3.5 w-3.5"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="M5 12h14 M13 6l6 6-6 6"/>

                                </svg>

                            </span>

                        </p>

                        </x-card>

                    </a>

                @endforeach

            </div>

        </section>

        {{-- MANAGEMENT SHORTCUTS --}}

        <div class="grid gap-4 sm:grid-cols-2">

            <a href="{{ route('reservations.queue', ['status' => 'pending']) }}"
               class="queue-shortcut group flex min-w-0 items-center gap-4 rounded-2xl border p-4">

                <span data-tone="amber"
                      class="queue-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                      aria-hidden="true">

                    <svg class="h-6 w-6"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M12 8v4l3 2"/>
                        <circle cx="12" cy="12" r="9"/>

                    </svg>

                </span>

                <span class="min-w-0 flex-1">

                    <span class="block text-sm font-bold text-slate-950 group-hover:underline">

                        Review pending requests

                    </span>

                    <span class="mt-1 block text-xs text-slate-600">

                        Focus on requests awaiting approval.

                    </span>

                </span>

                <svg class="h-5 w-5 shrink-0 text-slate-500"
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

            <a href="{{ route('reservations.queue', ['overdue' => 1]) }}"
               class="queue-shortcut group flex min-w-0 items-center gap-4 rounded-2xl border p-4">

                <span data-tone="rose"
                      class="queue-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                      aria-hidden="true">

                    <svg class="h-6 w-6"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                    </svg>

                </span>

                <span class="min-w-0 flex-1">

                    <span class="block text-sm font-bold text-slate-950 group-hover:underline">

                        Monitor overdue returns

                    </span>

                    <span class="mt-1 block text-xs text-slate-600">

                        Review equipment past its return deadline.

                    </span>

                </span>

                <svg class="h-5 w-5 shrink-0 text-slate-500"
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

        </div>

        {{-- RESERVATION FILTERS --}}

        <form method="GET"
              data-instant-filters
              class="ui-card queue-filter-panel">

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

                        <path d="M4 7h16 M4 12h16 M4 17h16"/>
                        <circle cx="8" cy="7" r="2"/>
                        <circle cx="16" cy="12" r="2"/>
                        <circle cx="10" cy="17" r="2"/>

                    </svg>

                </span>

                <div class="min-w-0">

                    <h2 class="text-lg font-bold text-slate-950">

                        Filter reservation requests

                    </h2>

                    <p id="queue-filter-help"
                       class="mt-1 text-sm text-slate-600">

                        Search results update automatically while typing.
                        Use Apply filters to update the selected status and return date.
                        Due today takes precedence over status and overdue filters.

                    </p>

                </div>

            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="min-w-0">

                    <label for="queue-borrower"
                           class="mb-2 block text-sm font-semibold">

                        Borrower name or email

                    </label>

                    <div class="relative">

                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             aria-hidden="true">

                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 5 5"/>

                        </svg>

                        <input id="queue-borrower"
                               name="q"
                               type="search"
                               data-filter-search
                               aria-describedby="queue-filter-help"
                               value="{{ $filters['q'] ?? '' }}"
                               maxlength="150"
                               placeholder="Search borrower"
                               class="queue-search-input min-h-11 w-full rounded-xl border-slate-300 pl-10 text-sm">

                    </div>

                </div>

                <div class="min-w-0">

                    <label for="queue-status"
                           class="mb-2 block text-sm font-semibold">

                        Status

                    </label>

                    <select id="queue-status"
                            name="status"
                            class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                        <option value="">Open reservations</option>

                        @foreach (\App\Enums\ReservationStatus::cases() as $status)

                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                                {{ $status->label() }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="min-w-0">

                    <label for="queue-due-today"
                           class="mb-2 block text-sm font-semibold">

                        Due today

                    </label>

                    <select id="queue-due-today"
                            name="due_today"
                            class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                        <option value="">Any due date</option>

                        <option value="1" @selected((string) ($filters['due_today'] ?? '') === '1')>
                            Checked out, ends today
                        </option>

                    </select>

                </div>

                <div class="min-w-0">

                    <label for="queue-overdue"
                           class="mb-2 block text-sm font-semibold">

                        Return date

                    </label>

                    <select id="queue-overdue"
                            name="overdue"
                            class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                        <option value="">All return dates</option>

                        <option value="1" @selected((string) ($filters['overdue'] ?? '') === '1')>
                            Overdue returns
                        </option>

                    </select>

                </div>

            </div>

            @foreach (['sort', 'direction'] as $key)

                @if (isset($filters[$key]))

                    <input type="hidden"
                           name="{{ $key }}"
                           value="{{ $filters[$key] }}">

                @endif

            @endforeach

            <div class="mt-5 flex flex-wrap gap-3">

                <button type="submit"
                        class="min-h-11 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                    Apply filters

                </button>

                @if ($activeFilters)

                    <a href="{{ route('reservations.queue', ['clear' => 1]) }}"
                       class="reservation-action-secondary inline-flex min-h-11 items-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold">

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

        {{-- BULK MANAGEMENT --}}

        <form id="bulk-reservations"
              method="POST"
              action="{{ route('reservations.bulk') }}"
              data-confirm="Apply this action to the selected pending reservations?"
              class="ui-card queue-bulk-panel">

            @csrf

            <div class="mb-5 flex items-start gap-3">

                <span data-tone="violet"
                      class="queue-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                      aria-hidden="true">

                    <svg class="h-6 w-6"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <rect x="3" y="3" width="6" height="6" rx="1"/>
                        <rect x="3" y="15" width="6" height="6" rx="1"/>
                        <path d="M13 6h8 M13 18h8 M13 12h8"/>

                    </svg>

                </span>

                <div class="min-w-0">

                    <h2 class="text-lg font-bold text-slate-950">

                        Bulk actions

                    </h2>

                    <p id="bulk-action-help"
                       class="mt-1 text-sm text-slate-600">

                        Select pending reservations from the table below to approve
                        or reject multiple requests at once. Maximum of 50 requests.

                    </p>

                </div>

            </div>

            <div class="grid items-end gap-4 sm:grid-cols-2 xl:grid-cols-3">

                <div class="min-w-0">

                    <label for="bulk-action"
                           class="mb-2 block text-sm font-semibold">

                        Selected pending requests

                    </label>

                    <select name="action"
                            id="bulk-action"
                            aria-describedby="bulk-action-help"
                            class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                        <option value="approve">
                            Approve selected
                        </option>

                        <option value="reject">
                            Reject selected
                        </option>

                    </select>

                </div>

                <div class="min-w-0">

                    <label for="bulk-reason"
                           class="mb-2 block text-sm font-semibold">

                        Rejection reason (optional)

                    </label>

                    <input name="rejection_reason"
                           id="bulk-reason"
                           maxlength="1000"
                           placeholder="Enter a reason"
                           class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                </div>

                <button type="submit"
                        class="queue-bulk-button inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold text-white">

                    Apply to selected (maximum 50)

                </button>

            </div>

        </form>

        {{-- BULK ACTION ERRORS --}}

        @if (session('bulk_result.errors'))

            <div role="status"
                 class="rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-900">

                <div class="flex items-start gap-3">

                    <svg class="h-6 w-6 shrink-0"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                    </svg>

                    <div class="min-w-0">

                        <p class="font-bold">

                            Some selected requests could not be changed:

                        </p>

                        <ul class="mt-2 list-disc space-y-2 pl-5">

                            @foreach (session('bulk_result.errors') as $id => $messages)

                                <li>

                                    Reservation #{{ $id }}:
                                    {{ implode(' ', $messages) }}

                                </li>

                            @endforeach

                        </ul>

                    </div>

                </div>

            </div>

        @endif

        {{-- RESERVATION REQUESTS --}}

        <section aria-labelledby="queue-results-heading">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="queue-results-heading"
                        class="text-xl font-bold text-slate-950">

                        Reservation requests

                    </h2>

                    <p class="mt-1 text-sm text-slate-600">

                        Review each reservation and its available management actions.

                    </p>

                </div>

                <span class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium tabular-nums text-slate-600">

                    Showing {{ $reservations->firstItem() ?? 0 }}–{{ $reservations->lastItem() ?? 0 }} of {{ $reservations->total() }}

                </span>

            </div>

            <p class="mb-3 text-xs text-slate-600">

                Select an equipment name to view reservation details.
                Scroll horizontally to access all table columns.

            </p>

            <x-card role="region"
                    aria-label="Reservation management queue table"
                    tabindex="0"
                    class="responsive-table ui-table queue-table p-0">

                <table class="w-full text-left text-sm">

                    <caption class="sr-only">

                        Laboratory reservation requests and management actions

                    </caption>

                    <thead class="bg-slate-100 text-slate-700">

                        <tr>

                            <th scope="col" class="px-3 py-4">

                                <span class="sr-only">

                                    Select pending request

                                </span>

                            </th>

                            @foreach ([
                                'equipment' => 'Equipment',
                                'borrower' => 'Borrower',
                                'starts_at' => 'Window',
                                'status' => 'Status'
                            ] as $key => $label)

                                <th scope="col"
                                    class="px-4 py-4"
                                    @if (($filters['sort'] ?? 'starts_at') === $key)
                                        aria-sort="{{ ($filters['direction'] ?? 'asc') === 'asc' ? 'ascending' : 'descending' }}"
                                    @endif>

                                    <a class="inline-flex items-center gap-2 underline underline-offset-4"
                                       href="{{ request()->fullUrlWithQuery([
                                            'sort' => $key,
                                            'direction' => ($filters['sort'] ?? 'starts_at') === $key
                                                && ($filters['direction'] ?? 'asc') === 'asc'
                                                ? 'desc'
                                                : 'asc',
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

                                                @if (($filters['direction'] ?? 'asc') === 'asc')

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

                                Documents

                            </th>

                            <th scope="col" class="px-4 py-4">

                                Actions

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($reservations as $r)

                            @php
                                $ok = $compliance[$r->id] ?? false;
                                $missing = $missingDocuments[$r->id] ?? [];

                                $borrowerInitials = collect(
                                    preg_split('/\s+/u', trim($r->user->name))
                                )->filter()
                                  ->take(2)
                                  ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                  ->implode('');
                            @endphp

                            <tr class="queue-reservation-row border-t border-slate-200"
                                data-overdue="{{ $r->isOverdue() ? 'true' : 'false' }}">

                                {{-- Bulk selection --}}

                                <td class="queue-selection-cell px-3 py-4">

                                    @if ($r->status === \App\Enums\ReservationStatus::Pending)

                                        <input type="checkbox"
                                               form="bulk-reservations"
                                               name="reservation_ids[]"
                                               value="{{ $r->id }}"
                                               aria-label="Select reservation {{ $r->id }} for {{ $r->equipment->name }}"
                                               class="h-5 w-5 rounded border-slate-400">

                                    @endif

                                </td>

                                {{-- Equipment identification --}}

                                <th scope="row"
                                    class="px-4 py-4 text-left font-medium">

                                    <div class="flex min-w-0 items-start gap-3">

                                        <span class="reservation-panel-icon flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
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

                                            <p class="mt-1 text-xs text-slate-600">

                                                Reservation #{{ $r->id }}

                                            </p>

                                            @if ($r->is_class_session)

                                                <span class="queue-faculty-label mt-2 inline-flex items-center gap-1 rounded-lg px-2 py-1 text-xs font-semibold">

                                                    <svg class="h-4 w-4 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.75"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="m2 9 10-5 10 5-10 5-10-5z M6 11v6c4 3 8 3 12 0v-6"/>

                                                    </svg>

                                                    Faculty class session

                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                </th>

                                {{-- Borrower information --}}

                                <td class="px-4 py-4">

                                    <div class="flex items-center gap-3">

                                        <span class="queue-borrower-avatar flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-xs font-bold"
                                              aria-hidden="true">

                                            {{ $borrowerInitials }}

                                        </span>

                                        <span class="min-w-0 break-words text-sm font-semibold">

                                            {{ $r->user->name }}

                                        </span>

                                    </div>

                                </td>

                                {{-- Booking schedule --}}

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

                                            <p class="mt-3 text-xs font-semibold text-slate-600">

                                                Ends

                                            </p>

                                            <time datetime="{{ $r->ends_at->toIso8601String() }}"
                                                  class="block text-sm">

                                                {{ \App\Support\ScheduleTime::toLocal($r->ends_at)->format('M j, Y g:i A') }}

                                            </time>

                                        </div>

                                    </div>

                                </td>

                                {{-- Reservation status --}}

                                <td class="px-4 py-4">

                                    <div class="flex flex-col items-start gap-2">

                                        <x-badge :status="$r->status" />

                                        @if ($r->isOverdue())

                                            <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">

                                                <svg class="h-4 w-4 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.75"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                                                </svg>

                                                Overdue

                                            </span>

                                        @endif

                                    </div>

                                </td>

                                {{-- Document compliance --}}

                                <td id="compliance-{{ $r->id }}"
                                    class="px-4 py-4">

                                    @if ($ok)

                                        <div class="queue-compliance-panel rounded-xl border p-3"
                                             data-compliance="complete">

                                            <div class="flex items-start gap-2">

                                                <svg class="mt-0.5 h-5 w-5 shrink-0"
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

                                                <span class="text-sm font-semibold">

                                                    All acknowledged

                                                </span>

                                            </div>

                                        </div>

                                    @else

                                        <div class="queue-compliance-panel rounded-xl border p-3"
                                             data-compliance="missing">

                                            <div class="flex items-start gap-2">

                                                <svg class="mt-0.5 h-5 w-5 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.75"
                                                     stroke-linecap="round"
                                                     aria-hidden="true">

                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path d="M12 8v4 M12 16h.01"/>

                                                </svg>

                                                <p class="text-sm font-semibold">

                                                    Missing acknowledgement

                                                </p>

                                            </div>

                                            <p class="mt-2 break-words text-xs leading-relaxed">

                                                Must acknowledge: {{ implode(', ', $missing) }}.

                                            </p>

                                        </div>

                                    @endif

                                </td>

                                {{-- Reservation management actions --}}

                                <td class="px-4 py-4">

                                    <div class="queue-action-stack flex flex-col gap-3">

                                        {{-- Pending requests --}}

                                        @if ($r->status === \App\Enums\ReservationStatus::Pending)

                                            <form method="POST"
                                                  action="{{ route('reservations.approve', $r) }}"
                                                  class="w-full">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        @disabled(! $ok)
                                                        aria-describedby="compliance-{{ $r->id }}"
                                                        class="queue-approve-button inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40">

                                                    <svg class="h-5 w-5 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="m5 12 4 4L19 6"/>

                                                    </svg>

                                                    Approve

                                                </button>

                                            </form>

                                            <form method="POST"
                                                  action="{{ route('reservations.reject', $r) }}"
                                                  data-confirm="Reject this request?"
                                                  class="queue-action-panel w-full space-y-2 rounded-xl border p-3">

                                                @csrf
                                                @method('PATCH')

                                                <label for="rejection-reason-{{ $r->id }}"
                                                       class="block text-xs font-semibold">

                                                    Rejection reason (optional)

                                                </label>

                                                <input id="rejection-reason-{{ $r->id }}"
                                                       name="rejection_reason"
                                                       maxlength="1000"
                                                       value="{{ old('rejection_reason') }}"
                                                       placeholder="Enter a reason"
                                                       class="min-h-11 w-full rounded-lg border-slate-300 text-sm">

                                                <button type="submit"
                                                        class="queue-reject-button inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white">

                                                    <svg class="h-4 w-4 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         aria-hidden="true">

                                                        <path d="M6 6l12 12 M18 6L6 18"/>

                                                    </svg>

                                                    Reject

                                                </button>

                                            </form>

                                        {{-- Approved requests --}}

                                        @elseif ($r->status === \App\Enums\ReservationStatus::Approved)

                                            <form method="POST"
                                                  action="{{ route('reservations.handover', $r) }}"
                                                  class="w-full">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        @disabled(! $ok)
                                                        aria-describedby="compliance-{{ $r->id }}"
                                                        class="queue-handover-button inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40">

                                                    <svg class="h-5 w-5 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.75"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="M3 7h18 M3 17h18 M7 3l-4 4 4 4 M17 13l4 4-4 4"/>

                                                    </svg>

                                                    Hand over

                                                </button>

                                            </form>

                                            <form method="POST"
                                                  action="{{ route('reservations.revoke', $r) }}"
                                                  data-confirm="Cancel this approved booking?"
                                                  class="queue-action-panel w-full space-y-2 rounded-xl border p-3">

                                                @csrf
                                                @method('PATCH')

                                                <label for="cancellation-reason-{{ $r->id }}"
                                                       class="block text-xs font-semibold">

                                                    Cancellation reason (required)

                                                </label>

                                                <input id="cancellation-reason-{{ $r->id }}"
                                                       name="cancellation_reason"
                                                       required
                                                       minlength="5"
                                                       maxlength="1000"
                                                       placeholder="Enter cancellation reason"
                                                       class="min-h-11 w-full rounded-lg border-slate-300 text-sm">

                                                <button type="submit"
                                                        class="reservation-action-danger inline-flex min-h-11 w-full items-center justify-center rounded-lg border px-3 py-2 text-sm font-semibold">

                                                    Cancel booking

                                                </button>

                                            </form>

                                        {{-- Checked-out equipment --}}


{{-- Checked-out equipment --}}

@elseif ($r->status === \App\Enums\ReservationStatus::CheckedOut)

    <details class="queue-return-disclosure"
             @if ($errors->has('return_condition') || $errors->has('return_notes')) open @endif>

        <summary class="queue-return-trigger">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M3 12a9 9 0 1 0 3-6.7 M3 4v6h6"/>

            </svg>

            <span>Receive return</span>

            <svg class="queue-return-chevron"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 aria-hidden="true">

                <path d="m6 9 6 6 6-6"/>

            </svg>

        </summary>

        <form method="POST"
              action="{{ route('reservations.return', $r) }}"
              data-confirm="Record this item as returned?"
              class="queue-return-form">

            @csrf
            @method('PATCH')

            <p class="queue-return-heading">
                Equipment condition
            </p>

            @include('reservations._return-condition')

            <button type="submit"
                    class="queue-return-submit">

                Confirm return

            </button>

        </form>

    </details>

    <a href="{{ route('reservations.show', $r) }}"
       class="queue-view-booking">

        View reservation details

    </a>


                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="p-6">

                                    <x-empty-state>

                                        {{ $activeFilters
                                            ? 'No reservations match your filters.'
                                            : 'No open reservations for your lab.' }}

                                    </x-empty-state>

                                    @if ($activeFilters)

                                        <div class="mt-4 flex justify-center">

                                            <a href="{{ route('reservations.queue', ['clear' => 1]) }}"
                                               class="reservation-action-secondary inline-flex min-h-11 items-center rounded-xl border px-4 py-2 text-sm font-semibold">

                                                Clear filters

                                            </a>

                                        </div>

                                    @endif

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
