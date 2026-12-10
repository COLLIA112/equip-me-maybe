@php
    $missing = $missingDocuments[$r->id] ?? [];
    $isHandover = $r->status === \App\Enums\ReservationStatus::Approved;
@endphp

<article class="counter-panel counter-result-card"
         data-counter-reservation="{{ $r->id }}"
         aria-labelledby="counter-reservation-{{ $r->id }}">

    <div class="counter-result-header">
        <span class="counter-operation">{{ $isHandover ? 'Handover' : 'Return' }}</span>
        <x-badge :status="$r->status" />
    </div>

    <h3 id="counter-reservation-{{ $r->id }}">{{ $r->equipment->name }}</h3>

    <a class="counter-link" href="{{ route('reservations.show', $r) }}">
        Reservation #{{ $r->id }}
    </a>

    <dl class="counter-booking-details">
        <div>
            <dt>Borrower</dt>
            <dd>{{ $r->user->name }}</dd>
            <dd>{{ $r->user->email }}</dd>
        </div>
        <div>
            <dt>Serial number</dt>
            <dd>{{ $r->equipment->serial_number }}</dd>
        </div>
        <div>
            <dt>Equipment code</dt>
            <dd>{{ $r->equipment->qr_code }}</dd>
        </div>
        <div>
            <dt>Scheduled handover</dt>
            <dd>{{ \App\Support\ScheduleTime::toLocal($r->starts_at)->format('M j, Y g:i A') }}</dd>
        </div>
        <div>
            <dt>Expected return</dt>
            <dd>{{ \App\Support\ScheduleTime::toLocal($r->ends_at)->format('M j, Y g:i A') }}</dd>
        </div>
    </dl>

    @if ($r->isOverdue())
        <div class="counter-alert counter-warning">
            <strong>Overdue</strong>
            <p>This equipment is past its expected return time.</p>
        </div>
    @endif

    @if ($isHandover)
        <div id="counter-compliance-{{ $r->id }}"
             class="counter-alert {{ $missing === [] ? 'counter-success' : 'counter-warning' }}">
            <strong>Document requirements</strong>
            <p>{{ $missing === [] ? 'All required documents acknowledged.' : 'Must acknowledge: '.implode(', ', $missing).'.' }}</p>
        </div>

        <form method="POST"
              action="{{ route('reservations.handover', $r) }}"
              data-confirm="Confirm handover of this equipment?">
            @csrf
            @method('PATCH')
            <button type="submit"
                    @disabled($missing !== [])
                    aria-describedby="counter-compliance-{{ $r->id }}"
                    class="counter-button counter-primary counter-full-button">
                Hand over equipment
            </button>
        </form>
    @else
        <form method="POST"
              action="{{ route('reservations.return', $r) }}"
              data-confirm="Record this item as returned?"
              class="counter-return-form">
            @csrf
            @method('PATCH')
            <h4>Return condition</h4>
            @include('reservations._return-condition')
            <button type="submit" class="counter-button counter-primary counter-full-button">
                Receive return
            </button>
        </form>
    @endif

</article>
