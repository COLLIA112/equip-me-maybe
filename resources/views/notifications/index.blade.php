
<x-app-layout>

    @php
        $pageNotifications = $notifications->getCollection();

        $unreadCount = $pageNotifications
            ->filter(fn ($notification) => ! $notification->read_at)
            ->count();

        $readCount = $pageNotifications->count() - $unreadCount;

        $bellIcon = 'M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M10 21h4';

        $checkIcon = 'm5 12 4 4L19 6';

        $inboxIcon = 'M4 4h16l2 11v5H2v-5L4 4z M2 15h6l2 3h4l2-3h6';

        $notificationStats = [
            [
                'label' => 'Total notifications',
                'value' => $notifications->total(),
                'description' => 'All matching notifications',
                'tone' => 'blue',
                'icon' => $bellIcon,
            ],
            [
                'label' => 'Unread messages',
                'value' => $unreadCount,
                'description' => 'On this page',
                'tone' => 'amber',
                'icon' => $inboxIcon,
            ],
            [
                'label' => 'Read messages',
                'value' => $readCount,
                'description' => 'On this page',
                'tone' => 'emerald',
                'icon' => $checkIcon,
            ],
        ];
    @endphp

    {{-- PAGE HEADER --}}

    <x-slot name="header">

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">

                    Communication Center

                </p>

                <h1 class="page-title">

                    Notifications

                </h1>

                <p class="mt-2 text-sm text-slate-600">

                    Stay updated on reservations, equipment activity
                    and return reminders.

                </p>

            </div>

            @if ($notifications->isNotEmpty())

                <form method="POST"
                      action="{{ route('notifications.read-all') }}">

                    @csrf

                    <button type="submit"
                            class="notification-read-all inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                        <svg class="h-5 w-5 shrink-0"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true"
                             focusable="false">

                            <path d="m3 12 4 4 9-9"/>
                            <path d="m11 16 3 3 7-10"/>

                        </svg>

                        Mark all as read

                    </button>

                </form>

            @endif

        </div>

    </x-slot>

    <div class="notification-center space-y-6">

        {{-- NOTIFICATION BANNER --}}

        <section aria-labelledby="notification-welcome-heading"
                 class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8">

            <div class="dashboard-hero-decoration"
                 aria-hidden="true">
            </div>

            <div class="relative flex items-center justify-between gap-6">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-100">

                        Your activity inbox

                    </p>

                    <h2 id="notification-welcome-heading"
                        class="mt-3 text-2xl font-bold text-white sm:text-3xl">

                        Stay connected. Stay informed.

                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100">

                        Keep track of reservation decisions, important
                        equipment updates and upcoming return reminders
                        in one convenient place.

                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">

                        <span class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">

                            <span class="h-2 w-2 rounded-full bg-blue-200"
                                  aria-hidden="true">
                            </span>

                            {{ $unreadCount }} unread on this page

                        </span>

                    </div>

                </div>

                {{-- Decorative inbox illustration --}}

                <div class="hidden shrink-0 sm:block"
                     aria-hidden="true">

                    <svg viewBox="0 0 190 160"
                         class="h-40 w-48"
                         fill="none"
                         focusable="false">

                        <circle cx="95" cy="80" r="73"
                                fill="white"
                                fill-opacity=".06"/>

                        <circle cx="95" cy="80" r="60"
                                stroke="#BFDBFE"
                                stroke-opacity=".3"
                                stroke-dasharray="4 6"/>

                        <rect x="24" y="57"
                              width="124" height="83"
                              rx="14"
                              fill="#1E3A8A"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <path d="M24 59 86 101 148 59"
                              fill="#2563EB"
                              stroke="#BFDBFE"
                              stroke-width="2"
                              stroke-linejoin="round"/>

                        <rect x="42" y="17"
                              width="88" height="67"
                              rx="10"
                              fill="#EFF6FF"/>

                        <rect x="55" y="32"
                              width="48" height="6"
                              rx="3"
                              fill="#60A5FA"/>

                        <rect x="55" y="45"
                              width="62" height="5"
                              rx="2.5"
                              fill="#BFDBFE"/>

                        <rect x="55" y="57"
                              width="39" height="5"
                              rx="2.5"
                              fill="#BFDBFE"/>

                        <path d="M24 75 86 115 148 75v49a16 16 0 0 1-16 16H40a16 16 0 0 1-16-16Z"
                              fill="#2563EB"
                              stroke="#BFDBFE"
                              stroke-width="2"
                              stroke-linejoin="round"/>

                        <circle cx="150" cy="42" r="30"
                                fill="#DBEAFE"/>

                        <path d="M162 39a12 12 0 0 0-24 0c0 9-5 11-5 13h34c0-2-5-4-5-13Z"
                              stroke="#1D4ED8"
                              stroke-width="2.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                        <path d="M146 58h8"
                              stroke="#1D4ED8"
                              stroke-width="3"
                              stroke-linecap="round"/>

                        <circle cx="170" cy="21" r="8"
                                fill="#60A5FA"
                                stroke="#DBEAFE"
                                stroke-width="2"/>

                    </svg>

                </div>

            </div>

        </section>

        {{-- NOTIFICATION OVERVIEW --}}

        <section aria-labelledby="notification-overview-heading">

            <div class="mb-4">

                <h2 id="notification-overview-heading"
                    class="text-xl font-bold text-slate-950">

                    Inbox overview

                </h2>

                <p class="mt-1 text-sm text-slate-600">

                    A summary of your notification activity.

                </p>

            </div>

            <div class="grid gap-4 sm:grid-cols-3">

                @foreach ($notificationStats as $stat)

                    <x-card class="notification-stat-card"
                            data-tone="{{ $stat['tone'] }}">

                        <div class="flex items-start justify-between gap-3">

                            <div class="min-w-0">

                                <dl>
                                    <dt class="stat-label">

                                        {{ $stat['label'] }}

                                    </dt>

                                    <dd class="stat-number">

                                        {{ $stat['value'] }}

                                    </dd>
                                </dl>

                            </div>

                            <span class="notification-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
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

                        <p class="mt-3 text-xs text-slate-600">

                            {{ $stat['description'] }}

                        </p>

                    </x-card>

                @endforeach

            </div>

        </section>

        {{-- NOTIFICATION LIST --}}

        <section aria-labelledby="notification-list-heading">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="notification-list-heading"
                        class="text-xl font-bold text-slate-950">

                        Recent notifications

                    </h2>

                    <p class="mt-1 text-sm text-slate-600">

                        Review updates and important system messages.

                    </p>

                </div>

                <x-list-summary :paginator="$notifications" />

            </div>

            <div class="notification-inbox space-y-4">

                @forelse ($notifications as $notification)

                    @php
                        $isUnread = ! $notification->read_at;

                        $notificationTitle = $notification->data['title']
                            ?? 'Notification';

                        $notificationUrl = $notification->data['url']
                            ?? '';

                        $hasSafeUrl =
                            is_string($notificationUrl)
                            && str_starts_with($notificationUrl, '/')
                            && ! str_starts_with($notificationUrl, '//')
                            && ! str_contains($notificationUrl, '\\')
                            && ! preg_match('/[\x00-\x20\x7f]/', $notificationUrl);
                    @endphp

                    <article class="ui-card notification-card premium-notification {{ $isUnread ? 'notification-unread' : '' }}"
                             data-unread="{{ $isUnread ? 'true' : 'false' }}"
                             aria-labelledby="notification-title-{{ $notification->id }}">

                        <div class="flex items-start gap-4">

                            {{-- Notification icon --}}

                            <span class="notification-message-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                                  aria-hidden="true">

                                <svg class="h-6 w-6"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     focusable="false">

                                    @if ($isUnread)

                                        <path d="{{ $bellIcon }}"/>

                                    @else

                                        <path d="{{ $inboxIcon }}"/>

                                    @endif

                                </svg>

                            </span>

                            {{-- Notification content --}}

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-start justify-between gap-3">

                                    <div class="min-w-0">

                                        <div class="flex flex-wrap items-center gap-2">

                                            <h3 id="notification-title-{{ $notification->id }}"
                                                class="break-words text-base font-bold text-slate-950">

                                                {{ $notificationTitle }}

                                            </h3>

                                            @if ($isUnread)

                                                <span class="notification-state-unread inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold">

                                                    <span class="notification-unread-dot h-2 w-2 shrink-0 rounded-full"
                                                          aria-hidden="true">
                                                    </span>

                                                    Unread

                                                </span>

                                            @else

                                                <span class="notification-state-read inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold">

                                                    <svg class="h-3.5 w-3.5"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="{{ $checkIcon }}"/>

                                                    </svg>

                                                    Read

                                                </span>

                                            @endif

                                        </div>

                                        {{-- Notification timestamp --}}

                                        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600">

                                            <span class="inline-flex items-center gap-1.5">

                                                <svg class="h-3.5 w-3.5 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.75"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path d="M12 7v5l3 2"/>

                                                </svg>

                                                <time datetime="{{ $notification->created_at->toIso8601String() }}">

                                                    {{ $notification->created_at->format('M j, Y g:i A') }}

                                                </time>

                                            </span>

                                            <span aria-hidden="true">&middot;</span>

                                            <span>

                                                {{ $notification->created_at->diffForHumans() }}

                                            </span>

                                        </div>

                                    </div>

                                </div>

                                {{-- Notification message --}}

                                <div class="notification-message-body mt-4 rounded-xl p-4">

                                    <p class="break-words text-sm leading-relaxed text-slate-700">

                                        {{ $notification->data['message'] ?? '' }}

                                    </p>

                                </div>

                                {{-- Notification actions --}}

                                @if ($hasSafeUrl || $isUnread)

                                    <div class="notification-actions mt-4 flex flex-wrap items-center gap-3">

                                        @if ($hasSafeUrl)

                                            <a href="{{ $notificationUrl }}"
                                               aria-label="View details: {{ $notificationTitle }}"
                                               class="notification-view-button reservation-action-primary inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">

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

                                        @endif

                                        @if ($isUnread)

                                            <form method="POST"
                                                  action="{{ route('notifications.read', $notification->id) }}">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        aria-label="Mark as read: {{ $notificationTitle }}"
                                                        class="notification-mark-button inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border px-4 py-2 text-sm font-semibold">

                                                    <svg class="h-4 w-4 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="{{ $checkIcon }}"/>

                                                    </svg>

                                                    Mark as read

                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                @endif

                            </div>

                        </div>

                    </article>

                @empty

                    {{-- EMPTY INBOX --}}

                    <x-card class="notification-empty-card text-center">

                        <div class="mx-auto max-w-md px-3 py-10 sm:py-14">

                            <div class="notification-empty-art mx-auto mb-6 flex h-32 w-32 items-center justify-center rounded-full"
                                 aria-hidden="true">

                                <svg viewBox="0 0 120 120"
                                     class="h-24 w-24"
                                     fill="none"
                                     focusable="false">

                                    <circle cx="60" cy="60" r="52"
                                            fill="currentColor"
                                            fill-opacity=".05"/>

                                    <rect x="18" y="45"
                                          width="84" height="57"
                                          rx="10"
                                          fill="currentColor"
                                          fill-opacity=".1"
                                          stroke="currentColor"
                                          stroke-width="2"/>

                                    <path d="M18 50 60 76 102 50"
                                          stroke="currentColor"
                                          stroke-width="2"
                                          stroke-linejoin="round"/>

                                    <rect x="37" y="15"
                                          width="46" height="48"
                                          rx="7"
                                          fill="currentColor"
                                          fill-opacity=".15"
                                          stroke="currentColor"
                                          stroke-width="2"/>

                                    <path d="m48 38 8 8 16-18"
                                          stroke="currentColor"
                                          stroke-width="3"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>

                                    <path d="M15 23h10 M20 18v10 M95 18h10 M100 13v10"
                                          stroke="currentColor"
                                          stroke-width="2"
                                          stroke-linecap="round"/>

                                </svg>

                            </div>

                            <h3 class="text-xl font-bold text-slate-950">

                                No notifications yet

                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-slate-600">

                                Reservation updates, equipment activity
                                and return reminders will appear here.

                            </p>

                            <a href="{{ route('dashboard') }}"
                               class="mt-6 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                                Back to dashboard

                                <svg class="h-4 w-4"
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

                    </x-card>

                @endforelse

            </div>

        </section>

        {{-- PAGINATION --}}

        <div class="mt-6">

            {{ $notifications->links() }}

        </div>

    </div>

</x-app-layout>
