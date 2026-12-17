@props(['title', 'description' => null, 'images' => []])
<section class="page-hero">
    <div class="hero-slider">
        @foreach (collect($images)->filter()->values() as $image)
            <div @class(['slide', 'active' => $loop->first]) style="background-image: url('{{ Storage::disk('public')->url($image) }}');"></div>
        @endforeach
    </div>
    <div class="hero-overlay"></div>
    <div class="container">
        <h1 class="title slide-up">{{ $title }}</h1>
        @if ($description)
            <p class="description slide-up-delay-1">{{ $description }}</p>
        @endif
    </div>
</section>
