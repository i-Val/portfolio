<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ($profile?->show_name ?? true) && $profile?->name ? $profile->name . ' - Blog' : 'Blog' }}</title>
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

    @include('partials.nav', ['active' => 'blog'])

    <div class="section blog-section" id="blog">
        <!-- Top Status Bar -->
        <div class="retro-top-bar">
            <div class="system-status">
                <span class="retro-dot-pulse"></span>
                <span>BLOG_ARCHIVE // Blog_Logs.log // status: active</span>
            </div>
            <div class="system-commits d-none d-sm-block">
                entries: {{ $posts->total() }} // page {{ $posts->currentPage() }}/{{ max(1, $posts->lastPage()) }}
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

        <div id="blog-content">
            <div class="retro-window retro-blog-window" id="blog-archive-window">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ BLOG_ARCHIVE.dir</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="blog-win-min" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="blog-win-max" aria-label="Maximize">□</button>
                        <a href="{{ route('home') }}" class="retro-win-btn" aria-label="Close" style="text-decoration:none;">✕</a>
                    </div>
                </div>

                <div class="retro-window-body retro-blog-body">
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <div class="retro-detail-nav-row">
                        <a href="{{ route('home') }}" class="btn-retro-outline retro-btn-sm">[ ← BACK_TO_HOME ]</a>

                        <div class="retro-detail-meta-pill">
                            <span><span class="material-icons">topic</span> {{ $posts->total() }} {{ Str::plural('Article', $posts->total()) }}</span>
                            <span><span class="material-icons">description</span> Page {{ $posts->currentPage() }} / {{ max(1, $posts->lastPage()) }}</span>
                        </div>
                    </div>

                    <div class="retro-cmd-line">C:\LOGS&gt; ls -la ./posts --published</div>
                    <h2 class="retro-blog-heading">My <span>Blog.</span></h2>

                    <div class="row g-3">
                        @forelse($posts as $index => $post)
                            @include('partials.retro-blog-card', ['post' => $post, 'index' => $index, 'startNumber' => $posts->firstItem() ?? 1])
                        @empty
                            <div class="col-12">
                                <p class="retro-empty-msg mb-0">[WARN] No blog posts published yet.</p>
                            </div>
                        @endforelse
                    </div>

                    @if($posts->hasPages())
                        <div class="row retro-pagination">
                            <div class="col-12">
                                {{ $posts->links() }}
                            </div>
                        </div>
                    @endif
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
                <button type="button" class="retro-task-btn is-active" id="blog-taskbar-btn">
                    <span>[📝 Blog_Archive.dir]</span>
                </button>
                <a href="{{ route('portfolio') }}" class="retro-task-btn d-none d-md-inline-flex">
                    <span>[🗔 Portfolio.exe]</span>
                </a>
            </div>
            <div class="retro-systray">
                <div class="net-bars" title="Connection: Optimal">
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                </div>
                <span class="location-badge">ARCHIVE_OK</span>
                <span class="systray-clock js-systray-clock">16:39</span>
                <span class="systray-date js-systray-date d-none d-md-inline">10/11/2026</span>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('assets/js/jquery-3.6.0.js') }}"></script>
<script src="{{ asset('assets/js/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/custom.js') }}"></script>
<script>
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

        var blogContent = document.getElementById('blog-content');
        var blogWin = document.getElementById('blog-archive-window');
        var minBtn = document.getElementById('blog-win-min');
        var maxBtn = document.getElementById('blog-win-max');
        var tabBtn = document.getElementById('blog-taskbar-btn');

        if (minBtn && blogWin) {
            minBtn.addEventListener('click', function () {
                var collapsed = blogWin.classList.toggle('is-collapsed');
                if (tabBtn) tabBtn.classList.toggle('is-active', !collapsed);
            });
        }

        if (tabBtn && blogWin) {
            tabBtn.addEventListener('click', function () {
                if (blogWin.classList.contains('is-collapsed')) {
                    blogWin.classList.remove('is-collapsed');
                    tabBtn.classList.add('is-active');
                }
                blogWin.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        if (maxBtn && blogContent) {
            maxBtn.addEventListener('click', function () {
                var isWide = blogContent.classList.toggle('is-wide');
                maxBtn.textContent = isWide ? '❐' : '□';
            });
        }
    })();
</script>
</body>
</html>
