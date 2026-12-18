<x-layout title="Search" description="Search our services and projects." :noindex="true">
    <section class="page-hero search-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <h1 class="title slide-up">Search</h1>
            <form action="{{ route('search') }}" method="get" class="search-form search-form-large" role="search">
                <label for="search-page-input" class="sr-only">Search services and projects</label>
                <input type="search" name="q" id="search-page-input" value="{{ $query }}" placeholder="Search services and projects" maxlength="100" autocomplete="off">
                <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            @if (! $searched)
                <p class="search-summary">Type at least two letters to search our services and projects.</p>
            @elseif ($services->isEmpty() && $projects->isEmpty())
                <p class="search-summary">No results for <strong>“{{ $query }}”</strong>. Try another word, or <a href="{{ route('projects.index') }}">browse all projects</a>.</p>
            @else
                <p class="search-summary">
                    {{ $services->count() + $projects->count() }} {{ Str::plural('result', $services->count() + $projects->count()) }} for <strong>“{{ $query }}”</strong>
                </p>

                @if ($services->isNotEmpty())
                    <h2 class="search-heading">Services <span>{{ $services->count() }}</span></h2>
                    <div class="services-grid search-services">
                        @foreach ($services as $service)
                            <div class="service-list-card">
                                <h3><i class="fas {{ $service->icon }}"></i> {{ $service->title }}</h3>
                                <p>{{ $service->summary }}</p>
                                <a href="{{ route('services.show', $service) }}" class="service-more">Learn more <i class="fas fa-arrow-right"></i></a>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($projects->isNotEmpty())
                    <h2 class="search-heading">Projects <span>{{ $projects->count() }}</span></h2>
                    <div class="portfolio-grid">
                        @foreach ($projects as $project)
                            <x-project-card :project="$project" />
                        @endforeach
                    </div>
                @endif
            @endif

            <div class="actions"><a href="{{ route('home') }}#contact" class="btn btn-primary btn-large">Request a Quote</a></div>
        </div>
    </section>
</x-layout>
