@props(['title', 'content' => null])

<div class="card">
    @if ($slot->isNotEmpty())
        <div class="card-image">
            {{ $slot }}
        </div>
    @endif

    <h3 class="card-title">{{ $title }}</h3>

    @if ($content)
        <p class="card-content">{{ $content }}</p>
    @endif
</div>