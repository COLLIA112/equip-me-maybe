
@php
    $viewer = auth()->user();

    $preferences = $viewer->preferences ?? [];

    $theme = in_array(
        $preferences['theme'] ?? 'system',
        ['light', 'dark', 'system'],
        true
    ) ? ($preferences['theme'] ?? 'system') : 'system';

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

    <div class="workspace-toolbar-inner mx-auto grid max-w-7xl grid-cols-1 items-center gap-3 px-4 py-3 sm:px-6 lg:grid-cols-[minmax(0,1fr)_auto] lg:px-8">

        {{-- Global equipment search --}}

        @if ($routeName !== 'equipment.index' || request()->filled('model'))

            <form method="GET"
                  action="{{ route('equipment.index') }}"
                  role="search"
                  aria-label="All equipment"
                  class="workspace-global-search"
                  style="display:grid!important;grid-template-columns:minmax(0,1fr) auto;gap:8px;align-items:center;width:100%;min-width:0;">


                <label for="global-search" class="sr-only">

                    Search equipment by name, serial or code

                </label>

                <input id="global-search"
                    data-global-search
                    type="search"
                    name="q"
                    placeholder="Search equipment..."
                    maxlength="150"
                    aria-keyshortcuts="Alt+/"
                    class="min-h-11 w-full min-w-0 rounded-xl border-slate-300 text-base"
                    style="width:100%;min-width:0;margin:0;">

                <button type="submit"
        aria-label="Search equipment"
        class="workspace-search-submit">

    <svg viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round"
         class="h-5 w-5"
         aria-hidden="true">

        <circle cx="11" cy="11" r="7"/>
        <path d="m16 16 5 5"/>

    </svg>

</button>
            </form>

        @endif

        {{-- Workspace actions --}}

        <div class="workspace-toolbar-actions text-sm">

            @if (Route::has('notifications.index'))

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

            @endif

            {{-- Display preferences --}}

            <details class="workspace-display-settings relative">

                <summary class="min-h-11 cursor-pointer rounded-lg px-2 py-3 font-semibold text-blue-700">

                    Display settings

                </summary>

                <form method="POST"
                      action="{{ route('preferences.update') }}"
                      class="workspace-preferences-form rounded-xl border border-slate-200 bg-white p-4 shadow-lg">

                    @csrf
                    @method('PATCH')

                    <label for="display-theme"
                           class="block font-medium">

                        Color theme

                    </label>

                    <select id="display-theme"
                            name="theme"
                            class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                        @foreach ([
                            'system' => 'Use device setting',
                            'light' => 'Light',
                            'dark' => 'Dark'
                        ] as $value => $label)

                            <option value="{{ $value }}" @selected($theme === $value)>
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                    <input type="hidden"
                           name="remember_filters"
                           value="0">

                    <label class="mt-4 flex items-start gap-2">

                        <input type="checkbox"
                               name="remember_filters"
                               value="1"
                               @checked($preferences['remember_filters'] ?? true)
                               class="mt-1 shrink-0 rounded border-slate-300">

                        <span>

                            Remember my sort and filter choices

                        </span>

                    </label>

                    <button type="submit"
                            class="mt-4 min-h-11 w-full rounded-lg bg-blue-700 px-3 font-semibold text-white">

                        Save preferences

                    </button>

                </form>

            </details>

        </div>

    </div>

    {{-- Breadcrumb navigation --}}

    <nav aria-label="Breadcrumb"
         class="workspace-breadcrumb mx-auto flex max-w-7xl flex-wrap items-center gap-2 px-4 pb-3 text-sm text-slate-600 sm:px-6 lg:px-8">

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

</div>
