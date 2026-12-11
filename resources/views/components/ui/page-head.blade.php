@props(['title', 'desc' => null])
<div class="page-head">
    <div>
        <h1 class="page-head__title">{{ $title }}</h1>
        @if ($desc)
            <p class="page-head__desc">{{ $desc }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="page-head__actions">{{ $actions }}</div>
    @endisset
</div>
