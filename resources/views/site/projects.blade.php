<x-layout title="Our Projects" :description="'Construction and remodeling projects completed by '.$site('company_name').'.'">
    <x-page-hero title="Our Projects" description="Browse our portfolio of completed construction and remodeling work." :images="$projects->pluck('cover_image')->filter()->take(3)" />

    <section class="section bg-light">
        <div class="container">
            <div class="section-header text-center reveal-up">
                <span class="section-subtitle">Success Stories</span>
                <h2 class="section-title">Portfolio</h2>
            </div>

            @if ($categories->count() > 1)
                <div class="filters">
                    <button type="button" class="filter active" data-filter="" aria-pressed="true">All</button>
                    @foreach ($categories as $category)
                        <button type="button" class="filter" data-filter="{{ $category->id }}" aria-pressed="false">{{ $category->title }}</button>
                    @endforeach
                </div>
            @endif

            <div class="portfolio-grid">
                @forelse ($projects as $project)
                    <x-project-card :project="$project" />
                @empty
                    <p class="text-center">Our portfolio is coming soon.</p>
                @endforelse
            </div>

            <div class="actions"><a href="{{ route('home') }}#contact" class="btn btn-primary btn-large">Start Your Project With Us</a></div>
        </div>
    </section>
</x-layout>
