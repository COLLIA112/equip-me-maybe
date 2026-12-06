
<x-app-layout>
    <x-slot name="header">
        <div class="counter-page-header">
            <span class="counter-eyebrow">Laboratory operations</span>
            <h1 class="page-title">Handover and return counter</h1>
            <p>Find reservations, release equipment, and record returns.</p>
        </div>
    </x-slot>

    <div class="counter-page">

        {{-- Workflow overview --}}
        <div class="counter-workflow">

            <div class="counter-workflow-card">
                <span class="counter-step-number">01</span>
                <div>
                    <h2>Find equipment</h2>
                    <p>Enter an equipment code or reservation number.</p>
                </div>
            </div>

            <div class="counter-workflow-card">
                <span class="counter-step-number">02</span>
                <div>
                    <h2>Verify booking</h2>
                    <p>Review the borrower and reservation details.</p>
                </div>
            </div>

            <div class="counter-workflow-card">
                <span class="counter-step-number">03</span>
                <div>
                    <h2>Process equipment</h2>
                    <p>Complete a handover or receive a return.</p>
                </div>
            </div>

        </div>

        {{-- Equipment lookup --}}
        <section class="counter-panel" aria-labelledby="counter-lookup-title">

            <div class="counter-section-heading">
                <div class="counter-icon">
                    <svg aria-hidden="true" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 5 5"/>
                    </svg>
                </div>

                <div>
                    <h2 id="counter-lookup-title">Find a reservation</h2>
                    <p>Search for an approved or checked-out booking.</p>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('reservations.counter.lookup') }}"
                  data-counter-form>

                @csrf

                <label for="counter-code" class="counter-label">
                    Equipment code or reservation number
                </label>

                <div class="counter-lookup-row">

                    <input id="counter-code"
                           name="code"
                           value="{{ old('code', $code) }}"
                           required
                           maxlength="100"
                           placeholder="e.g. EQ-ABCD1234 or 123"
                           autocomplete="off"
                           aria-describedby="counter-code-help @error('code') counter-code-error @enderror"
                           @error('code') aria-invalid="true" @enderror
                           class="counter-input"
                           data-counter-code>

                    <button type="submit" class="counter-button counter-primary">
                        <svg aria-hidden="true" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 5 5"/>
                        </svg>
                        Find booking
                    </button>

                </div>

                <p id="counter-code-help" class="counter-muted">
                    Enter the code printed on the equipment or its reservation number.
                </p>

                @error('code')
                    <p id="counter-code-error" role="alert" class="counter-error">
                        {{ $message }}
                    </p>
                @enderror

                {{-- Preserve existing scanner functionality --}}
                <div class="counter-scanner-options">

                    <div class="counter-scanner-buttons">

                        <button type="button"
                                data-start-counter-scan
                                class="counter-button counter-secondary">

                            <svg aria-hidden="true" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M4 9V4h5M15 4h5v5M20 15v5h-5M9 20H4v-5"/>
                                <path d="M4 12h16"/>
                            </svg>

                            Scan QR with camera
                        </button>

                        <button type="button"
                                data-stop-counter-scan
                                hidden
                                class="counter-button counter-secondary">
                            Stop camera
                        </button>

                    </div>

                    <p data-counter-scan-status
                       role="status"
                       aria-live="polite"
                       class="counter-muted">
                        Enter a code, use a keyboard scanner, or scan with a supported camera browser.
                    </p>

                    <video data-counter-video
                           hidden
                           muted
                           playsinline
                           class="counter-video">
                    </video>

                </div>
            </form>
        </section>

        {{-- Initial state --}}
        @if (blank($code) && $reservations->isEmpty())

            <section class="counter-empty">
                <div class="counter-empty-icon">
                    <svg aria-hidden="true" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.5"
                         stroke-linejoin="round">
                        <rect x="5" y="4" width="14" height="17" rx="2"/>
                        <path d="M9 4V2h6v2M8 10h8M8 14h8M8 18h4"/>
                    </svg>
                </div>

                <h2>Ready to process equipment</h2>

                <p>
                    Search for a reservation using the form above.
                    Matching bookings will appear here.
                </p>
            </section>

        @endif


        {{-- No results --}}
        @if (filled($code) && $reservations->isEmpty())

            <section class="counter-empty" role="status">

                <div class="counter-empty-icon">
                    <svg aria-hidden="true" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 5 5M8 11h6"/>
                    </svg>
                </div>

                @if ($equipment)
                    <h2>No active booking found</h2>

                    <p>
                        The equipment was identified, but no approved or
                        checked-out reservation was found in your lab.
                    </p>

                    <h3>
                        <a class="counter-link"
                        href="{{ route('equipment.show', $equipment) }}">
                            {{ $equipment->name }}
                        </a>
                    </h3>

                    <p>
                        Serial number: {{ $equipment->serial_number }}
                    </p>
                @else
                    <h2>No matching bookings</h2>

                    <p>
                        No approved or checked-out reservation was found
                        in your lab. Check the code or booking status.
                    </p>
                @endif

                <span class="counter-search-code">{{ $code }}</span>

                <a href="#counter-code" class="counter-link">
                    Try another equipment code
                </a>

            </section>

        @endif


        {{-- Matching reservations --}}
        @if ($reservations->isNotEmpty())

            <div class="counter-results-heading">
                <div>
                    <h2>Matching reservations</h2>
                    <p>Review the booking before processing equipment.</p>
                </div>

                <span class="counter-result-count">
                    {{ $reservations->count() }} found
                </span>
            </div>

            <div class="counter-results-grid">

                @foreach ($reservations as $r)

                    @php
                        $missing = $missingDocuments[$r->id] ?? [];
                        $isHandover = $r->status === \App\Enums\ReservationStatus::Approved;
                    @endphp

                    <article class="counter-panel counter-result-card"
                             aria-labelledby="counter-reservation-{{ $r->id }}">

                        <div class="counter-result-header">

                            <span class="counter-operation">
                                {{ $isHandover ? 'Handover' : 'Return' }}
                            </span>

                            <x-badge :status="$r->status" />

                        </div>

                        <h3 id="counter-reservation-{{ $r->id }}">
                            {{ $r->equipment->name }}
                        </h3>

                        <a class="counter-link"
                           href="{{ route('reservations.show', $r) }}">
                            Reservation #{{ $r->id }}
                        </a>

                        <dl class="counter-booking-details">

                            <div>
                                <dt>Borrower</dt>
                                <dd>{{ $r->user->name }}</dd>
                            </div>

                            <div>
                                <dt>Scheduled handover</dt>
                                <dd>{{ $r->starts_at->format('M j, Y g:i A') }}</dd>
                            </div>

                            <div>
                                <dt>Expected return</dt>
                                <dd>{{ $r->ends_at->format('M j, Y g:i A') }}</dd>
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

                                <p>
                                    {{ $missing === []
                                        ? 'All required documents acknowledged.'
                                        : 'Must acknowledge: '.implode(', ', $missing).'.' }}
                                </p>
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

                                <button type="submit"
                                        class="counter-button counter-primary counter-full-button">
                                    Receive return
                                </button>

                            </form>

                        @endif

                    </article>

                @endforeach

            </div>

        @endif

    </div>
</x-app-layout>
