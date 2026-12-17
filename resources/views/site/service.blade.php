<x-layout :title="$service->title" :description="$service->summary" :image="$service->image">
    <x-page-hero :title="$service->title" :description="$service->summary" :images="[$service->image]" />

    @if ($service->description || $service->items)
        <section class="section">
            <div class="container">
                <div @class(['service-detail' => $service->image])>
                    @if ($service->image)
                        <img src="{{ Storage::disk('public')->url($service->image) }}" alt="{{ $service->title }}">
                    @endif
                    <div>
                        <h2>What We Offer</h2>
                        @if ($service->description)
                            <div class="prose">{!! str($service->description)->sanitizeHtml() !!}</div>
                        @endif
                        @if ($service->items)
                            <ul class="check-list">
                                @foreach ($service->items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($projects->isNotEmpty())
        <section class="section bg-light">
            <div class="container">
                <div class="section-header text-center">
                    <span class="section-subtitle">Our Work</span>
                    <h2 class="section-title">{{ $service->title }} Projects</h2>
                </div>
                <div class="portfolio-grid">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container actions flush">
            <a href="{{ route('services.index') }}" class="btn btn-outline-dark"><i class="fas fa-arrow-left"></i> All Services</a>
            <a href="{{ route('home') }}#contact" class="btn btn-primary">Request a Quote</a>
        </div>
    </section>
</x-layout>
