@props(['title', 'price', 'duration', 'description', 'link'])

<div class="card">
    <div class="card-image">
        {{ $slot }}
    </div>
    <div class="card-content">
        <h3>{{ $title }}</h3>
        <p class="price">{{ $price }}</p>
        <p class="duration">{{ $duration }} días</p>
        <p>{{ $description }}</p>
        <a href="{{ $link }}" class="btn" target="_blank" rel="noopener">Más información</a>
    </div>
</div>