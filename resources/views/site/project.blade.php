<x-layout :title="$project->title" :description="$project->summary" :image="$project->cover_image">
    <x-page-hero :title="$project->title" :description="$project->location" :images="[$project->cover_image]" />

    <section class="section bg-light">
        <div class="container">
            @if ($project->service)
                <p class="text-center section-subtitle">{{ $project->service->title }}</p>
            @endif
            <div class="prose prose-center">{!! str($project->description ?: e($project->summary))->sanitizeHtml() !!}</div>

            @if ($project->gallery)
                <div class="project-gallery">
                    @foreach ($project->gallery as $photo)
                        <button type="button" aria-label="View photo {{ $loop->iteration }}">
                            <img src="{{ Storage::disk('public')->url($photo) }}" alt="{{ $project->title }} - photo {{ $loop->iteration }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif

            <div class="actions">
                <a href="{{ route('projects.index') }}" class="btn btn-outline-dark"><i class="fas fa-arrow-left"></i> Back to Portfolio</a>
                <a href="{{ route('home') }}#contact" class="btn btn-primary">Request a Quote</a>
            </div>
        </div>
    </section>
</x-layout>
