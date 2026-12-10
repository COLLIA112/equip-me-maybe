
<x-app-layout>

    @php
        $isBorrower = auth()->user()->isBorrower();
        $isManager = $role === \App\Enums\Role::LabManager;

        $packageIcon = 'M12 3 3 8l9 5 9-5-9-5z M3 8v8l9 5 9-5V8 M12 13v8';

        $calendarIcon = 'M8 2v4 M16 2v4 M3 10h18 M3 4h18v17H3z';

        $documentIcon = 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z M14 2v6h6 M8 13h8 M8 17h8';

        $clockIcon = 'M12 8v4l3 2 M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z';

        $statIcons = [
            'pending requests' => $clockIcon,
            'upcoming reservations' => $calendarIcon,
            'active checkouts' => $packageIcon,
            'available equipment' => $packageIcon,
            'pending documents' => $documentIcon,
        ];

        $quickActions = [
            [
                'label' => 'Browse equipment',
                'description' => 'Explore the equipment catalog',
                'url' => route('equipment.index'),
                'icon' => $packageIcon,
                'tone' => 'blue',
            ],
        ];

        if ($isBorrower) {
            $quickActions[] = [
                'label' => 'My reservations',
                'description' => 'View and track your requests',
                'url' => route('reservations.index'),
                'icon' => $calendarIcon,
                'tone' => 'violet',
            ];

            $quickActions[] = [
                'label' => 'Required documents',
                'description' => 'Review safety requirements',
                'url' => route('documents.checklist'),
                'icon' => $documentIcon,
                'tone' => 'emerald',
            ];

            if (\Illuminate\Support\Facades\Route::has('wishlist.index')) {
                $quickActions[] = [
                    'label' => 'My wishlist',
                    'description' => 'View your saved equipment',
                    'url' => route('wishlist.index'),
                    'icon' => 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z',
                    'tone' => 'rose',
                ];
            }
        } elseif ($isManager) {
            $quickActions[] = [
                'label' => 'Requests needing approval',
                'description' => 'Review pending requests',
                'url' => route('reservations.queue', ['status' => 'pending']),
                'icon' => $clockIcon,
                'tone' => 'amber',
            ];

            $quickActions[] = [
                'label' => 'Overdue returns',
                'description' => 'Monitor overdue equipment',
                'url' => route('reservations.queue', ['overdue' => 1]),
                'icon' => 'M12 3 2 21h20L12 3z M12 9v4 M12 17h.01',
                'tone' => 'rose',
            ];

            $quickActions[] = [
                'label' => 'Reservation queue',
                'description' => 'Manage reservation requests',
                'url' => route('reservations.queue'),
                'icon' => 'M8 6h13 M8 12h13 M8 18h13 M3 6h1 M3 12h1 M3 18h1',
                'tone' => 'violet',
            ];

            $quickActions[] = [
                'label' => 'Add equipment',
                'description' => 'Register new equipment',
                'url' => route('equipment.create'),
                'icon' => 'M12 5v14 M5 12h14',
                'tone' => 'emerald',
            ];

            $quickActions[] = [
                'label' => 'Report a breakdown',
                'description' => 'Manage equipment maintenance',
                'url' => route('maintenance.index'),
                'icon' => 'M14 6l4 4 M5 19l9-9 M16 3a5 5 0 0 0-6 6L3 16v5h5l7-7a5 5 0 0 0 6-6l-4 3-4-4 3-4z',
                'tone' => 'blue',
            ];
        }

        $statTones = [
            'blue',
            'emerald',
            'amber',
            'violet',
            'rose',
        ];
    @endphp

    {{-- PAGE HEADER --}}

    <x-slot name="header">

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">
                    {{ $role->label() }} workspace
                </p>

                <h1 class="page-title break-words">
                    Welcome, {{ auth()->user()->name }}
                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    @if ($isBorrower)
                        Here's an overview of your equipment reservations and borrowing activity.
                    @else
                        Monitor equipment, reservations and laboratory activity from your dashboard.
                    @endif
                </p>

            </div>

            <div class="dashboard-date flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">

                <svg class="h-5 w-5 shrink-0 text-blue-700"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.75"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true"
                     focusable="false">

                    <path d="{{ $calendarIcon }}"/>

                </svg>

                <div>

                    <p class="text-xs font-semibold text-slate-600">
                        Today
                    </p>

                    <time datetime="{{ \App\Support\ScheduleTime::localNow()->toDateString() }}"
                          class="text-sm font-bold text-slate-900">
                        {{ \App\Support\ScheduleTime::localNow()->format('M d, Y') }}
                    </time>

                </div>

            </div>

        </div>

    </x-slot>

    <div class="dashboard-page space-y-7">

        {{-- WELCOME HERO --}}

        <section aria-labelledby="dashboard-welcome"
                 class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8 lg:p-10">

            <div class="dashboard-hero-decoration"
                 aria-hidden="true">
            </div>

            <div class="relative grid items-center gap-6 lg:grid-cols-[minmax(0,1fr)_15rem]">

                <div class="min-w-0">

                    <span class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">

                        <span class="h-2 w-2 rounded-full bg-blue-200"
                              aria-hidden="true">
                        </span>

                        Equip Me Maybe

                    </span>

                    <h2 id="dashboard-welcome"
                        class="mt-5 text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl">

                        @if ($isBorrower)
                            Ready for your next project?
                        @else
                            Your laboratory at a glance
                        @endif

                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100 sm:text-base">

                        @if ($isBorrower)
                            Explore available laboratory equipment,
                            manage your reservations and stay updated
                            on your borrowing activity.
                        @else
                            Keep track of equipment availability,
                            reservation requests and maintenance activity.
                        @endif

                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">

                        <a href="{{ route('equipment.index') }}"
                           class="dashboard-hero-button inline-flex min-h-11 items-center gap-2 rounded-xl px-5 py-3 text-sm font-bold">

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

                            Browse equipment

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

                        @if ($isBorrower)

                            <a href="{{ route('reservations.index') }}"
                               class="dashboard-hero-secondary inline-flex min-h-11 items-center rounded-xl border border-white/40 bg-white/10 px-5 py-3 text-sm font-semibold text-white">

                                My reservations

                            </a>

                        @elseif ($isManager)

                            <a href="{{ route('reservations.queue') }}"
                               class="dashboard-hero-secondary inline-flex min-h-11 items-center rounded-xl border border-white/40 bg-white/10 px-5 py-3 text-sm font-semibold text-white">

                                Reservation queue

                            </a>

                        @endif

                    </div>

                </div>

                {{-- Decorative equipment illustration --}}

                <div class="dashboard-hero-art hidden justify-center lg:flex"
                     aria-hidden="true">

                    <svg viewBox="0 0 240 220"
                         class="h-auto w-full max-w-60"
                         fill="none"
                         focusable="false">

                        <circle cx="120" cy="110" r="100"
                                fill="white"
                                fill-opacity=".04"/>

                        <circle cx="120" cy="110" r="78"
                                stroke="#BFDBFE"
                                stroke-opacity=".25"
                                stroke-dasharray="5 7"/>

                        <ellipse cx="120" cy="190"
                                 rx="78" ry="12"
                                 fill="#020617"
                                 fill-opacity=".22"/>

                        <path d="M120 40 194 80 120 122 46 80Z"
                              fill="#93C5FD"
                              stroke="#DBEAFE"
                              stroke-width="2"/>

                        <path d="M46 80 120 122 120 190 46 148Z"
                              fill="#2563EB"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <path d="M120 122 194 80 194 148 120 190Z"
                              fill="#1E40AF"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <path d="M84 61 157 102"
                              stroke="#EFF6FF"
                              stroke-width="8"
                              stroke-linecap="round"
                              opacity=".8"/>

                        <path d="M157 102V130"
                              stroke="#EFF6FF"
                              stroke-width="8"
                              stroke-linecap="round"
                              opacity=".8"/>

                        <rect x="15" y="27"
                              width="48" height="48"
                              rx="13"
                              fill="#EFF6FF"/>

                        <path d="M30 51h18 M39 42v18"
                              stroke="#1D4ED8"
                              stroke-width="3"
                              stroke-linecap="round"/>

                        <rect x="174" y="20"
                              width="48" height="48"
                              rx="13"
                              fill="#DBEAFE"/>

                        <path d="m188 44 7 7 13-15"
                              stroke="#1D4ED8"
                              stroke-width="3"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                        <circle cx="24" cy="151"
                                r="5"
                                fill="#93C5FD"/>

                        <circle cx="218" cy="118"
                                r="6"
                                fill="#BFDBFE"/>

                    </svg>

                </div>

            </div>

        </section>

        {{-- STATISTICS --}}

        <section aria-labelledby="overview-heading">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="overview-heading"
                        class="text-xl font-bold text-slate-950">
                        Overview
                    </h2>

                    <p class="mt-1 text-sm text-slate-600">
                        Your current activity and equipment statistics.
                    </p>

                </div>

                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-600">
                    Activity summary
                </span>

            </div>

            <div class="dashboard-stats grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">

                @foreach ($stats as $label => $value)

                    @php
                        $statUrl = $statLinks[$label] ?? null;
                    @endphp

                    @if ($statUrl)

                        <a href="{{ $statUrl }}"
                           data-dashboard-stat-link
                           class="dashboard-stat-link group block h-full cursor-pointer rounded-2xl focus-visible:ring-2 focus-visible:ring-blue-700 focus-visible:ring-offset-2">

                    @endif

                    <x-card class="dashboard-stat"
                            data-tone="{{ $statTones[$loop->index % count($statTones)] }}">

                        <div class="flex items-start justify-between gap-3">

                            <div class="min-w-0">

                                <dl>

                                    <dt class="stat-label break-words">
                                        {{ $label }}
                                    </dt>

                                    <dd class="stat-number">
                                        {{ $value }}
                                    </dd>

                                </dl>

                            </div>

                            <span class="dashboard-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                                  aria-hidden="true">

                                <svg class="h-6 w-6"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     focusable="false">

                                    <path d="{{ $statIcons[strtolower($label)] ?? 'M3 3v18h18 M7 14l4-4 4 4 6-6' }}"/>

                                </svg>

                            </span>

                        </div>

                    </x-card>

                    @if ($statUrl)

                        </a>

                    @endif

                @endforeach

            </div>

        </section>

        {{-- QUICK ACTIONS --}}

        <section aria-labelledby="quick-actions-heading">

            <div class="mb-4">

                <h2 id="quick-actions-heading"
                    class="text-xl font-bold text-slate-950">
                    Quick actions
                </h2>

                <p class="mt-1 text-sm text-slate-600">
                    Easily access frequently used tools.
                </p>

            </div>

            <ul class="dashboard-actions grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">

                @foreach ($quickActions as $action)

                    <li class="min-w-0">

                        <a href="{{ $action['url'] }}"
                           data-tone="{{ $action['tone'] }}"
                           class="dashboard-action group flex h-full min-h-11 flex-col rounded-2xl border p-4 sm:p-5">

                            <div class="flex items-center justify-between gap-3">

                                <span class="dashboard-action-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                                      aria-hidden="true">

                                    <svg class="h-6 w-6"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.75"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         focusable="false">

                                        <path d="{{ $action['icon'] }}"/>

                                    </svg>

                                </span>

                                <svg class="dashboard-action-arrow h-5 w-5 shrink-0 text-slate-500"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="M7 17 17 7 M7 7h10v10"/>

                                </svg>

                            </div>

                            <span class="mt-4 block break-words text-sm font-bold text-slate-950 group-hover:underline">

                                {{ $action['label'] }}

                            </span>

                            <span class="mt-1 block text-xs leading-relaxed text-slate-600">

                                {{ $action['description'] }}

                            </span>

                        </a>

                    </li>

                @endforeach

            </ul>

        </section>

        {{-- MAIN DASHBOARD PANELS --}}

        <div class="grid items-start gap-5 {{ $isBorrower || $isManager ? 'xl:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]' : '' }}">

            {{-- RECENT RESERVATIONS --}}

            <x-card class="dashboard-panel">

                <section aria-labelledby="recent-reservations-heading">

                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                        <div>

                            <h2 id="recent-reservations-heading"
                                class="text-lg font-bold text-slate-950">
                                Recent reservations
                            </h2>

                            <p class="mt-1 text-sm text-slate-600">
                                Latest reservation and borrowing activity.
                            </p>

                        </div>

                        @if ($isBorrower)

                            <a href="{{ route('reservations.index') }}"
                               class="inline-flex min-h-11 items-center text-sm font-semibold text-blue-700 underline underline-offset-4">
                                View all
                            </a>

                        @elseif ($isManager)

                            <a href="{{ route('reservations.queue') }}"
                               class="inline-flex min-h-11 items-center text-sm font-semibold text-blue-700 underline underline-offset-4">
                                View queue
                            </a>

                        @endif

                    </div>

                    <div class="divide-y divide-slate-200">

                        @forelse ($recent as $reservation)

                            <div class="dashboard-activity-row flex flex-wrap items-center justify-between gap-3 py-4">

                                <div class="flex min-w-0 flex-1 items-start gap-3">

                                    <span class="dashboard-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"
                                          aria-hidden="true">

                                        <svg class="h-5 w-5"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.75"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="{{ $packageIcon }}"/>

                                        </svg>

                                    </span>

                                    <div class="min-w-0">

                                        <a href="{{ route('reservations.show', $reservation) }}"
                                           class="break-words text-sm font-semibold text-blue-700 underline underline-offset-4">

                                            {{ $reservation->equipment->name }}

                                        </a>

                                        <p class="mt-1 text-xs text-slate-600">

                                            Reservation #{{ $reservation->id }}

                                        </p>

                                        <p class="mt-1 text-xs text-slate-600">

                                            <time datetime="{{ $reservation->starts_at->toIso8601String() }}">
                                                {{ \App\Support\ScheduleTime::toLocal($reservation->starts_at)->format('M j, Y g:i A') }}
                                            </time>

                                        </p>

                                        @if ($isManager)

                                            <p class="mt-1 break-words text-xs text-slate-600">
                                                Borrower: {{ $reservation->user->name }}
                                            </p>

                                        @endif

                                    </div>

                                </div>

                                <div class="flex flex-wrap items-center gap-2">

                                    <x-badge :status="$reservation->status" />

                                    @if (
                                        $reservation->status === \App\Enums\ReservationStatus::CheckedOut
                                        && $reservation->ends_at->isPast()
                                    )

                                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">
                                            Overdue
                                        </span>

                                    @endif

                                </div>

                            </div>

                        @empty

                            <x-empty-state>
                                There is no reservation activity yet.
                            </x-empty-state>

                        @endforelse

                    </div>

                </section>

            </x-card>

            {{-- BORROWER DOCUMENT PROGRESS --}}

            @if ($isBorrower)

                <x-card class="dashboard-panel">

                    <section aria-labelledby="documents-heading">

                        <div class="flex items-start gap-3">

                            <span class="dashboard-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"
                                  aria-hidden="true">

                                <svg class="h-6 w-6"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="{{ $documentIcon }}"/>

                                </svg>

                            </span>

                            <div class="min-w-0">

                                <h2 id="documents-heading"
                                    class="text-lg font-bold text-slate-950">
                                    Documents still to acknowledge
                                </h2>

                                <p class="mt-1 text-sm text-slate-600">
                                    Complete the requirements for your reservations.
                                </p>

                            </div>

                        </div>

                        <div class="dashboard-progress-panel mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">

                            <div class="flex flex-wrap items-center justify-between gap-2">

                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-600">
                                    Completion
                                </span>

                                <span class="text-xs font-bold text-blue-700">
                                    {{ $documentAcknowledged }} of {{ $documentTotal }} acknowledged
                                </span>

                            </div>

                            <p class="mt-2 text-3xl font-bold text-slate-950">

                                {{ $documentTotal > 0 ? round(($documentAcknowledged / $documentTotal) * 100) : 100 }}%

                            </p>

                            <progress
                                class="mt-3 h-3 w-full accent-blue-700"
                                value="{{ $documentAcknowledged }}" max="{{ max(1, $documentTotal) }}"
                                aria-label="Required document acknowledgement progress"
                                aria-valuetext="{{ $documentAcknowledged }} of {{ $documentTotal }} documents acknowledged">
                                {{ $documentAcknowledged }} of {{ $documentTotal }}
                            </progress>

                            <p class="mt-2 text-xs text-slate-600">
                                @if ($documentTotal === 0)
                                    No documents required.
                                @else
                                    {{ max(0, $documentTotal - $documentAcknowledged) }} remaining
                                @endif
                            </p>

                        </div>

                        <div class="mt-4 space-y-3">

                            @forelse ($pendingDocuments as $document)

                                <div class="dashboard-list-item rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm">

                                    <a href="{{ route('documents.checklist') }}"
                                       class="break-words font-semibold text-blue-700 underline underline-offset-4">

                                        {{ $document->title }}

                                    </a>

                                    <p class="mt-1 text-xs text-slate-600">

                                        Required for {{ $document->equipment->name }}

                                    </p>

                                </div>

                            @empty

                                <div class="flex items-start gap-3 rounded-xl bg-green-50 p-4 text-green-800">

                                    <svg class="h-5 w-5 shrink-0"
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

                                    <p class="text-sm font-medium">
                                        All required documents for your open reservations are acknowledged.
                                    </p>

                                </div>

                            @endforelse

                        </div>

                        <a href="{{ route('documents.checklist') }}"
                           class="mt-5 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                            Open document checklist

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

                    </section>

                </x-card>

            @endif

            {{-- LAB MANAGER MAINTENANCE --}}

            @if ($isManager)

                <x-card class="dashboard-panel">

                    <section aria-labelledby="maintenance-heading">

                        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                            <div>

                                <h2 id="maintenance-heading"
                                    class="text-lg font-bold text-slate-950">
                                    Recent maintenance
                                </h2>

                                <p class="mt-1 text-sm text-slate-600">
                                    Monitor equipment issues and repair activity.
                                </p>

                            </div>

                            <a href="{{ route('maintenance.index') }}"
                               class="inline-flex min-h-11 items-center text-sm font-semibold text-blue-700 underline underline-offset-4">
                                View all
                            </a>

                        </div>

                        <div class="divide-y divide-slate-200">

                            @forelse ($recentMaintenance as $log)

                                <div class="dashboard-activity-row flex flex-wrap items-center justify-between gap-3 py-4">

                                    <div class="min-w-0">

                                        <a href="{{ route('equipment.show', $log->equipment) }}"
                                           class="break-words text-sm font-semibold text-blue-700 underline underline-offset-4">

                                            {{ $log->equipment->name }}

                                        </a>

                                        <p class="mt-1 break-words text-sm text-slate-600">

                                            {{ $log->issue }}

                                        </p>

                                    </div>

                                    <x-badge :status="$log->resolved_at ? 'completed' : 'under_repair'" />

                                </div>

                            @empty

                                <x-empty-state>
                                    No maintenance activity yet.
                                </x-empty-state>

                            @endforelse

                        </div>

                    </section>

                </x-card>

            @endif

        </div>

        {{-- BORROWER RESERVATION SECTIONS --}}

        @if ($isBorrower)

            <div class="grid items-start gap-5 lg:grid-cols-2">

                {{-- UPCOMING RESERVATIONS --}}

                <x-card class="dashboard-panel">

                    <section aria-labelledby="upcoming-heading">

                        <div class="mb-5 flex items-start gap-3">

                            <span data-tone="violet"
                                  class="dashboard-action-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
                                  aria-hidden="true">

                                <svg class="h-5 w-5"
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

                                <h2 id="upcoming-heading"
                                    class="text-lg font-bold text-slate-950">
                                    Upcoming reservations
                                </h2>

                                <p class="mt-1 text-sm text-slate-600">
                                    Your scheduled equipment reservations.
                                </p>

                            </div>

                        </div>

                        <div class="space-y-3">

                            @forelse ($upcoming as $reservation)

                                <div class="dashboard-list-item flex flex-wrap items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4">

                                    <div class="dashboard-calendar-date flex min-w-14 shrink-0 flex-col items-center rounded-xl p-2"
                                         aria-hidden="true">

                                        <span class="text-xs font-bold uppercase">

                                            {{ \App\Support\ScheduleTime::toLocal($reservation->starts_at)->format('M') }}

                                        </span>

                                        <span class="text-2xl font-bold">

                                            {{ \App\Support\ScheduleTime::toLocal($reservation->starts_at)->format('d') }}

                                        </span>

                                    </div>

                                    <div class="min-w-0 flex-1">

                                        <a href="{{ route('reservations.show', $reservation) }}"
                                           class="break-words text-sm font-semibold text-blue-700 underline underline-offset-4">

                                            {{ $reservation->equipment->name }}

                                        </a>

                                        <p class="mt-2 text-xs text-slate-600">

                                            Scheduled for

                                            <time datetime="{{ $reservation->starts_at->toIso8601String() }}">
                                                {{ \App\Support\ScheduleTime::toLocal($reservation->starts_at)->format('M j, Y g:i A') }}
                                            </time>

                                        </p>

                                        <div class="mt-3">

                                            <x-badge :status="$reservation->status" />

                                        </div>

                                    </div>

                                </div>

                            @empty

                                <x-empty-state>
                                    You have no upcoming approved reservations.
                                </x-empty-state>

                            @endforelse

                        </div>

                    </section>

                </x-card>

                {{-- ACTIVE CHECKOUTS --}}

                <x-card class="dashboard-panel">

                    <section aria-labelledby="active-checkouts-heading">

                        <div class="mb-5 flex items-start gap-3">

                            <span data-tone="amber"
                                  class="dashboard-action-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
                                  aria-hidden="true">

                                <svg class="h-5 w-5"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="{{ $packageIcon }}"/>

                                </svg>

                            </span>

                            <div class="min-w-0">

                                <h2 id="active-checkouts-heading"
                                    class="text-lg font-bold text-slate-950">
                                    Active checkouts
                                </h2>

                                <p class="mt-1 text-sm text-slate-600">
                                    Equipment currently borrowed by you.
                                </p>

                            </div>

                        </div>

                        <div class="space-y-3">

                            @forelse ($active as $reservation)

                                <div class="dashboard-list-item rounded-xl border border-slate-200 bg-slate-50 p-4">

                                    <div class="flex items-start gap-3">

                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700"
                                              aria-hidden="true">

                                            <svg class="h-5 w-5"
                                                 viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="1.75"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">

                                                <path d="{{ $packageIcon }}"/>

                                            </svg>

                                        </span>

                                        <div class="min-w-0 flex-1">

                                            <a href="{{ route('reservations.show', $reservation) }}"
                                               class="break-words text-sm font-semibold text-blue-700 underline underline-offset-4">

                                                {{ $reservation->equipment->name }}

                                            </a>

                                            <p class="mt-2 text-xs text-slate-600">

                                                Return by

                                                <time datetime="{{ $reservation->ends_at->toIso8601String() }}">
                                                    {{ \App\Support\ScheduleTime::toLocal($reservation->ends_at)->format('M j, Y g:i A') }}
                                                </time>

                                            </p>

                                            <div class="mt-3 flex flex-wrap gap-2">

                                                <x-badge :status="$reservation->status" />

                                                @if ($reservation->ends_at->isPast())

                                                    <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">
                                                        Overdue
                                                    </span>

                                                @endif

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            @empty

                                <x-empty-state>
                                    You have no active checkouts.
                                </x-empty-state>

                            @endforelse

                        </div>

                    </section>

                </x-card>

            </div>

        @endif

        {{-- DASHBOARD FOOTER --}}

        <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 py-4">

            <p class="text-xs text-slate-600">
                Equip Me Maybe &middot; Equipment Management System
            </p>

            <a href="{{ route('profile.edit') }}"
               class="inline-flex min-h-11 items-center gap-2 text-xs font-semibold text-blue-700 underline underline-offset-4">

                Manage your account

                <svg class="h-4 w-4"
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

        </footer>

    </div>

</x-app-layout>
