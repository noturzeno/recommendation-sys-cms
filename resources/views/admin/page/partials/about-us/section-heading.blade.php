@php
    $title = $title ?? '';
    $description = $description ?? '';
@endphp
<h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">{{ $title }}</h2>
@if($description !== '')
    <p class="text-sm text-[#615d59] mb-4">{{ $description }}</p>
@else
    <div class="mb-4" aria-hidden="true"></div>
@endif
