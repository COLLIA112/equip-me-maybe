
@props([
    'messages' => []
])

@if ($messages)

    <ul {{ $attributes->merge([
        'role' => 'alert',
        'class' => 'ui-input-error validation-feedback'
    ]) }}>

        @foreach ((array) $messages as $message)

            <li class="validation-message">

                <svg width="18"
                     height="18"
                     class="h-4 w-4 shrink-0"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true"
                     focusable="false">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4M12 16h.01"/>

                </svg>

                <span>{{ $message }}</span>

            </li>

        @endforeach

    </ul>

@endif
