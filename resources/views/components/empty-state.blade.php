@props(['icon' => 'inbox', 'title', 'description' => ''])

<div {{ $attributes->merge(['class' => 'sb-empty']) }}>
    <div class="sb-empty-icon">
        <x-icon :name="$icon" :size="20" />
    </div>
    <h3 class="sb-empty-title">{{ $title }}</h3>
    @if ($description)
        <p class="sb-empty-desc">{{ $description }}</p>
    @endif
    @if (isset($action))
        <div class="sb-empty-action">{{ $action }}</div>
    @endif
</div>
