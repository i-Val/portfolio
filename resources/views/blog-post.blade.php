<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $post->title }}</title>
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

    @php
        $date = $post->published_at ?: $post->created_at;
        $coverImage = $post->cover_image ? Storage::url($post->cover_image) : asset('assets/images/blog/blog-post-1.jpg');
    @endphp

    <div class="section blog-section" id="blog">
        <!-- Top Status Bar -->
        <div class="retro-top-bar">
            <div class="system-status">
                <span class="retro-dot-pulse"></span>
                <span>LOG_READER // post_{{ $post->id }}.md // read_only</span>
            </div>
            <div class="system-commits d-none d-sm-block">
                views: {{ $stats['views'] }} // comments: {{ $stats['comments'] }}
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
            <div class="retro-window retro-blog-window" id="blog-post-window">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ LOG_READER // post_{{ $post->id }}.md</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="post-win-min" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="post-win-max" aria-label="Maximize">□</button>
                        <a href="{{ route('blogs') }}" class="retro-win-btn" aria-label="Close" style="text-decoration:none;">✕</a>
                    </div>
                </div>

                <div class="retro-window-body retro-blog-body">
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <div class="retro-detail-nav-row">
                        <a href="{{ route('blogs') }}" class="btn-retro-outline retro-btn-sm">[ ← BACK_TO_BLOG ]</a>

                        <div class="retro-detail-meta-pill">
                            @if($profile?->show_name ?? true)
                                <span><span class="material-icons">person</span> {{ $profile?->name ?? 'Admin' }}</span>
                            @endif
                            <span class="date"><span class="material-icons">date_range</span> {{ $date?->format('d M Y') }}</span>
                            <span><span class="material-icons">visibility</span> {{ $stats['views'] }} views</span>
                            <span><span class="material-icons">favorite</span> <span id="meta-likes-count">{{ $stats['likes'] }}</span> likes</span>
                        </div>
                    </div>

                    <div class="retro-cmd-line">C:\LOGS&gt; cat ./posts/post_{{ $post->id }}.md</div>
                    <h2 class="retro-detail-heading">{{ $post->title }}</h2>

                    <div class="retro-blog-cover-frame">
                        <div class="retro-blog-cover-bar">
                            <span>IMG_VIEWER // article_cover.jpg</span>
                            <span class="retro-blog-cover-tag">[PUBLISHED]</span>
                        </div>
                        <img src="{{ $coverImage }}" class="retro-blog-cover-img" alt="{{ $post->title }}">
                    </div>

                    @if($post->excerpt)
                        <p class="retro-blog-lead">{{ $post->excerpt }}</p>
                    @endif

                    <div class="retro-blog-article">{!! nl2br(e($post->body)) !!}</div>

                    <div class="blog-actions d-flex flex-wrap align-items-center gap-3">
                        <button id="btn-like" type="button" class="btn action-btn {{ $isLiked ? 'active' : '' }}">
                            <span class="material-icons">{{ $isLiked ? 'favorite' : 'favorite_border' }}</span>
                            <span id="likes-label">{{ $isLiked ? 'Liked' : 'Like' }}</span>
                            (<span id="likes-count">{{ $stats['likes'] }}</span>)
                        </button>
                        <button id="btn-share" type="button" class="btn action-btn">
                            <span class="material-icons">share</span>
                            <span>Share</span>
                            (<span id="shares-count">{{ $stats['shares'] }}</span>)
                        </button>
                        <span id="share-copied" class="share-copied d-none"><span class="material-icons">check</span> Link copied!</span>
                    </div>

                    <div class="blog-comments-section">
                        <div class="retro-cmd-line">C:\LOGS&gt; grep -i comments ./post_{{ $post->id }}.log</div>
                        <h4 class="retro-comments-heading">{{ $stats['comments'] }} Comments</h4>
                        <div class="blog-comments-list">
                            @forelse($comments as $comment)
                                <div class="comment-item">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong class="comment-author">{{ $comment->name }}</strong>
                                        <small class="text-muted">{{ $comment->created_at?->format('d M Y H:i') }}</small>
                                    </div>
                                    <p class="mb-0">{{ $comment->body }}</p>
                                </div>
                            @empty
                                <p class="retro-empty-msg mb-0">[INFO] No comments yet. Be the first to comment!</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="comment-form-container">
                        <div class="comment-form-box">
                            <div class="form-header mb-4">
                                <div class="retro-cmd-line mb-2">C:\LOGS&gt; ./post-comment --interactive</div>
                                <h4 class="form-title mb-1">
                                    <span class="material-icons align-middle me-2" style="color:#4ade80;">mode_comment</span>Leave a Comment
                                </h4>
                                <p class="form-subtitle mb-0">Join the discussion. Your email address will not be published.</p>
                            </div>

                            @if(session('status'))
                                <div class="alert alert-success retro-alert d-flex align-items-center mb-4">
                                    <span class="material-icons me-2">check_circle</span>
                                    <div>{{ session('status') }}</div>
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger retro-alert mb-4">
                                    <ul class="mb-0 ps-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('blogs.comment', $post, false) }}" class="blog-comment-form">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="comment-name" class="form-label">SENDER_NAME <span style="color:#4ade80;">*</span></label>
                                        <div class="input-group-custom">
                                            <span class="input-icon"><span class="material-icons">person_outline</span></span>
                                            <input id="comment-name" type="text" name="name" class="form-input" placeholder="Your name" value="{{ old('name') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="comment-email" class="form-label">EMAIL <small class="text-muted">(OPTIONAL)</small></label>
                                        <div class="input-group-custom">
                                            <span class="input-icon"><span class="material-icons">mail_outline</span></span>
                                            <input id="comment-email" type="email" name="email" class="form-input" placeholder="your@email.com" value="{{ old('email') }}">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="comment-body" class="form-label">COMMENT_PAYLOAD <span style="color:#4ade80;">*</span></label>
                                        <textarea id="comment-body" name="body" class="form-input form-textarea" rows="5" placeholder="Write your thoughts or response..." required>{{ old('body') }}</textarea>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <button type="submit" class="btn-retro-beveled">[ POST_COMMENT.exe ]</button>
                                    </div>
                                </div>
                            </form>
                        </div>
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
                <a href="{{ route('blogs') }}" class="retro-task-btn d-none d-md-inline-flex">
                    <span>[📁 Blog_Archive.dir]</span>
                </a>
                <button type="button" class="retro-task-btn is-active" id="post-taskbar-btn">
                    <span>[📄 {{ Str::limit($post->title, 22) }}]</span>
                </button>
            </div>
            <div class="retro-systray">
                <div class="net-bars" title="Connection: Optimal">
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                </div>
                <span class="location-badge">READ_ONLY</span>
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
        var btnLike = document.getElementById('btn-like');
        var btnShare = document.getElementById('btn-share');
        var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        if (btnLike && csrf) {
            btnLike.addEventListener('click', function () {
                btnLike.disabled = true;
                fetch("{{ route('blogs.like', $post->id) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    var likesCount = document.getElementById('likes-count');
                    var metaLikes = document.getElementById('meta-likes-count');
                    var likesLabel = document.getElementById('likes-label');
                    var icon = btnLike.querySelector('.material-icons');

                    if (likesCount) likesCount.textContent = data.likes;
                    if (metaLikes) metaLikes.textContent = data.likes;

                    if (data.liked) {
                        btnLike.classList.add('active');
                        if (icon) icon.textContent = 'favorite';
                        if (likesLabel) likesLabel.textContent = 'Liked';
                    } else {
                        btnLike.classList.remove('active');
                        if (icon) icon.textContent = 'favorite_border';
                        if (likesLabel) likesLabel.textContent = 'Like';
                    }
                })
                .catch(function (err) {
                    console.error(err);
                })
                .finally(function () {
                    btnLike.disabled = false;
                });
            });
        }

        if (btnShare && csrf) {
            btnShare.addEventListener('click', function () {
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(window.location.href);
                }
                var copied = document.getElementById('share-copied');
                if (copied) {
                    copied.classList.remove('d-none');
                    setTimeout(function () { copied.classList.add('d-none'); }, 3000);
                }
                fetch("{{ route('blogs.share', $post->id) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ platform: 'web' })
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    var sharesCount = document.getElementById('shares-count');
                    if (sharesCount) sharesCount.textContent = data.shares;
                })
                .catch(function (err) {
                    console.error(err);
                });
            });
        }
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

        var blogContent = document.getElementById('blog-content');
        var postWin = document.getElementById('blog-post-window');
        var minBtn = document.getElementById('post-win-min');
        var maxBtn = document.getElementById('post-win-max');
        var tabBtn = document.getElementById('post-taskbar-btn');

        if (minBtn && postWin) {
            minBtn.addEventListener('click', function () {
                var collapsed = postWin.classList.toggle('is-collapsed');
                if (tabBtn) tabBtn.classList.toggle('is-active', !collapsed);
            });
        }

        if (tabBtn && postWin) {
            tabBtn.addEventListener('click', function () {
                if (postWin.classList.contains('is-collapsed')) {
                    postWin.classList.remove('is-collapsed');
                    tabBtn.classList.add('is-active');
                }
                postWin.scrollIntoView({ behavior: 'smooth', block: 'start' });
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
