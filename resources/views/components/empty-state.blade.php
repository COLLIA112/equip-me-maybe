
@props([
    'title' => null,
    'description' => null
])

<div {{ $attributes->merge([
    'class' => 'ui-empty-state empty-state-redesign'
]) }}>

    <span class="empty-state-icon"
          aria-hidden="true">

        <svg width="32"
             height="32"
             class="h-8 w-8 shrink-0"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.5"
             stroke-linecap="round"
             stroke-linejoin="round"
             focusable="false">

            <path d="M4 4h16l2 10v5a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-5L4 4z"/>

            <path d="M2 14h6l2 3h4l2-3h6"/>

        </svg>

    </span>

    @if ($title)
        <p class="empty-state-title">
            {{ $title }}
        </p>
    @endif

    <div class="empty-state-message">

        {{ $slot }}

    </div>

    @if ($description)
        <p class="empty-state-description">
            {{ $description }}
        </p>
    @endif

</div>
