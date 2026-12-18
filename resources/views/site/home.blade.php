<x-layout :solid-header="false">
    @php
        $words = fn (?string $text, int $from = 0) => collect(preg_split('/\s+/', trim((string) $text), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn ($word, $i) => '<span class="w" style="--i: '.($from + $i).'">'.e($word).'</span>')->implode(' ');
        $titleWords = count(preg_split('/\s+/', trim((string) $site('hero_title')), -1, PREG_SPLIT_NO_EMPTY));
        preg_match('/^(\d+)(.*)$/', trim((string) $site('years_experience')), $years);
        $counters = array_filter([
            $years ? ['value' => (int) $years[1], 'suffix' => $years[2], 'label' => 'Years of Experience'] : null,
            $stats['projects'] ? ['value' => $stats['projects'], 'suffix' => '', 'label' => 'Projects Completed'] : null,
            $stats['services'] ? ['value' => $stats['services'], 'suffix' => '', 'label' => 'Specialties'] : null,
        ]);
    @endphp

    <section @class(['hero', 'cine' => $heroProjects->isNotEmpty()]) id="home">
        <div class="hero-slider cine-slider">
            @if ($heroProjects->isNotEmpty())
                @foreach ($heroProjects as $project)
                    <div @class(['slide', 'active' => $loop->first]) style="background-image: url('{{ Storage::disk('public')->url($project->cover_image) }}');"></div>
                @endforeach
            @else
                @foreach ($slides as $slide)
                    <div @class(['slide', 'active' => $loop->first]) style="background-image: url('{{ Storage::disk('public')->url($slide->image) }}');"></div>
                @endforeach
            @endif
        </div>
        <div class="hero-overlay"></div>

        <div class="container hero-content">
            <span class="subtitle slide-up">{{ $site('company_name') }}</span>
            <h1 class="title">{!! $words($site('hero_title')) !!}<br><span class="text-accent">{!! $words($site('hero_highlight'), $titleWords) !!}</span></h1>
            <p class="description slide-up-delay-2">{{ $site('hero_description') }}</p>
            <div class="hero-buttons slide-up-delay-3">
                <a href="#contact" class="btn btn-primary btn-large">{{ $site('hero_button_quote', 'Request a Quote') }}</a>
                <a href="{{ route('projects.index') }}" class="btn btn-outline btn-large">{{ $site('hero_button_work', 'See Our Work') }}</a>
            </div>
        </div>

        @if ($heroProjects->isNotEmpty())
            <div class="cine-bottom">
                <div class="container cine-bar">
                    <div class="cine-captions" aria-live="polite">
                        @foreach ($heroProjects as $project)
                            <a href="{{ route('projects.show', $project) }}" @class(['cine-caption', 'active' => $loop->first]) @unless ($loop->first) tabindex="-1" aria-hidden="true" @endunless>
                                <span class="cine-count">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($loop->count, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="cine-text">
                                    @if ($project->service)
                                        <span class="cine-service">{{ $project->service->title }}</span>
                                    @endif
                                    <strong>{{ $project->title }}</strong>
                                    @if ($project->location)
                                        <span class="cine-location"><i class="fas fa-location-dot"></i> {{ $project->location }}</span>
                                    @endif
                                </span>
                                <i class="fas fa-arrow-right cine-arrow"></i>
                            </a>
                        @endforeach
                    </div>

                    @if ($heroProjects->count() > 1)
                        <div class="cine-thumbs">
                            @foreach ($heroProjects as $project)
                                <button type="button" @class(['cine-thumb', 'active' => $loop->first]) aria-label="Show {{ $project->title }}" @if ($loop->first) aria-current="true" @endif>
                                    <img src="{{ Storage::disk('public')->url($project->cover_image) }}" alt="" loading="lazy">
                                    <span class="cine-progress"></span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>

    @if ($counters)
        <section class="cine-stats" aria-label="Company highlights">
            <div class="container cine-stats-grid">
                @foreach ($counters as $counter)
                    <div class="cine-stat reveal-up">
                        <span class="cine-number"><span data-count="{{ $counter['value'] }}">{{ $counter['value'] }}</span>{{ $counter['suffix'] }}</span>
                        <span class="cine-label">{{ $counter['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="about section" id="about">
        <div class="container about-container">
            <div class="about-image reveal-left">
                @if ($site('about_image'))
                    <img src="{{ Storage::disk('public')->url($site('about_image')) }}" alt="{{ $site('about_title') }}">
                @endif
                @if ($site('years_experience'))
                    <div class="experience-badge">
                        <span class="years">{{ $site('years_experience') }}</span>
                        <span class="text">Years of<br>Experience</span>
                    </div>
                @endif
            </div>

            <div class="about-content reveal-right">
                <div class="section-header">
                    <span class="section-subtitle">About Us</span>
                    <h2 class="section-title">{{ $site('about_title') }}</h2>
                </div>
                <div class="prose">{!! str($site('about_text', ''))->sanitizeHtml() !!}</div>

                <div class="about-features">
                    @foreach ($site('about_features', []) as $feature)
                        <div class="feature">
                            <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                            <div class="feature-text">
                                <h3>{{ $feature['title'] }}</h3>
                                <p>{{ $feature['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($site('about_mission'))
                    <div class="mission-box">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p>{{ $site('about_mission') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="services section bg-light" id="services">
        <div class="container">
            <div class="section-header text-center reveal-up">
                <span class="section-subtitle">Our Services</span>
                <h2 class="section-title">{{ $site('services_title') }}</h2>
                <p class="section-desc">{{ $site('services_description') }}</p>
            </div>

            <div class="services-grid">
                @foreach ($featuredServices as $service)
                    <a href="{{ route('services.show', $service) }}" class="service-card reveal-up">
                        <div class="service-img">
                            @if ($service->image)
                                <img src="{{ Storage::disk('public')->url($service->image) }}" alt="{{ $service->title }}" loading="lazy">
                            @endif
                            <div class="service-icon"><i class="fas {{ $service->icon }}"></i></div>
                        </div>
                        <div class="service-content">
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->summary }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="actions"><a href="{{ route('services.index') }}" class="btn btn-primary">View All Services</a></div>
        </div>
    </section>

    @if ($featuredProjects->isNotEmpty())
        <section class="section" id="projects">
            <div class="container">
                <div class="section-header text-center reveal-up">
                    <span class="section-subtitle">Our Projects</span>
                    <h2 class="section-title">{{ $site('projects_title') }}</h2>
                    <p class="section-desc">{{ $site('projects_description') }}</p>
                </div>
                <div class="portfolio-grid reveal-up">
                    @foreach ($featuredProjects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>
                <div class="actions"><a href="{{ route('projects.index') }}" class="btn btn-primary">View All Projects</a></div>
            </div>
        </section>
    @endif

    <section class="contact section bg-dark text-white" id="contact">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-info">
                    <div class="section-header">
                        <span class="section-subtitle">Contact Us</span>
                        <h2 class="section-title">{{ $site('contact_title') }}</h2>
                    </div>
                    <p>{{ $site('contact_description') }}</p>

                    <div class="info-items">
                        @if ($site('phone'))
                            <div class="info-item">
                                <i class="fas fa-phone-alt"></i>
                                <div><h3>Phone</h3><a href="tel:{{ preg_replace('/[^0-9+]/', '', $site('phone')) }}">{{ $site('phone') }}</a></div>
                            </div>
                        @endif
                        @if ($site('email'))
                            <div class="info-item">
                                <i class="fas fa-envelope"></i>
                                <div><h3>Email</h3><a href="mailto:{{ $site('email') }}">{{ $site('email') }}</a></div>
                            </div>
                        @endif
                        @if ($site('business_hours'))
                            <div class="info-item">
                                <i class="fas fa-clock"></i>
                                <div><h3>Hours</h3><p>{{ $site('business_hours') }}</p></div>
                            </div>
                        @endif
                        @if ($site('address'))
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div><h3>Location</h3><p>{{ $site('address') }}</p></div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="contact-form-container"><x-contact-form :services="$services" /></div>
            </div>

            @if ($site('map_embed_url'))
                <div class="map-container mt-large">
                    <iframe src="{{ $site('map_embed_url') }}" title="Map" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            @endif
        </div>
    </section>
</x-layout>
