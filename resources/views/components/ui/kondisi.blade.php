@props(['nama'])
@php
    $n = \Illuminate\Support\Str::lower((string) $nama);
    $tone = match (true) {
        \Illuminate\Support\Str::contains($n, ['berat', 'rusak total', 'hilang']) => 'is-bad',
        \Illuminate\Support\Str::contains($n, ['ringan', 'rusak']) => 'is-warn',
        \Illuminate\Support\Str::contains($n, ['baik']) => 'is-ok',
        default => 'is-info',
    };
@endphp
<span class="badge-status {{ $tone }}">{{ $nama }}</span>
