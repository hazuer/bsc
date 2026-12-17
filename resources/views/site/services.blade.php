<x-layout title="Our Services" :description="'Construction and remodeling services by '.$site('company_name').'.'">
    <x-page-hero title="Our Services" description="Professional, high-quality construction and remodeling solutions tailored to your needs." :images="$services->pluck('image')->filter()->take(4)" />

    <section class="services section bg-light">
        <div class="container">
            <div class="section-header text-center reveal-up">
                <span class="section-subtitle">What We Do</span>
                <h2 class="section-title">Comprehensive Solutions</h2>
            </div>

            <div class="services-grid">
                @foreach ($services as $service)
                    <div class="service-list-card">
                        <h3><i class="fas {{ $service->icon }}"></i> {{ $service->title }}</h3>
                        @if ($service->items)
                            <ul class="check-list">
                                @foreach ($service->items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>{{ $service->summary }}</p>
                        @endif
                        <a href="{{ route('services.show', $service) }}" class="service-more">Learn more <i class="fas fa-arrow-right"></i></a>
                    </div>
                @endforeach
            </div>

            <div class="actions"><a href="{{ route('home') }}#contact" class="btn btn-primary btn-large">Request a Quote for Your Project</a></div>
        </div>
    </section>
</x-layout>
