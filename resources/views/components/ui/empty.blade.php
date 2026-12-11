@props(['icon' => 'inbox', 'title', 'text' => null])
<div class="empty">
    <div class="empty__icon"><x-ui.icon :name="$icon" :size="24" /></div>
    <h2 class="empty__title">{{ $title }}</h2>
    @if ($text)
        <p class="empty__text">{{ $text }}</p>
    @endif
    {{ $slot }}
</div>
