@php $time = now(); @endphp
<p id="handover-window-{{ $r->id }}" class="mt-2 text-sm" role="status"
   data-handover-window data-compliant="{{ $compliant ? '1' : '0' }}"
   data-now="{{ $time->getTimestampMs() }}" data-start="{{ $r->starts_at->getTimestampMs() }}"
   data-end="{{ $r->ends_at->getTimestampMs() }}"
   data-opens="Handover opens {{ $r->starts_at->format('M j, Y g:i A T') }}.">
    @if ($time->lt($r->starts_at))Handover opens {{ $r->starts_at->format('M j, Y g:i A T') }}.@elseif ($time->gte($r->ends_at))The handover window has ended.@endif
</p>
