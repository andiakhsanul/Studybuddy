@props(['id', 'title', 'size' => 'md'])

<div id="{{ $id }}" class="sb-modal" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
    <div class="sb-modal-backdrop" data-sb-modal-close></div>
    <div class="sb-modal-panel {{ $size === 'sm' ? 'sb-modal-panel-sm' : '' }}">
        <div class="sb-modal-header">
            <h2 id="{{ $id }}-title" class="sb-modal-title">{{ $title }}</h2>
            <button type="button" class="sb-btn sb-btn-ghost sb-btn-icon-sm" data-sb-modal-close
                aria-label="Tutup modal">
                <x-icon name="x" :size="18" />
            </button>
        </div>
        {{ $slot }}
    </div>
</div>
