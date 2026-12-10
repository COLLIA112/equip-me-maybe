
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
                    <h2>Find a reservation</h2>
                    <p>Search the lists or enter an equipment code or reservation number.</p>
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

        <section class="counter-panel" aria-labelledby="counter-search-title">

            <div class="counter-section-heading">
                <div>
                    <h2 id="counter-search-title">Search active reservations</h2>
                    <p>Search by borrower, equipment details, or reservation number.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('reservations.counter') }}">

                <label for="counter-search" class="counter-label">
                    Borrower name or email, equipment name, serial/code, or reservation number
                </label>

                <div class="counter-lookup-row">
                    <input id="counter-search"
                           name="q"
                           type="search"
                           value="{{ old('q', $search) }}"
                           maxlength="150"
                           placeholder="Search active reservations"
                           autocomplete="off"
                           aria-describedby="counter-search-help @error('q') counter-search-error @enderror"
                           @error('q') aria-invalid="true" @enderror
                           class="counter-input">

                    <button type="submit" class="counter-button counter-primary">
                        Search reservations
                    </button>
                </div>

                <p id="counter-search-help" class="counter-muted">
                    Results are limited to approved and checked-out reservations in your assigned lab.
                </p>

                @error('q')
                    <p id="counter-search-error" role="alert" class="counter-error">{{ $message }}</p>
                @enderror

                @if (filled($search))
                    <p class="counter-muted" role="status">
                        Search results for “{{ $search }}”.
                        <a class="counter-link" href="{{ route('reservations.counter') }}">Clear search</a>
                    </p>
                @endif

            </form>

        </section>

        @if (blank($code))

            <div class="space-y-6" role="group" aria-label="Active reservation groups">

                <section class="space-y-4" aria-labelledby="counter-handover-heading">

                    <div class="counter-results-heading">
                        <div>
                            <h2 id="counter-handover-heading">Approved reservations for handover</h2>
                            <p>Handover eligibility is checked again when the action is submitted.</p>
                        </div>
                        <span class="counter-result-count">{{ $handoverReservations->total() }} found</span>
                    </div>

                    @if ($handoverReservations->isEmpty())
                        <section class="counter-empty" role="status">
                            <h3>No approved reservations match this search.</h3>
                            <p>{{ filled($search) ? 'Try a different borrower, equipment detail, or reservation number.' : 'There are no approved reservations in your lab right now.' }}</p>
                        </section>
                    @else
                        <div class="counter-results-grid">
                            @foreach ($handoverReservations as $r)
                                @include('reservations._counter-reservation-card', ['r' => $r, 'missingDocuments' => $missingDocuments])
                            @endforeach
                        </div>
                        {{ $handoverReservations->links() }}
                    @endif

                </section>

                <section class="space-y-4" aria-labelledby="counter-return-heading">

                    <div class="counter-results-heading">
                        <div>
                            <h2 id="counter-return-heading">Checked-out reservations for return</h2>
                            <p>Review borrower and equipment details before receiving a return.</p>
                        </div>
                        <span class="counter-result-count">{{ $returnReservations->total() }} found</span>
                    </div>

                    @if ($returnReservations->isEmpty())
                        <section class="counter-empty" role="status">
                            <h3>No checked-out reservations match this search.</h3>
                            <p>{{ filled($search) ? 'Try a different borrower, equipment detail, or reservation number.' : 'There are no checked-out reservations in your lab right now.' }}</p>
                        </section>
                    @else
                        <div class="counter-results-grid">
                            @foreach ($returnReservations as $r)
                                @include('reservations._counter-reservation-card', ['r' => $r, 'missingDocuments' => $missingDocuments])
                            @endforeach
                        </div>
                        {{ $returnReservations->links() }}
                    @endif

                </section>

            </div>

        @else

            @if ($reservations->isEmpty())

                <section class="counter-empty" role="status">
                    <div class="counter-empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 5 5M8 11h6"/>
                        </svg>
                    </div>

                    @if ($equipment)
                        <h2>No active booking found</h2>
                        <p>The equipment was identified, but no approved or checked-out reservation was found in your lab.</p>
                        <h3>
                            <a class="counter-link" href="{{ route('equipment.show', $equipment) }}">{{ $equipment->name }}</a>
                        </h3>
                        <p>Serial number: {{ $equipment->serial_number }}</p>
                    @else
                        <h2>No matching bookings</h2>
                        <p>No approved or checked-out reservation was found in your lab. Check the code or booking status.</p>
                    @endif

                    <span class="counter-search-code">{{ $code }}</span>
                    <a href="#counter-code" class="counter-link">Try another equipment code</a>
                </section>

            @else

                <div class="counter-results-heading">
                    <div>
                        <h2>Matching reservations</h2>
                        <p>Review the booking before processing equipment.</p>
                    </div>
                    <span class="counter-result-count">{{ $reservations->count() }} found</span>
                </div>

                <div class="counter-results-grid">
                    @foreach ($reservations as $r)
                        @include('reservations._counter-reservation-card', ['r' => $r, 'missingDocuments' => $missingDocuments])
                    @endforeach
                </div>

            @endif

        @endif

    </div>
</x-app-layout>
