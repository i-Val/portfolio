<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->title }}</title>
    <link rel="shortcut icon" href="{{ $siteProfile?->favicon ? Storage::url($siteProfile->favicon) : asset('favicon.ico') }}">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@300;400;500;600;700&amp;family=Playfair+Display:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/simplebar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/skins/black.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/tech-retro-os.css') }}">
    <script src="{{ asset('assets/js/modernizr.js') }}"></script>
</head>
<body class="dark retro-os-page">
<div id="wrapper" data-simplebar>
    <div id="loader-wrapper">
        <div id="loader"></div>
        <div class="loader-section section-left"></div>
        <div class="loader-section section-right"></div>
    </div>

    @include('partials.nav', ['active' => 'work'])

    @php
        $resolveImage = static fn (?string $path): ?string => $path
            ? (str_starts_with($path, 'http') || str_starts_with($path, '/') ? $path : Storage::url($path))
            : null;

        $gallery = collect();
        if ($coverSrc = $resolveImage($project->image)) {
            $gallery->push([
                'src' => $coverSrc,
                'caption' => 'Main View',
            ]);
        }

        foreach ($project->images as $angleImage) {
            if ($angleSrc = $resolveImage($angleImage->image_path)) {
                $gallery->push([
                    'src' => $angleSrc,
                    'caption' => $angleImage->caption ?: 'Angle '.($gallery->count() + 1),
                ]);
            }
        }

        if ($gallery->isEmpty()) {
            $gallery->push([
                'src' => asset('assets/images/projects/1.jpg'),
                'caption' => 'Main View',
            ]);
        }
    @endphp

    <div class="section work-section" id="work">
        <!-- Top Status Bar -->
        <div class="retro-top-bar">
            <div class="system-status">
                <span class="retro-dot-pulse"></span>
                <span>PROJECT_INSPECTOR // {{ $project->slug }}.build // inspect_mode</span>
            </div>
            <div class="system-commits d-none d-sm-block">
                angles: {{ $gallery->count() }} // status: verified
            </div>
        </div>

        <!-- Horizontal Top Ruler -->
        <div class="retro-ruler-h d-none d-md-flex">
            <div class="ruler-ticks">
                <span class="ruler-tick">0</span>
                <span class="ruler-tick">40</span>
                <span class="ruler-tick">80</span>
                <span class="ruler-tick">120</span>
                <span class="ruler-tick">160</span>
                <span class="ruler-tick">200</span>
                <span class="ruler-tick">240</span>
                <span class="ruler-tick">280</span>
                <span class="ruler-tick">320</span>
                <span class="ruler-tick">360</span>
                <span class="ruler-tick">400</span>
                <span class="ruler-tick">440</span>
                <span class="ruler-tick">480</span>
            </div>
        </div>

        <!-- Vertical Left Ruler -->
        <div class="retro-ruler-v d-none d-md-flex">
            <span>0</span>
            <span>20</span>
            <span>10</span>
            <span>40</span>
            <span>80</span>
        </div>

        <div id="work-content">
            <div class="retro-window retro-project-detail-window" id="project-detail-window">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ PROJECT_INSPECTOR // {{ $project->slug }}.prj</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="detail-win-min" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="detail-win-max" aria-label="Maximize">□</button>
                        <a href="{{ route('home') }}#work" class="retro-win-btn" aria-label="Close" style="text-decoration:none;">✕</a>
                    </div>
                </div>

                <div class="retro-window-body retro-project-detail-body">
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <div class="retro-detail-nav-row">
                        <a href="{{ route('home') }}#work" class="btn-retro-outline retro-btn-sm">[ ← BACK_TO_PORTFOLIO ]</a>

                        <div class="retro-detail-meta-pill">
                            <span><span class="material-icons">cases</span> {{ $project->category ?: 'Portfolio' }}</span>
                            @if($gallery->count() > 1)
                                <span><span class="material-icons">photo_library</span> {{ $gallery->count() }} Angles</span>
                            @endif
                            @if($project->is_featured)
                                <span class="retro-project-featured">[FEATURED]</span>
                            @endif
                        </div>
                    </div>

                    <div class="retro-cmd-line">C:\PROJECTS&gt; ./inspect --slug={{ $project->slug }}</div>
                    <h2 class="retro-detail-heading">{{ $project->title }}</h2>

                    <div class="project-gallery retro-project-gallery" data-project-gallery>
                        <div class="retro-gallery-topbar">
                            <span>MEDIA_VIEWER // multi_angle_viewport</span>
                            <span class="retro-gallery-tag">[← / → KEYS]</span>
                        </div>
                        <div class="gallery-stage">
                            <img
                                src="{{ $gallery->first()['src'] }}"
                                alt="{{ $project->title }} - {{ $gallery->first()['caption'] }}"
                                class="img-fluid gallery-stage-img"
                                id="gallery-active-img"
                                role="button"
                                tabindex="0"
                                title="Click to enlarge"
                            >

                            @if($gallery->count() > 1)
                                <button type="button" class="gallery-nav-btn gallery-nav-btn--prev" id="gallery-prev-btn" aria-label="Previous angle">
                                    <span class="material-icons">chevron_left</span>
                                </button>
                                <button type="button" class="gallery-nav-btn gallery-nav-btn--next" id="gallery-next-btn" aria-label="Next angle">
                                    <span class="material-icons">chevron_right</span>
                                </button>
                            @endif

                            <button type="button" class="gallery-zoom-btn" id="gallery-zoom-btn" aria-label="Open full-screen preview">
                                <span class="material-icons">zoom_in</span>
                            </button>
                        </div>

                        <div class="gallery-caption-bar">
                            <span class="gallery-caption-text" id="gallery-active-caption">{{ $gallery->first()['caption'] }}</span>
                            <span class="gallery-counter" id="gallery-counter">1 / {{ $gallery->count() }}</span>
                        </div>

                        @if($gallery->count() > 1)
                            <div class="gallery-thumbs" role="tablist" aria-label="Project angles">
                                @foreach($gallery as $index => $slide)
                                    <button
                                        type="button"
                                        class="gallery-thumb-btn {{ $index === 0 ? 'is-active' : '' }}"
                                        data-gallery-index="{{ $index }}"
                                        data-src="{{ $slide['src'] }}"
                                        data-caption="{{ $slide['caption'] }}"
                                        aria-label="View {{ $slide['caption'] }}"
                                    >
                                        <img src="{{ $slide['src'] }}" alt="{{ $project->title }} - {{ $slide['caption'] }}" class="gallery-thumb-img">
                                        <span class="gallery-thumb-label">{{ $slide['caption'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if($project->description)
                        <div class="retro-project-desc-box">
                            <div class="retro-project-desc-head">README.md // PROJECT_OVERVIEW</div>
                            <div class="retro-project-desc-copy">{!! nl2br(e($project->description)) !!}</div>
                        </div>
                    @endif

                    <div class="retro-actions">
                        @if($project->project_url)
                            <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="btn-retro-beveled">[ LAUNCH_LIVE_BUILD ↗ ]</a>
                        @endif
                        <a href="{{ route('home') }}#work" class="btn-retro-outline">[ ALL_PROJECTS.dir ]</a>
                        <a href="{{ route('home') }}#contact" class="btn-retro-outline">[ DISCUSS_PROJECT.exe ]</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Retro Win95 Taskbar -->
        <div class="retro-taskbar">
            <div class="retro-taskbar-left">
                <a href="{{ route('home') }}#home" class="retro-start-btn" title="Return to Desktop" style="text-decoration: none;">
                    <svg class="retro-start-flag" viewBox="0 0 16 16" width="16" height="16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="1" y="2" width="6" height="5" fill="#ef4444"/>
                        <rect x="8" y="1" width="6" height="5" fill="#22c55e"/>
                        <rect x="2" y="8" width="6" height="5" fill="#3b82f6"/>
                        <rect x="9" y="7" width="6" height="5" fill="#eab308"/>
                    </svg>
                    <span>Desktop</span>
                </a>
                <a href="{{ route('portfolio') }}" class="retro-task-btn d-none d-md-inline-flex">
                    <span>[📁 Portfolio.exe]</span>
                </a>
                <button type="button" class="retro-task-btn is-active" id="detail-taskbar-btn">
                    <span>[🗔 {{ Str::limit($project->title, 22) }}]</span>
                </button>
            </div>
            <div class="retro-systray">
                <div class="net-bars" title="Connection: Optimal">
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                </div>
                <span class="location-badge">INSPECT_OK</span>
                <span class="systray-clock js-systray-clock">16:39</span>
                <span class="systray-date js-systray-date d-none d-md-inline">10/11/2026</span>
            </div>
        </div>
    </div>
</div>

<div class="gallery-lightbox" id="gallery-lightbox" aria-hidden="true">
    <button type="button" class="gallery-lightbox-close" id="gallery-lightbox-close" aria-label="Close preview">
        <span class="material-icons">close</span>
    </button>
    @if($gallery->count() > 1)
        <button type="button" class="gallery-nav-btn gallery-nav-btn--prev" id="lightbox-prev-btn" aria-label="Previous angle">
            <span class="material-icons">chevron_left</span>
        </button>
        <button type="button" class="gallery-nav-btn gallery-nav-btn--next" id="lightbox-next-btn" aria-label="Next angle">
            <span class="material-icons">chevron_right</span>
        </button>
    @endif
    <div class="gallery-lightbox-body">
        <img src="{{ $gallery->first()['src'] }}" alt="{{ $project->title }}" class="gallery-lightbox-img" id="lightbox-img">
        <div class="gallery-lightbox-caption">
            <span id="lightbox-caption">{{ $gallery->first()['caption'] }}</span>
            <span id="lightbox-counter">1 / {{ $gallery->count() }}</span>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/jquery-3.6.0.js') }}"></script>
<script src="{{ asset('assets/js/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/custom.js') }}"></script>
<script>
    (function () {
        var galleryRoot = document.querySelector('[data-project-gallery]');
        if (!galleryRoot) {
            return;
        }

        var slides = @json($gallery->values());
        if (!slides.length) {
            return;
        }

        var currentIndex = 0;
        var projectTitle = @json($project->title);
        var activeImg = document.getElementById('gallery-active-img');
        var activeCaption = document.getElementById('gallery-active-caption');
        var counter = document.getElementById('gallery-counter');
        var thumbButtons = Array.prototype.slice.call(galleryRoot.querySelectorAll('.gallery-thumb-btn'));
        var prevBtn = document.getElementById('gallery-prev-btn');
        var nextBtn = document.getElementById('gallery-next-btn');
        var zoomBtn = document.getElementById('gallery-zoom-btn');

        var lightbox = document.getElementById('gallery-lightbox');
        var lightboxImg = document.getElementById('lightbox-img');
        var lightboxCaption = document.getElementById('lightbox-caption');
        var lightboxCounter = document.getElementById('lightbox-counter');
        var lightboxClose = document.getElementById('gallery-lightbox-close');
        var lightboxPrev = document.getElementById('lightbox-prev-btn');
        var lightboxNext = document.getElementById('lightbox-next-btn');

        function render(index) {
            currentIndex = (index + slides.length) % slides.length;
            var slide = slides[currentIndex];
            var counterText = (currentIndex + 1) + ' / ' + slides.length;

            if (activeImg) {
                activeImg.src = slide.src;
                activeImg.alt = projectTitle + ' - ' + slide.caption;
            }
            if (activeCaption) {
                activeCaption.textContent = slide.caption;
            }
            if (counter) {
                counter.textContent = counterText;
            }
            if (lightboxImg) {
                lightboxImg.src = slide.src;
                lightboxImg.alt = projectTitle + ' - ' + slide.caption;
            }
            if (lightboxCaption) {
                lightboxCaption.textContent = slide.caption;
            }
            if (lightboxCounter) {
                lightboxCounter.textContent = counterText;
            }

            thumbButtons.forEach(function (btn, idx) {
                btn.classList.toggle('is-active', idx === currentIndex);
            });
        }

        function openLightbox() {
            if (!lightbox) {
                return;
            }
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
        }

        function closeLightbox() {
            if (!lightbox) {
                return;
            }
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
        }

        thumbButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var idx = parseInt(btn.getAttribute('data-gallery-index'), 10);
                if (!isNaN(idx)) {
                    render(idx);
                }
            });
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', function () { render(currentIndex - 1); });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () { render(currentIndex + 1); });
        }
        if (lightboxPrev) {
            lightboxPrev.addEventListener('click', function () { render(currentIndex - 1); });
        }
        if (lightboxNext) {
            lightboxNext.addEventListener('click', function () { render(currentIndex + 1); });
        }
        if (activeImg) {
            activeImg.addEventListener('click', openLightbox);
            activeImg.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openLightbox();
                }
            });
        }
        if (zoomBtn) {
            zoomBtn.addEventListener('click', openLightbox);
        }
        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }
        if (lightbox) {
            lightbox.addEventListener('click', function (event) {
                if (event.target === lightbox) {
                    closeLightbox();
                }
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft' && slides.length > 1) {
                render(currentIndex - 1);
            } else if (event.key === 'ArrowRight' && slides.length > 1) {
                render(currentIndex + 1);
            } else if (event.key === 'Escape' && lightbox && lightbox.classList.contains('is-open')) {
                closeLightbox();
            }
        });
    })();

    (function () {
        function updateSystrayClock() {
            var now = new Date();
            var timeStr = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
            var dateStr = String(now.getDate()).padStart(2, '0') + '/' + String(now.getMonth() + 1).padStart(2, '0') + '/' + now.getFullYear();
            document.querySelectorAll('.js-systray-clock').forEach(function (el) { el.textContent = timeStr; });
            document.querySelectorAll('.js-systray-date').forEach(function (el) { el.textContent = dateStr; });
        }
        updateSystrayClock();
        setInterval(updateSystrayClock, 1000);

        var workContent = document.getElementById('work-content');
        var detailWin = document.getElementById('project-detail-window');
        var minBtn = document.getElementById('detail-win-min');
        var maxBtn = document.getElementById('detail-win-max');
        var tabBtn = document.getElementById('detail-taskbar-btn');

        if (minBtn && detailWin) {
            minBtn.addEventListener('click', function () {
                var collapsed = detailWin.classList.toggle('is-collapsed');
                if (tabBtn) tabBtn.classList.toggle('is-active', !collapsed);
            });
        }

        if (tabBtn && detailWin) {
            tabBtn.addEventListener('click', function () {
                if (detailWin.classList.contains('is-collapsed')) {
                    detailWin.classList.remove('is-collapsed');
                    tabBtn.classList.add('is-active');
                }
                detailWin.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        if (maxBtn && workContent) {
            maxBtn.addEventListener('click', function () {
                var isWide = workContent.classList.toggle('is-wide');
                maxBtn.textContent = isWide ? '❐' : '□';
            });
        }
    })();
</script>
</body>
</html>
