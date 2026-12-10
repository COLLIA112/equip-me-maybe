
@php
    $viewer = auth()->user();

    $unread = $viewer->unreadNotifications()->count();

    $routeName = request()->route()?->getName() ?? '';

    $listName = match (true) {
        str_starts_with($routeName, 'equipment.'),
        str_starts_with($routeName, 'documents.') => 'equipment.index',

        str_starts_with($routeName, 'reservations.') =>
            $viewer->isBorrower()
                ? 'reservations.index'
                : ($viewer->hasRole(\App\Enums\Role::LabManager)
                    ? 'reservations.queue'
                    : 'department.index'),

        str_starts_with($routeName, 'maintenance.') => 'maintenance.index',

        str_starts_with($routeName, 'department.') => 'department.index',

        default => null,
    };

    $back = $listName
        ? session(
            'list_back.'.$viewer->id.'.'.$listName,
            route($listName, [], false)
        )
        : null;

    // Only accept local paths.
    if ($back && (
        ! str_starts_with($back, '/') ||
        str_starts_with($back, '//') ||
        str_contains($back, '\\')
    )) {
        $back = route($listName, [], false);
    }
@endphp

<div class="workspace-toolbar border-b border-slate-200 bg-white print:hidden">
    <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6 lg:px-8"
         style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px;">
        {{-- Breadcrumb navigation --}}
        <nav aria-label="Breadcrumb"
             class="flex flex-wrap items-center gap-2 text-sm text-slate-600"
             style="flex: 1 1 12rem; min-width: 0;">

            <a href="{{ route('dashboard') }}"
               class="font-semibold text-blue-700 hover:underline">

                Home

            </a>

            @if ($listName)

                <span aria-hidden="true">/</span>

                <a href="{{ $back }}"
                   class="font-semibold text-blue-700 hover:underline">

                    {{ match ($listName) {
                        'equipment.index' => 'Equipment',
                        'reservations.index' => 'My reservations',
                        'reservations.queue' => 'Reservation queue',
                        'maintenance.index' => 'Maintenance',
                        default => 'Department'
                    } }}

                </a>

                @if ($routeName !== $listName)

                    <span aria-hidden="true">/</span>

                    <span aria-current="page">

                        {{ str($routeName)->afterLast('.')->replace('-', ' ')->headline() }}

                    </span>

                    <a href="{{ $back }}"
                       class="workspace-back-link ml-auto font-semibold text-blue-700 hover:underline">

                        Back to list

                    </a>

                @endif

            @else

                <span aria-hidden="true">/</span>

                <span aria-current="page">

                    {{ str($routeName)->before('.')->headline() }}

                </span>

            @endif

        </nav>

        @if (Route::has('notifications.index'))
            <div style="margin-left:auto; flex:0 0 auto;">
                <a href="{{ route('notifications.index') }}"
                   class="workspace-notification-link inline-flex min-h-11 items-center gap-2 rounded-lg px-2 font-semibold text-blue-700"
                   aria-label="Notifications, {{ $unread }} unread">

                    <svg aria-hidden="true"
                         focusable="false"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         class="h-5 w-5 shrink-0">

                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>

                    </svg>

                    <span>Notifications</span>

                    <span class="min-w-6 shrink-0 rounded-full bg-blue-100 px-2 py-0.5 text-center text-xs tabular-nums text-blue-800">

                        {{ $unread }}

                    </span>

                </a>
            </div>
        @endif
    </div>
</div>
