@props(['title' => null, 'description' => null, 'image' => null, 'solidHeader' => true, 'noindex' => false])
@php
    $company = $site('company_name', config('app.name'));
    $logo = $site('logo') ? Storage::disk('public')->url($site('logo')) : asset('images/logo.png');
    $description = $description ?: $site('meta_description');
    $shareImage = $image ? url(Storage::disk('public')->url($image)) : asset('images/social.jpg');
    $version = fn (string $file) => asset($file).'?v='.filemtime(public_path($file));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ? "$title | $company" : "$company | ".$site('hero_title') }}</title>
    <meta name="description" content="{{ $description }}">
    @if (config('site.noindex') || $noindex)
        <meta name="robots" content="noindex, nofollow">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $company }}">
    <meta property="og:title" content="{{ $title ?? $company }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ $version('css/site.css') }}">
    <script>document.documentElement.classList.add('js')</script>
</head>
<body>
    <header @class(['header', 'solid' => $solidHeader]) id="header">
        <div class="container nav-container">
            <a href="{{ route('home') }}" class="logo"><img src="{{ $logo }}" alt="{{ $company }}"></a>

            <nav class="nav-menu" id="nav-menu" aria-label="Main">
                <ul class="nav-list">
                    <li><a href="{{ route('home') }}#home" data-section="home" @class(['nav-link', 'active' => request()->routeIs('home')])>Home</a></li>
                    <li><a href="{{ route('home') }}#about" data-section="about" class="nav-link">About Us</a></li>
                    <li><a href="{{ route('services.index') }}" @class(['nav-link', 'active' => request()->routeIs('services.*')])>Services</a></li>
                    <li><a href="{{ route('projects.index') }}" @class(['nav-link', 'active' => request()->routeIs('projects.*')])>Projects</a></li>
                    <li><a href="{{ route('home') }}#contact" data-section="contact" class="nav-link">Contact</a></li>
                </ul>
            </nav>

            <div class="nav-actions">
                <a href="{{ route('search') }}" class="search-toggle" id="search-toggle" aria-label="Search" aria-controls="search-panel" aria-expanded="false">
                    <i class="fas fa-search"></i>
                </a>

                <a href="{{ route('home') }}#contact" class="btn btn-primary nav-cta">Get a Quote</a>

                <button type="button" class="mobile-toggle" id="mobile-toggle" aria-label="Menu" aria-controls="nav-menu" aria-expanded="false">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <div class="search-panel" id="search-panel" hidden>
            <div class="container">
                <form action="{{ route('search') }}" method="get" class="search-form" role="search">
                    <label for="search-input" class="sr-only">Search services and projects</label>
                    <input type="search" name="q" id="search-input" placeholder="Search services and projects" maxlength="100" autocomplete="off" value="{{ request()->routeIs('search') ? request('q') : '' }}">
                    <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
                    <button type="button" class="search-close" id="search-close" aria-label="Close search"><i class="fas fa-times"></i></button>
                </form>
            </div>
        </div>
    </header>

    <main>{{ $slot }}</main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <img src="{{ $logo }}" alt="{{ $company }}" class="footer-logo">
                    <p>{{ $site('footer_text') }}</p>
                    @if ($site('facebook_url') || $site('instagram_url'))
                        <div class="social-links">
                            @if ($site('facebook_url'))
                                <a href="{{ $site('facebook_url') }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if ($site('instagram_url'))
                                <a href="{{ $site('instagram_url') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('home') }}#about">About Us</a></li>
                        <li><a href="{{ route('services.index') }}">Services</a></li>
                        <li><a href="{{ route('projects.index') }}">Projects</a></li>
                        <li><a href="{{ route('home') }}#contact">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Services</h3>
                    <ul class="footer-links">
                        @foreach ($footerServices as $item)
                            <li><a href="{{ route('services.show', $item) }}">{{ $item->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ now()->year }} {{ $site('legal_name', $company) }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="{{ $version('js/site.js') }}" defer></script>
</body>
</html>
