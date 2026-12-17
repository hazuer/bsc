@props(['project'])
<a href="{{ route('projects.show', $project) }}" class="portfolio-item" data-category="{{ $project->service_id }}">
    @if ($project->cover_image)
        <img src="{{ Storage::disk('public')->url($project->cover_image) }}" alt="{{ $project->title }}" loading="lazy">
    @endif
    <div class="portfolio-info">
        <h3>{{ $project->title }}</h3>
        @if ($project->location)
            <p>{{ $project->location }}</p>
        @endif
    </div>
</a>
