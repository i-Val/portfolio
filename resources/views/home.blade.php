@php
    $showName = $profile?->show_name ?? true;
    $showHeadline = $profile?->show_headline ?? true;
    $showBirthdate = $profile?->show_birthdate ?? true;
    $showPhone = $profile?->show_phone ?? true;
    $showLocation = $profile?->show_location ?? true;
    $showEmail = $profile?->show_email ?? true;
@endphp
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $showName && $profile?->name ? $profile->name . ' - Portfolio' : 'Portfolio' }}</title>
    <link rel="shortcut icon" href="{{ $siteProfile?->favicon ? Storage::url($siteProfile->favicon) : asset('favicon.ico') }}">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@300;400;500;600;700&amp;family=Playfair+Display:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/simplebar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/skins/black.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/tech-retro-os.css') }}">
    <script src="{{ asset('assets/js/modernizr.js') }}"></script>
</head>
<body class="dark index">
<div id="wrapper" class="page" data-simplebar>
    <div id="loader-wrapper">
        <div id="loader"></div>
        <div class="loader-section section-left"></div>
        <div class="loader-section section-right"></div>
    </div>

    <div id="transitionblock"></div>
    <div id="navigation" class="is-fixed">
        <a href="#" class="navigation-trigger">Menu<span></span></a>
        <nav id="main-navigation">
            <ul>
                <li><a href="#home" class="link-page link-home active"><span class="material-icons">home</span>home</a></li>
                <li><a href="#about" class="link-page link-about"><span class="material-icons">article</span>about</a></li>
                <li><a href="#services" class="link-page"><span class="material-icons">build</span>services</a></li>
                <li><a href="#work" class="link-page link-work"><span class="material-icons">cases</span>portfolio</a></li>
                <li><a href="#contact" class="link-page"><span class="material-icons">email</span>contact</a></li>
                <li><a href="#blog" class="link-page"><span class="material-icons">topic</span>blog</a></li>
            </ul>
        </nav>
    </div>

    <div class="home-section" id="home">
        <div class="home-content">
            <!-- Top Status Bar -->
            <div class="retro-top-bar">
                <div class="system-status">
                    <span class="retro-dot-pulse"></span>
                    <span>SYSTEM_BOOT // initialization // latency: <span id="retro-latency">12ms</span></span>
                </div>
                <div class="system-commits">
                    commits: 142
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

            <!-- Left Desktop Shortcut Icons -->
            <div class="retro-desktop-icons">
                <a href="#work" class="retro-desktop-icon link-page" title="Open Portfolio (Portfolio.exe)">
                    <div class="icon-graphic">
                        <svg viewBox="0 0 36 36" width="36" height="36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="3" y="3" width="30" height="30" rx="2" fill="#2563eb" stroke="#1d4ed8" stroke-width="1.5"/>
                            <rect x="8" y="3" width="20" height="13" fill="#cbd5e1" stroke="#94a3b8" stroke-width="1"/>
                            <rect x="19" y="5" width="4" height="8" fill="#1e293b"/>
                            <rect x="6" y="19" width="24" height="14" rx="1" fill="#f8fafc" stroke="#e2e8f0"/>
                            <line x1="9" y1="23" x2="27" y2="23" stroke="#f97316" stroke-width="2"/>
                            <line x1="9" y1="27" x2="27" y2="27" stroke="#cbd5e1" stroke-width="1.5"/>
                            <line x1="9" y1="30" x2="22" y2="30" stroke="#cbd5e1" stroke-width="1.5"/>
                        </svg>
                    </div>
                    <span class="icon-label">Portfolio.exe</span>
                </a>

                <a href="#services" class="retro-desktop-icon link-page" title="Open Services">
                    <div class="icon-graphic">
                        <svg viewBox="0 0 36 36" width="36" height="36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 8C4 6.89543 4.89543 6 6 6H14L17 9H30C31.1046 9 32 9.89543 32 11V15H4V8Z" fill="#d97706"/>
                            <rect x="4" y="13" width="28" height="17" rx="1.5" fill="#f59e0b" stroke="#b45309" stroke-width="1.5"/>
                            <rect x="6" y="15" width="24" height="4" fill="#fbbf24"/>
                        </svg>
                    </div>
                    <span class="icon-label">Services</span>
                </a>

                <a href="#about" class="retro-desktop-icon link-page" title="Open About Me (About_Me.txt)">
                    <div class="icon-graphic">
                        <svg viewBox="0 0 36 36" width="36" height="36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 4C7 2.89543 7.89543 2 9 2H22L29 9V32C29 33.1046 28.1046 34 27 34H9C7.89543 34 7 33.1046 7 32V4Z" fill="#f8fafc" stroke="#94a3b8" stroke-width="1.5"/>
                            <path d="M22 2V9H29" fill="#e2e8f0" stroke="#94a3b8" stroke-width="1.5"/>
                            <circle cx="18" cy="15" r="4" fill="#3b82f6"/>
                            <path d="M12 25C12 22 14.5 21 18 21C21.5 21 24 22 24 25" stroke="#3b82f6" stroke-width="2" stroke-linecap="round"/>
                            <line x1="11" y1="29" x2="25" y2="29" stroke="#94a3b8" stroke-width="1.5"/>
                        </svg>
                    </div>
                    <span class="icon-label">About_Me.txt</span>
                </a>

                <a href="#contact" class="retro-desktop-icon link-page" title="Open Contact (Contact.lnk)">
                    <div class="icon-graphic">
                        <svg viewBox="0 0 36 36" width="36" height="36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="4" y="8" width="28" height="20" rx="2" fill="#f8fafc" stroke="#64748b" stroke-width="1.5"/>
                            <path d="M4 9L18 19L32 9" stroke="#64748b" stroke-width="1.5" stroke-linejoin="round"/>
                            <rect x="2" y="20" width="12" height="12" fill="#ffffff" stroke="#94a3b8" stroke-width="1"/>
                            <path d="M5 28L8 23L11 26" fill="none" stroke="#2563eb" stroke-width="1.5"/>
                            <path d="M8 23L11 26" stroke="#2563eb" stroke-width="1.5"/>
                            <path d="M5 28C6 25 7 24 9 24" stroke="#2563eb" stroke-width="1.5"/>
                        </svg>
                    </div>
                    <span class="icon-label">Contact.lnk</span>
                </a>

                <div class="retro-desktop-icon" id="retro-trash-icon" title="Recycle Bin">
                    <div class="icon-graphic">
                        <svg viewBox="0 0 36 36" width="36" height="36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 9H28L25 32H11L8 9Z" fill="#94a3b8" stroke="#475569" stroke-width="1.5"/>
                            <line x1="6" y1="9" x2="30" y2="9" stroke="#334155" stroke-width="2" stroke-linecap="round"/>
                            <rect x="14" y="5" width="8" height="4" rx="1" fill="#64748b" stroke="#334155" stroke-width="1.5"/>
                            <line x1="13" y1="14" x2="14" y2="27" stroke="#cbd5e1" stroke-width="1.5"/>
                            <line x1="18" y1="14" x2="18" y2="27" stroke="#cbd5e1" stroke-width="1.5"/>
                            <line x1="23" y1="14" x2="22" y2="27" stroke="#cbd5e1" stroke-width="1.5"/>
                        </svg>
                    </div>
                    <span class="icon-label">Trash</span>
                </div>
            </div>

            <!-- Bottom Left / Right Coordinates -->
            <div class="retro-bottom-meta d-none d-md-flex">
                <div>LOC_LAT / LONG</div>
                <div class="system-commits">commits: 142</div>
            </div>

            <!-- Boot Sequence Window (Retro Loading Screen) -->
            <div class="retro-window retro-boot-window" id="boot-window">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ BOOT_SEQUENCE.sys</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="boot-btn-minimize" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="boot-btn-maximize" aria-label="Maximize">□</button>
                        <button type="button" class="retro-win-btn" id="boot-btn-close" aria-label="Close">✕</button>
                    </div>
                </div>

                <div class="retro-window-body retro-boot-body">
                    <!-- Corner Crosshairs -->
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <div class="boot-bios-header">
                        BIOS V4.0 // CPU: INTEL_80486_DX4 // MEM: 65536 KB
                    </div>

                    <div class="boot-cmd">
                        C:\&gt; load OS_Y2K.EXE
                    </div>

                    <div class="boot-log-container">
                        <div class="boot-log-item" id="boot-line-1">
                            <span class="boot-tag-ok">[OK]</span> Initializing retro-operating environment...
                        </div>
                        <div class="boot-log-item" id="boot-line-2">
                            <span class="boot-tag-ok">[OK]</span> Establishing terminal interfaces...
                        </div>
                        <div class="boot-log-item" id="boot-line-3">
                            <span class="boot-tag-ok">[OK]</span> Loading system dependencies (Laravel, JS, Docker)...
                        </div>
                        <div class="boot-log-item" id="boot-line-4">
                            <span class="boot-tag-ok">[OK]</span> Connecting to {{ $showLocation && $profile?->location ? $profile->location : 'Merzouga, Morocco' }} [TARGET_HOST]...
                        </div>
                    </div>

                    <div class="boot-meta-line">
                        <span class="retro-dot-pulse"></span> UPTIME: 99.88% // STATUS: <span id="boot-status-text">DEPLOYING</span>
                    </div>

                    <div class="boot-progress-line">
                        <span class="retro-dot-pulse"></span> FILE: portfolio_assets.tar <span class="boot-progress-ascii" id="boot-progress-ascii">[░░░░░░░░░░░░░░░░░]</span> <span id="boot-progress-num">0%</span>
                    </div>

                    <div class="boot-prompt-line">
                        <span id="boot-prompt-msg">Please wait, loading guest environment...</span><span class="retro-cursor"></span>
                    </div>

                    <div class="boot-skip-hint" id="boot-skip-btn">
                        [ ESC or Click to skip ]
                    </div>
                </div>
            </div>

            <!-- Central Retro OS Window (Main Desktop Workspace) -->
            <div class="retro-window" id="welcome-window" style="opacity: 0; pointer-events: none;">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ WELCOME_DESK.exe</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="win-btn-minimize" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="win-btn-maximize" aria-label="Maximize">□</button>
                        <button type="button" class="retro-win-btn" id="win-btn-close" aria-label="Close">✕</button>
                    </div>
                </div>

                <div class="retro-window-body">
                    <!-- Corner Crosshairs -->
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <!-- Status Meta Row -->
                    <div class="retro-meta-row">
                        <div class="status-badge">
                            <span class="status-dot"></span>
                            <span>[ USER: GUEST // status: explore_mode ]</span>
                        </div>
                        <div class="role-label">
                            {{ $showHeadline && $profile?->headline ? $profile->headline : 'Software Engineer // Systems & Scalable Web' }}
                        </div>
                    </div>

                    <!-- Main Heading -->
                    <h1 class="retro-heading">
                        @if($showName)
                            Hi ! I'm {{ $profile?->name ?? 'Valentine Iwuchukwu' }}.
                        @else
                            Hello ! Welcome.
                        @endif
                    </h1>

                    <!-- Description Bio -->
                    <p class="retro-bio">
                        {{ $profile?->bio ?: 'Building high-performance backend systems, interactive web applications, and scalable infrastructure.' }}
                    </p>

                    <!-- Actions Row -->
                    <div class="retro-actions">
                        <a href="#work" class="btn-retro-outline link-page">[ EXPLORE PROJECTS.sh ]</a>
                        <a href="#contact" class="btn-retro-beveled link-page">[ GET_IN_TOUCH.exe ]</a>
                    </div>
                </div>
            </div>

            <!-- Retro Start Menu Pop-up -->
            <div class="retro-start-menu" id="retro-start-menu">
                <div class="retro-start-sidebar">
                    <span>DESK_OS 95</span>
                </div>
                <ul class="retro-start-list">
                    <li><a href="#work" class="link-page"><span class="material-icons" style="font-size:16px;">folder</span> Portfolio.exe</a></li>
                    <li><a href="#services" class="link-page"><span class="material-icons" style="font-size:16px;">build</span> Services.dir</a></li>
                    <li><a href="#about" class="link-page"><span class="material-icons" style="font-size:16px;">description</span> About_Me.txt</a></li>
                    <li><a href="#contact" class="link-page"><span class="material-icons" style="font-size:16px;">email</span> Contact.lnk</a></li>
                    <li><a href="{{ route('blogs') }}"><span class="material-icons" style="font-size:16px;">article</span> Blog_Posts.log</a></li>
                    <li class="retro-start-divider"></li>
                    <li><a href="{{ route('dashboard') }}"><span class="material-icons" style="font-size:16px;">terminal</span> Admin_Console.exe</a></li>
                </ul>
            </div>

            <!-- Bottom Retro Win95 Taskbar -->
            <div class="retro-taskbar">
                <div class="retro-taskbar-left">
                    <button type="button" class="retro-start-btn" id="retro-start-button">
                        <svg class="retro-start-flag" viewBox="0 0 16 16" width="16" height="16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="1" y="2" width="6" height="5" fill="#ef4444"/>
                            <rect x="8" y="1" width="6" height="5" fill="#22c55e"/>
                            <rect x="2" y="8" width="6" height="5" fill="#3b82f6"/>
                            <rect x="9" y="7" width="6" height="5" fill="#eab308"/>
                        </svg>
                        <span>Start</span>
                    </button>
                    <button type="button" class="retro-task-btn is-active" id="taskbar-boot-btn">
                        <span>[&gt;_ BOOT_SEQUENCE.sys]</span>
                    </button>
                    <button type="button" class="retro-task-btn" id="taskbar-window-btn">
                        <span>[🗔 WELCOME_DESK.exe]</span>
                    </button>
                </div>
                <div class="retro-systray">
                    <div class="net-bars" title="Connection: Optimal">
                        <span class="net-bar"></span>
                        <span class="net-bar"></span>
                        <span class="net-bar"></span>
                        <span class="net-bar"></span>
                    </div>
                    <span class="location-badge">Niger 🇳🇬</span>
                    <span class="systray-clock js-systray-clock" id="systray-clock">16:39</span>
                    <span class="systray-date js-systray-date d-none d-md-inline" id="systray-date">10/11/2026</span>
                </div>
            </div>

            <!-- Retro Toast -->
            <div class="retro-toast" id="retro-toast">
                <span class="material-icons" style="font-size:16px;color:#10b981;">check_circle</span>
                <span id="retro-toast-msg">SYSTEM: All files clean.</span>
            </div>
        </div>
    </div>

    <div class="section about-section" id="about">
        <!-- Top Status Bar -->
        <div class="retro-top-bar">
            <div class="system-status">
                <span class="retro-dot-pulse"></span>
                <span>SYSTEM_PROFILE // About_Me.txt // mode: read_only</span>
            </div>
            <div class="system-commits d-none d-sm-block">
                modules: {{ $skills->count() }} // verified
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

        <div id="about-content">
            @php
                $aboutPhoto = $profile?->about_image ? Storage::url($profile->about_image) : ($profile?->avatar ? Storage::url($profile->avatar) : asset('assets/images/man.jpg'));
                $aboutLeftItems = array_values(array_filter([
                    $showBirthdate ? ['icon' => 'cake', 'label' => 'Birthdate', 'value' => $profile?->birthdate?->format('d M Y') ?? 'N/A'] : null,
                    $showName ? ['icon' => 'person', 'label' => 'Name', 'value' => $profile?->name ?? 'N/A'] : null,
                    $showHeadline ? ['icon' => 'work', 'label' => 'Headline', 'value' => $profile?->headline ?? 'N/A'] : null,
                ]));
                $aboutRightItems = array_values(array_filter([
                    $showPhone ? ['icon' => 'call', 'label' => 'Phone', 'value' => $profile?->phone ?? 'N/A'] : null,
                    $showLocation ? ['icon' => 'location_on', 'label' => 'Address', 'value' => $profile?->location ?? 'N/A'] : null,
                    $showEmail ? ['icon' => 'email', 'label' => 'Email', 'value' => $profile?->email ?? 'N/A'] : null,
                ]));
                $specItems = array_merge($aboutLeftItems, $aboutRightItems);
                $showSkillPercent = $siteProfile?->show_skill_percent ?? true;
            @endphp

            <!-- About Me Window -->
            <div class="retro-window retro-about-window" id="about-bio-window">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ ABOUT_ME.txt</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="about-bio-min" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="about-bio-max" aria-label="Maximize">□</button>
                        <button type="button" class="retro-win-btn" id="about-bio-close" aria-label="Close">✕</button>
                    </div>
                </div>

                <div class="retro-window-body retro-about-body">
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <div class="retro-meta-row">
                        <div class="status-badge">
                            <span class="status-dot"></span>
                            <span>[ FILE: /home/guest/About_Me.txt // UTF-8 ]</span>
                        </div>
                        <div class="role-label">
                            {{ $showHeadline && $profile?->headline ? $profile->headline : 'Software Engineer // Systems & Scalable Web' }}
                        </div>
                    </div>

                    <div class="retro-cmd-line">C:\USER&gt; cat about_me.txt --verbose</div>
                    <h2 class="retro-about-heading">About <span>Me.</span></h2>

                    <div class="row g-4 align-items-start">
                        <div class="col-12 col-lg-5">
                            <div class="retro-img-frame">
                                <div class="retro-img-bar">
                                    <span>IMG_VIEWER // subject_01.jpg</span>
                                    <span class="retro-img-tag">[24-BIT]</span>
                                </div>
                                <div class="retro-img-viewport">
                                    <img class="img-fluid d-block retro-about-photo" src="{{ $aboutPhoto }}" alt="{{ $showName ? ($profile?->name ?? 'Profile photo') : 'Profile photo' }}">
                                </div>
                                <div class="retro-img-footer">
                                    <span class="retro-img-status">
                                        <span class="retro-dot-pulse"></span>
                                        <span>STATUS: ONLINE</span>
                                    </span>
                                    @if($showLocation && $profile?->location)
                                        <span class="retro-img-loc">{{ $profile->location }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-7">
                            <div class="retro-about-bio">
                                {!! $profile?->about_text ?: ($profile?->bio ?: 'Update your About text from admin to introduce yourself here.') !!}
                            </div>

                            @if(!empty($specItems))
                                <div class="retro-specs-grid">
                                    @foreach($specItems as $infoItem)
                                        <div class="retro-spec-item">
                                            <span class="material-icons retro-spec-icon">{{ $infoItem['icon'] }}</span>
                                            <div class="retro-spec-content">
                                                <span class="retro-spec-label">{{ $infoItem['label'] }}</span>
                                                <span class="retro-spec-value">{{ $infoItem['value'] }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="retro-actions">
                                @if($profile?->resume_url)
                                    <a href="{{ $profile->resume_url }}" class="btn-retro-beveled" target="_blank" rel="noopener">[ DOWNLOAD_CV.pdf ]</a>
                                @endif
                                <a href="#work" class="btn-retro-outline link-page">[ EXPLORE PROJECTS.sh ]</a>
                                <a href="#contact" class="btn-retro-outline link-page">[ GET_IN_TOUCH.exe ]</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Skills Matrix Window -->
            <div class="retro-window retro-skills-window" id="about-skills-window">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ SKILLS_MATRIX.cfg</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="about-skills-min" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="about-skills-max" aria-label="Maximize">□</button>
                    </div>
                </div>

                <div class="retro-window-body retro-skills-body">
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <div class="retro-meta-row">
                        <div class="status-badge">
                            <span class="status-dot"></span>
                            <span>[ MODULES: {{ $skills->count() }} LOADED // KERNEL: ACTIVE ]</span>
                        </div>
                        <div class="role-label">
                            SYS_SCAN // {{ $showSkillPercent ? 'METRICS: VISIBLE' : 'METRICS: HIDDEN' }}
                        </div>
                    </div>

                    <div class="retro-cmd-line">C:\USER&gt; ./inspect-skills --all</div>
                    <h3 class="retro-skills-heading">My <span>Skills.</span></h3>

                    <div class="row g-3">
                        @forelse($skills as $index => $skill)
                            @php $pct = max(0, min(100, (int) $skill->percent)); @endphp
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="retro-skill-card h-100">
                                    <div class="retro-skill-card-head">
                                        <span class="retro-skill-id">MOD_{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        @if($showSkillPercent)
                                            <span class="retro-skill-pct">{{ $pct }}%</span>
                                        @endif
                                    </div>
                                    <div class="retro-skill-main">
                                        <div class="retro-skill-icon-box">
                                            @if($skill->icon)
                                                <img src="{{ Storage::url($skill->icon) }}" alt="{{ $skill->title }}" class="retro-skill-icon">
                                            @else
                                                <span class="retro-skill-fallback">&gt;_</span>
                                            @endif
                                        </div>
                                        <div class="retro-skill-title">{{ $skill->title }}</div>
                                    </div>
                                    @if($showSkillPercent)
                                        <div class="retro-skill-bar" aria-label="{{ $skill->title }} {{ $pct }}%">
                                            <span class="retro-skill-bar-fill" style="width: {{ $pct }}%;"></span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="retro-empty-msg mb-0">[WARN] No skills available yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Retro Win95 Taskbar -->
        <div class="retro-taskbar">
            <div class="retro-taskbar-left">
                <a href="#home" class="retro-start-btn link-page" title="Return to Desktop" style="text-decoration: none;">
                    <svg class="retro-start-flag" viewBox="0 0 16 16" width="16" height="16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="1" y="2" width="6" height="5" fill="#ef4444"/>
                        <rect x="8" y="1" width="6" height="5" fill="#22c55e"/>
                        <rect x="2" y="8" width="6" height="5" fill="#3b82f6"/>
                        <rect x="9" y="7" width="6" height="5" fill="#eab308"/>
                    </svg>
                    <span>Desktop</span>
                </a>
                <button type="button" class="retro-task-btn is-active" id="about-taskbar-bio-btn">
                    <span>[📄 About_Me.txt]</span>
                </button>
                <button type="button" class="retro-task-btn is-active" id="about-taskbar-skills-btn">
                    <span>[⚙ Skills_Matrix.cfg]</span>
                </button>
                <a href="#work" class="retro-task-btn link-page d-none d-md-inline-flex">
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
                <span class="location-badge">READ_ONLY</span>
                <span class="systray-clock js-systray-clock">16:39</span>
                <span class="systray-date js-systray-date d-none d-md-inline">10/11/2026</span>
            </div>
        </div>
    </div>

    <div class="section about-section" id="services">
        <!-- Top Status Bar -->
        <div class="retro-top-bar">
            <div class="system-status">
                <span class="retro-dot-pulse"></span>
                <span>SERVICE_DAEMON // Services.dir // status: online</span>
            </div>
            <div class="system-commits d-none d-sm-block">
                active_units: {{ $services->count() }} // ready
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

        <div id="services-content">
            <div class="retro-window retro-services-window" id="services-window">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ SERVICES_DAEMON.dir</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="services-win-min" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="services-win-max" aria-label="Maximize">□</button>
                        <button type="button" class="retro-win-btn" id="services-win-close" aria-label="Close">✕</button>
                    </div>
                </div>

                <div class="retro-window-body retro-services-body">
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <div class="retro-meta-row">
                        <div class="status-badge">
                            <span class="status-dot"></span>
                            <span>[ DIR: /sys/services // {{ $services->count() }} ACTIVE_UNITS ]</span>
                        </div>
                        <div class="role-label">
                            SLA_MODE // PRODUCTION_READY
                        </div>
                    </div>

                    <div class="retro-cmd-line">C:\USER&gt; systemctl list-units --type=service</div>
                    <h2 class="retro-services-heading">My <span>Services.</span></h2>

                    <div class="row g-3">
                        @forelse($services as $index => $service)
                            @php $unitIndex = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); @endphp
                            <div class="col-12 col-md-6">
                                <div class="retro-service-card h-100">
                                    <div class="retro-service-card-head">
                                        <span class="retro-service-id">SVC_{{ $unitIndex }} // RUNNING</span>
                                        <span class="retro-service-badge">[ONLINE]</span>
                                    </div>
                                    <div class="retro-service-main">
                                        <span class="retro-service-icon-box">
                                            @if($service->icon)
                                                <i class="{{ $service->icon }}"></i>
                                            @else
                                                <span>&gt;_</span>
                                            @endif
                                        </span>
                                        <h5 class="retro-service-title mb-0">{{ $service->title }}</h5>
                                    </div>
                                    <div class="retro-service-desc">{{ $service->description }}</div>
                                    <div class="retro-service-footer">
                                        <span class="retro-service-unit">unit: {{ Str::slug($service->title) }}.service</span>
                                        <span>PID {{ 1024 + ($index * 37) }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="retro-empty-msg mb-0">[WARN] No services available yet.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="retro-services-cta">
                        <div>
                            <div class="retro-services-cta-label">READY_TO_DEPLOY // COLLABORATION</div>
                            <div class="retro-services-cta-copy">Need one of these capabilities for your product or team?</div>
                        </div>
                        <div class="retro-actions">
                            <a href="#contact" class="btn-retro-beveled link-page">[ START_PROJECT.exe ]</a>
                            <a href="#work" class="btn-retro-outline link-page">[ EXPLORE PROJECTS.sh ]</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Retro Win95 Taskbar -->
        <div class="retro-taskbar">
            <div class="retro-taskbar-left">
                <a href="#home" class="retro-start-btn link-page" title="Return to Desktop" style="text-decoration: none;">
                    <svg class="retro-start-flag" viewBox="0 0 16 16" width="16" height="16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="1" y="2" width="6" height="5" fill="#ef4444"/>
                        <rect x="8" y="1" width="6" height="5" fill="#22c55e"/>
                        <rect x="2" y="8" width="6" height="5" fill="#3b82f6"/>
                        <rect x="9" y="7" width="6" height="5" fill="#eab308"/>
                    </svg>
                    <span>Desktop</span>
                </a>
                <button type="button" class="retro-task-btn is-active" id="services-taskbar-btn">
                    <span>[📁 Services.dir]</span>
                </button>
                <a href="#about" class="retro-task-btn link-page d-none d-md-inline-flex">
                    <span>[📄 About_Me.txt]</span>
                </a>
                <a href="#work" class="retro-task-btn link-page d-none d-md-inline-flex">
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
                <span class="location-badge">DAEMONS_OK</span>
                <span class="systray-clock js-systray-clock">16:39</span>
                <span class="systray-date js-systray-date d-none d-md-inline">10/11/2026</span>
            </div>
        </div>
    </div>

    <div class="section work-section" id="work">
        <!-- Top Status Bar -->
        <div class="retro-top-bar">
            <div class="system-status">
                <span class="retro-dot-pulse"></span>
                <span>PROJECT_EXPLORER // Portfolio.exe // index: active</span>
            </div>
            <div class="system-commits d-none d-sm-block">
                builds: {{ $projects->total() }} // page {{ $projects->currentPage() }}/{{ max(1, $projects->lastPage()) }}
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
            <div class="retro-window retro-work-window" id="work-window">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ PORTFOLIO_EXPLORER.exe</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="work-win-min" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="work-win-max" aria-label="Maximize">□</button>
                        <button type="button" class="retro-win-btn" id="work-win-close" aria-label="Close">✕</button>
                    </div>
                </div>

                <div class="retro-window-body retro-work-body">
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <div class="retro-meta-row">
                        <div class="status-badge">
                            <span class="status-dot"></span>
                            <span>[ DIR: /var/www/projects // {{ $projects->total() }} ARCHIVES ]</span>
                        </div>
                        <div class="role-label">
                            PAGE {{ $projects->currentPage() }} OF {{ max(1, $projects->lastPage()) }}
                        </div>
                    </div>

                    <div class="retro-cmd-line">C:\USER&gt; ls -la ./projects --sort=featured</div>
                    <h2 class="retro-work-heading">My <span>Portfolio.</span></h2>

                    <div class="row g-3">
                        @forelse($projects as $index => $project)
                            @php
                                $projectImage = $project->image
                                    ? (str_starts_with($project->image, 'http') || str_starts_with($project->image, '/') ? $project->image : Storage::url($project->image))
                                    : asset('assets/images/projects/1.jpg');
                                $totalPhotos = ($project->image ? 1 : 0) + ($project->images_count ?? 0);
                                $projIndex = str_pad((string) (($projects->firstItem() ?? 1) + $index), 2, '0', STR_PAD_LEFT);
                            @endphp
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="retro-project-card h-100">
                                    <div class="retro-project-card-head">
                                        <span class="retro-project-id">PRJ_{{ $projIndex }} // {{ $project->category ?: 'General' }}</span>
                                        @if($project->is_featured)
                                            <span class="retro-project-featured">[FEATURED]</span>
                                        @else
                                            <span class="retro-project-badge">[BUILD]</span>
                                        @endif
                                    </div>

                                    <a href="{{ route('portfolio.show', $project->slug) }}" class="retro-project-thumb-link">
                                        <img class="retro-project-img" src="{{ $projectImage }}" alt="{{ $project->title }}">
                                        @if(($project->images_count ?? 0) > 0)
                                            <span class="project-angles-badge" title="View {{ $totalPhotos }} project angles">
                                                <span class="material-icons">photo_library</span> {{ $totalPhotos }}
                                            </span>
                                        @endif
                                    </a>

                                    <div class="retro-project-body">
                                        <a href="{{ route('portfolio.show', $project->slug) }}" class="retro-project-title">{{ $project->title }}</a>
                                        <div class="retro-project-meta">
                                            {{ $project->category ?: 'General' }}
                                            @if(($project->images_count ?? 0) > 0)
                                                · {{ $totalPhotos }} {{ Str::plural('angle', $totalPhotos) }}
                                            @endif
                                        </div>
                                        <p class="retro-project-desc">{{ Str::limit(strip_tags($project->description ?? ''), 85) ?: 'No description.' }}</p>
                                    </div>

                                    <div class="retro-project-footer">
                                        <a href="{{ route('portfolio.show', $project->slug) }}" class="btn-retro-outline retro-btn-sm">[ INSPECT.exe ]</a>
                                        @if($project->project_url)
                                            <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="btn-retro-beveled retro-btn-sm">[ LIVE ↗ ]</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="retro-empty-msg mb-0">[WARN] No projects available yet.</p>
                            </div>
                        @endforelse
                    </div>

                    @if($projects->hasPages())
                        <div class="row portfolio-pagination">
                            <div class="col-12">
                                {{ $projects->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bottom Retro Win95 Taskbar -->
        <div class="retro-taskbar">
            <div class="retro-taskbar-left">
                <a href="#home" class="retro-start-btn link-page" title="Return to Desktop" style="text-decoration: none;">
                    <svg class="retro-start-flag" viewBox="0 0 16 16" width="16" height="16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="1" y="2" width="6" height="5" fill="#ef4444"/>
                        <rect x="8" y="1" width="6" height="5" fill="#22c55e"/>
                        <rect x="2" y="8" width="6" height="5" fill="#3b82f6"/>
                        <rect x="9" y="7" width="6" height="5" fill="#eab308"/>
                    </svg>
                    <span>Desktop</span>
                </a>
                <button type="button" class="retro-task-btn is-active" id="work-taskbar-btn">
                    <span>[🗔 Portfolio.exe]</span>
                </button>
                <a href="#services" class="retro-task-btn link-page d-none d-md-inline-flex">
                    <span>[📁 Services.dir]</span>
                </a>
                <a href="#about" class="retro-task-btn link-page d-none d-md-inline-flex">
                    <span>[📄 About_Me.txt]</span>
                </a>
            </div>
            <div class="retro-systray">
                <div class="net-bars" title="Connection: Optimal">
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                </div>
                <span class="location-badge">REPO_SYNC</span>
                <span class="systray-clock js-systray-clock">16:39</span>
                <span class="systray-date js-systray-date d-none d-md-inline">10/11/2026</span>
            </div>
        </div>
    </div>

    <div class="section contact-section" id="contact">
        <!-- Top Status Bar -->
        <div class="retro-top-bar">
            <div class="system-status">
                <span class="retro-dot-pulse"></span>
                <span>COMM_TERMINAL // Contact.lnk // channel: encrypted</span>
            </div>
            <div class="system-commits d-none d-sm-block">
                protocol: SMTP_RELAY // ready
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

        <div id="contact-content">
            @php
                $contactBoxes = array_values(array_filter([
                    $showPhone ? ['icon' => 'call', 'label' => 'PHONE_LINE', 'value' => $profile?->phone ?? 'N/A'] : null,
                    $showEmail ? ['icon' => 'email', 'label' => 'SMTP_ADDR', 'value' => $profile?->email ?? 'N/A'] : null,
                    $showLocation ? ['icon' => 'location_on', 'label' => 'NODE_LOC', 'value' => $profile?->location ?? 'N/A'] : null,
                ]));
                $contactColClass = match (count($contactBoxes)) {
                    1 => 'col-12',
                    2 => 'col-12 col-md-6',
                    default => 'col-12 col-md-4',
                };
                $contactSocials = array_values(array_filter([
                    $profile?->github_url ? ['label' => 'GITHUB', 'url' => $profile->github_url] : null,
                    $profile?->linkedin_url ? ['label' => 'LINKEDIN', 'url' => $profile->linkedin_url] : null,
                    $profile?->twitter_url ? ['label' => 'X / TWITTER', 'url' => $profile->twitter_url] : null,
                ]));
            @endphp

            <div class="retro-window retro-contact-window" id="contact-window">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ CONTACT_DISPATCH.exe</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="contact-win-min" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="contact-win-max" aria-label="Maximize">□</button>
                        <button type="button" class="retro-win-btn" id="contact-win-close" aria-label="Close">✕</button>
                    </div>
                </div>

                <div class="retro-window-body retro-contact-body">
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <div class="retro-meta-row">
                        <div class="status-badge">
                            <span class="status-dot"></span>
                            <span>[ ENDPOINT: /contact/dispatch // TLS 1.3 ]</span>
                        </div>
                        <div class="role-label">
                            RESPONSE_SLA // &lt; 24H
                        </div>
                    </div>

                    <div class="retro-cmd-line">C:\USER&gt; ./open-comm-link --interactive</div>
                    <h2 class="retro-contact-heading">Get In <span>Touch.</span></h2>

                    @if(!empty($contactBoxes))
                        <div class="row g-3">
                            @foreach($contactBoxes as $index => $box)
                                <div class="{{ $contactColClass }}">
                                    <div class="retro-comm-card">
                                        <div class="retro-comm-card-head">
                                            <span>CH_0{{ $index + 1 }} // {{ $box['label'] }}</span>
                                            <span class="retro-comm-badge">[ACTIVE]</span>
                                        </div>
                                        <div class="retro-comm-card-body">
                                            <span class="material-icons retro-comm-card-icon">{{ $box['icon'] }}</span>
                                            <span class="retro-comm-card-value">{{ $box['value'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="retro-comm-divider"></div>
                    @endif

                    <div class="row g-4 align-items-start">
                        <div class="col-12 col-lg-4">
                            <div class="retro-comm-panel">
                                <div class="retro-comm-panel-tag">TRANSMISSION_INFO // README</div>
                                <h4>Send a Message</h4>
                                <p>Feel free to get in touch with me. I am always open to discussing new projects, engineering work, or creative ideas.</p>
                                <ul class="retro-comm-status-list">
                                    <li><span class="retro-comm-status-ok">[OK]</span> Direct inbox delivery</li>
                                    <li><span class="retro-comm-status-ok">[OK]</span> CSRF-protected payload</li>
                                    <li><span class="retro-comm-status-ok">[OK]</span> Remote &amp; async friendly</li>
                                </ul>
                                @if(!empty($contactSocials))
                                    <div class="retro-comm-socials">
                                        @foreach($contactSocials as $social)
                                            <a href="{{ $social['url'] }}" class="retro-social-chip" target="_blank" rel="noopener">[ {{ $social['label'] }} ↗ ]</a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12 col-lg-8">
                            <div class="retro-comm-form-box">
                                <div id="contact-success" class="alert alert-success retro-alert d-none"></div>
                                <div id="contact-errors" class="alert alert-danger retro-alert d-none"></div>
                                @if(session('status'))
                                    <div class="alert alert-success retro-alert">{{ session('status') }}</div>
                                @endif
                                @if($errors->any())
                                    <div class="alert alert-danger retro-alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                                @endif

                                <form class="formcontact" method="post" action="{{ route('contact.submit', [], false) }}">
                                    @csrf
                                    <div class="row g-3 contactform">
                                        <div class="col-12 col-md-4">
                                            <div class="retro-field-group">
                                                <label class="retro-field-label" for="contact-name">SENDER_NAME <span class="req">*</span></label>
                                                <input id="contact-name" type="text" name="name" placeholder="YOUR NAME" autocomplete="off" value="{{ old('name') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="retro-field-group">
                                                <label class="retro-field-label" for="contact-subject">SUBJECT_LINE</label>
                                                <input id="contact-subject" type="text" name="subject" placeholder="SUBJECT" autocomplete="off" value="{{ old('subject') }}">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="retro-field-group">
                                                <label class="retro-field-label" for="contact-email">RETURN_EMAIL <span class="req">*</span></label>
                                                <input id="contact-email" type="email" name="email" placeholder="YOUR EMAIL" autocomplete="off" value="{{ old('email') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="retro-field-group">
                                                <label class="retro-field-label" for="contact-message">PAYLOAD_MESSAGE <span class="req">*</span></label>
                                                <textarea id="contact-message" name="message" placeholder="WRITE YOUR MESSAGE..." required>{{ old('message') }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-3 pt-1">
                                            <button type="submit" class="btn-retro-beveled">[ SEND_MESSAGE.exe ]</button>
                                            <span class="retro-field-label">STATUS: STANDBY</span>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Retro Win95 Taskbar -->
        <div class="retro-taskbar">
            <div class="retro-taskbar-left">
                <a href="#home" class="retro-start-btn link-page" title="Return to Desktop" style="text-decoration: none;">
                    <svg class="retro-start-flag" viewBox="0 0 16 16" width="16" height="16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="1" y="2" width="6" height="5" fill="#ef4444"/>
                        <rect x="8" y="1" width="6" height="5" fill="#22c55e"/>
                        <rect x="2" y="8" width="6" height="5" fill="#3b82f6"/>
                        <rect x="9" y="7" width="6" height="5" fill="#eab308"/>
                    </svg>
                    <span>Desktop</span>
                </a>
                <button type="button" class="retro-task-btn is-active" id="contact-taskbar-btn">
                    <span>[✉ Contact.lnk]</span>
                </button>
                <a href="#about" class="retro-task-btn link-page d-none d-md-inline-flex">
                    <span>[📄 About_Me.txt]</span>
                </a>
                <a href="#work" class="retro-task-btn link-page d-none d-md-inline-flex">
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
                <span class="location-badge">UPLINK_OK</span>
                <span class="systray-clock js-systray-clock">16:39</span>
                <span class="systray-date js-systray-date d-none d-md-inline">10/11/2026</span>
            </div>
        </div>
    </div>

    <div class="section blog-section" id="blog">
        <!-- Top Status Bar -->
        <div class="retro-top-bar">
            <div class="system-status">
                <span class="retro-dot-pulse"></span>
                <span>BLOG_FEED // Blog_Logs.log // status: synced</span>
            </div>
            <div class="system-commits d-none d-sm-block">
                entries: {{ $posts->count() }} // latest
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
            <div class="retro-window retro-blog-window" id="home-blog-window">
                <div class="retro-window-titlebar">
                    <div class="retro-window-title">
                        <span>&gt;_ BLOG_FEED.log</span>
                    </div>
                    <div class="retro-window-controls">
                        <button type="button" class="retro-win-btn" id="home-blog-win-min" aria-label="Minimize">_</button>
                        <button type="button" class="retro-win-btn" id="home-blog-win-max" aria-label="Maximize">□</button>
                        <button type="button" class="retro-win-btn" id="home-blog-win-close" aria-label="Close">✕</button>
                    </div>
                </div>

                <div class="retro-window-body retro-blog-body">
                    <span class="retro-corner-cross tl">+</span>
                    <span class="retro-corner-cross tr">+</span>
                    <span class="retro-corner-cross bl">+</span>
                    <span class="retro-corner-cross br">+</span>

                    <div class="retro-meta-row">
                        <div class="status-badge">
                            <span class="status-dot"></span>
                            <span>[ FEED: /var/log/articles // {{ $posts->count() }} RECENT ]</span>
                        </div>
                        <div class="role-label">
                            STREAM // PUBLISHED
                        </div>
                    </div>

                    <div class="retro-cmd-line">C:\USER&gt; tail -n 3 /var/log/blog.log</div>
                    <h2 class="retro-blog-heading">Latest <span>Posts.</span></h2>

                    <div class="row g-3">
                        @forelse($posts as $index => $post)
                            @include('partials.retro-blog-card', ['post' => $post, 'index' => $index, 'startNumber' => 1])
                        @empty
                            <div class="col-12">
                                <p class="retro-empty-msg mb-0">[WARN] No blog posts published yet.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4 d-flex flex-wrap gap-3">
                        <a href="{{ route('blogs') }}" class="btn-retro-beveled">[ VIEW_ALL_POSTS.dir ]</a>
                        <a href="#contact" class="btn-retro-outline link-page">[ SUBSCRIBE / CONTACT ]</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Retro Win95 Taskbar -->
        <div class="retro-taskbar">
            <div class="retro-taskbar-left">
                <a href="#home" class="retro-start-btn link-page" title="Return to Desktop" style="text-decoration: none;">
                    <svg class="retro-start-flag" viewBox="0 0 16 16" width="16" height="16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="1" y="2" width="6" height="5" fill="#ef4444"/>
                        <rect x="8" y="1" width="6" height="5" fill="#22c55e"/>
                        <rect x="2" y="8" width="6" height="5" fill="#3b82f6"/>
                        <rect x="9" y="7" width="6" height="5" fill="#eab308"/>
                    </svg>
                    <span>Desktop</span>
                </a>
                <button type="button" class="retro-task-btn is-active" id="home-blog-taskbar-btn">
                    <span>[📝 Blog_Feed.log]</span>
                </button>
                <a href="#work" class="retro-task-btn link-page d-none d-md-inline-flex">
                    <span>[🗔 Portfolio.exe]</span>
                </a>
                <a href="#about" class="retro-task-btn link-page d-none d-md-inline-flex">
                    <span>[📄 About_Me.txt]</span>
                </a>
            </div>
            <div class="retro-systray">
                <div class="net-bars" title="Connection: Optimal">
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                    <span class="net-bar"></span>
                </div>
                <span class="location-badge">FEED_SYNC</span>
                <span class="systray-clock js-systray-clock">16:39</span>
                <span class="systray-date js-systray-date d-none d-md-inline">10/11/2026</span>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('assets/js/jquery-3.6.0.js') }}"></script>
<script src="{{ asset('assets/js/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/js/masonry.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/js/classie.js') }}"></script>
<script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('assets/js/custom.js') }}"></script>
<script>
    var masonryGrid = document.querySelector('.grid');
    if (masonryGrid && $(window).width() > 767 && typeof Masonry !== 'undefined') {
        imagesLoaded(masonryGrid, function () {
            new Masonry(masonryGrid, {
                itemSelector: '.grid__item',
                isFitWidth: true
            });
        });
    }
</script>
<script>
    (function () {
        var target = window.location.hash;
        @if(isset($initialSection) && $initialSection)
            if (!target) target = '#{{ $initialSection }}';
        @endif
        if (target && target !== '#home' && document.querySelector(target)) {
            var pages = [...document.querySelectorAll('#main-navigation .link-page')].map(function (a) {
                return a.getAttribute('href');
            });
            pages.forEach(function (selector) {
                var el = document.querySelector(selector);
                if (el) el.style.display = 'none';
            });
            document.querySelector(target).style.display = 'block';
            var wrapper = document.getElementById('wrapper');
            if (wrapper) wrapper.style.overflow = 'auto';
            document.querySelectorAll('#main-navigation li a').forEach(function (a) {
                a.classList.toggle('active', a.getAttribute('href') === target);
            });
            var workGrid = document.querySelector('.grid');
            if (target === '#work' && workGrid && typeof Masonry !== 'undefined' && window.innerWidth > 767) {
                imagesLoaded(workGrid, function () {
                    new Masonry(workGrid, {
                        itemSelector: '.grid__item',
                        isFitWidth: true
                    });
                });
            }
        }
    })();
</script>
<script>
    (function () {
        var form = document.querySelector('form.formcontact');
        if (!form) return;

        var successEl = document.getElementById('contact-success');
        var errorsEl = document.getElementById('contact-errors');
        var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        function hide(el) {
            if (!el) return;
            el.classList.add('d-none');
            el.textContent = '';
            el.innerHTML = '';
        }

        function showSuccess(message) {
            hide(errorsEl);
            if (!successEl) return;
            successEl.textContent = message || 'Message sent successfully.';
            successEl.classList.remove('d-none');
        }

        function showErrors(errors) {
            hide(successEl);
            if (!errorsEl) return;
            var html = '<ul class="mb-0">';
            errors.forEach(function (e) {
                html += '<li>' + String(e).replaceAll('<', '&lt;').replaceAll('>', '&gt;') + '</li>';
            });
            html += '</ul>';
            errorsEl.innerHTML = html;
            errorsEl.classList.remove('d-none');
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            hide(successEl);
            hide(errorsEl);

            var fd = new FormData(form);
            fetch(form.getAttribute('action'), {
                method: 'POST',
                body: fd,
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf || ''
                }
            }).then(function (res) {
                return res.json().then(function (data) {
                    return { ok: res.ok, status: res.status, data: data };
                }).catch(function () {
                    return { ok: res.ok, status: res.status, data: null };
                });
            }).then(function (result) {
                if (result.ok) {
                    showSuccess(result.data && result.data.message ? result.data.message : 'Message sent successfully.');
                    form.reset();
                    return;
                }

                if (result.status === 422 && result.data && result.data.errors) {
                    var flat = Object.values(result.data.errors).flat();
                    showErrors(flat.length ? flat : ['Validation failed.']);
                    return;
                }

                showErrors(['Something went wrong. Please try again.']);
            }).catch(function () {
                showErrors(['Something went wrong. Please try again.']);
            });
        });
    })();
</script>
<script>
    (function () {
        // Retro System Tray Clock & Date
        function updateSystrayClock() {
            var now = new Date();
            var hours = String(now.getHours()).padStart(2, '0');
            var minutes = String(now.getMinutes()).padStart(2, '0');
            var timeStr = hours + ':' + minutes;
            document.querySelectorAll('.js-systray-clock').forEach(function (el) {
                el.textContent = timeStr;
            });

            var day = String(now.getDate()).padStart(2, '0');
            var month = String(now.getMonth() + 1).padStart(2, '0');
            var year = now.getFullYear();
            var dateStr = day + '/' + month + '/' + year;
            document.querySelectorAll('.js-systray-date').forEach(function (el) {
                el.textContent = dateStr;
            });
        }
        updateSystrayClock();
        setInterval(updateSystrayClock, 1000);

        // Fluctuate Latency Ping (11ms - 15ms)
        var latencyEl = document.getElementById('retro-latency');
        if (latencyEl) {
            setInterval(function () {
                var ms = Math.floor(Math.random() * 5) + 11;
                latencyEl.textContent = ms + 'ms';
            }, 3500);
        }

        // Boot Sequence & Window Controllers
        var bootWin = document.getElementById('boot-window');
        var win = document.getElementById('welcome-window');
        var taskbarBootBtn = document.getElementById('taskbar-boot-btn');
        var taskbarWinBtn = document.getElementById('taskbar-window-btn');
        var bootProgressAscii = document.getElementById('boot-progress-ascii');
        var bootProgressNum = document.getElementById('boot-progress-num');
        var bootStatusText = document.getElementById('boot-status-text');
        var bootPromptMsg = document.getElementById('boot-prompt-msg');
        var bootSkipBtn = document.getElementById('boot-skip-btn');
        var toast = document.getElementById('retro-toast');
        var toastMsg = document.getElementById('retro-toast-msg');

        var bootLines = [
            document.getElementById('boot-line-1'),
            document.getElementById('boot-line-2'),
            document.getElementById('boot-line-3'),
            document.getElementById('boot-line-4')
        ];

        var bootFinished = false;

        function renderAsciiProgress(filled, empty) {
            var str = '[' + '█'.repeat(filled) + '░'.repeat(empty) + ']';
            if (bootProgressAscii) bootProgressAscii.textContent = str;
        }

        function completeBootSequence() {
            if (bootFinished) return;
            bootFinished = true;

            // Make sure all lines are visible
            bootLines.forEach(function (line) {
                if (line) line.classList.add('is-visible');
            });

            renderAsciiProgress(17, 0);
            if (bootProgressNum) bootProgressNum.textContent = '100%';
            if (bootStatusText) {
                bootStatusText.textContent = 'ONLINE';
                bootStatusText.style.color = '#22c55e';
            }
            if (bootPromptMsg) bootPromptMsg.textContent = 'Boot sequence complete. Launching WELCOME_DESK.exe...';

            setTimeout(function () {
                if (bootWin) {
                    bootWin.classList.add('is-dismissed');
                }
                if (taskbarBootBtn) {
                    taskbarBootBtn.classList.remove('is-active');
                }

                // Reveal Welcome Desk Window smoothly
                if (win) {
                    win.style.opacity = '1';
                    win.style.pointerEvents = 'auto';
                    win.classList.remove('is-minimized');
                }
                if (taskbarWinBtn) {
                    taskbarWinBtn.classList.add('is-active');
                    var span = taskbarWinBtn.querySelector('span');
                    if (span) span.textContent = '[🗔 WELCOME_DESK.exe]';
                }
            }, 600);
        }

        // Sequential line reveals
        bootLines.forEach(function (line, idx) {
            setTimeout(function () {
                if (!bootFinished && line) {
                    line.classList.add('is-visible');
                }
            }, 250 + (idx * 300));
        });

        // Progress bar steps: 0% -> 24% -> 52% -> 74% -> 92% -> 100%
        var progressStages = [
            { pct: 24, filled: 4, empty: 13, ms: 300 },
            { pct: 52, filled: 9, empty: 8, ms: 650 },
            { pct: 74, filled: 13, empty: 4, ms: 1050 },
            { pct: 92, filled: 16, empty: 1, ms: 1450 },
            { pct: 100, filled: 17, empty: 0, ms: 1850 }
        ];

        progressStages.forEach(function (stage) {
            setTimeout(function () {
                if (!bootFinished) {
                    renderAsciiProgress(stage.filled, stage.empty);
                    if (bootProgressNum) bootProgressNum.textContent = stage.pct + '%';
                }
            }, stage.ms);
        });

        setTimeout(function () {
            completeBootSequence();
        }, 2200);

        // Click or ESC to skip boot
        if (bootSkipBtn) {
            bootSkipBtn.addEventListener('click', completeBootSequence);
        }
        if (bootWin) {
            bootWin.addEventListener('click', function (e) {
                if (!bootFinished && !e.target.closest('.retro-win-btn')) {
                    completeBootSequence();
                }
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !bootFinished) {
                completeBootSequence();
            }
        });

        // Taskbar Boot Button (to toggle/re-inspect boot sequence)
        if (taskbarBootBtn && bootWin) {
            taskbarBootBtn.addEventListener('click', function (e) {
                e.preventDefault();
                if (bootWin.classList.contains('is-dismissed') || bootWin.classList.contains('is-minimized')) {
                    bootWin.classList.remove('is-dismissed', 'is-minimized');
                    taskbarBootBtn.classList.add('is-active');
                } else {
                    bootWin.classList.add('is-minimized');
                    taskbarBootBtn.classList.remove('is-active');
                }
            });
        }

        // Boot Window Controls
        var bootMin = document.getElementById('boot-btn-minimize');
        var bootMax = document.getElementById('boot-btn-maximize');
        var bootClose = document.getElementById('boot-btn-close');

        if (bootMin && bootWin && taskbarBootBtn) {
            bootMin.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                bootWin.classList.add('is-minimized');
                taskbarBootBtn.classList.remove('is-active');
            });
        }
        if (bootMax && bootWin) {
            bootMax.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                bootWin.classList.toggle('is-maximized');
                bootMax.textContent = bootWin.classList.contains('is-maximized') ? '❐' : '□';
            });
        }
        if (bootClose && bootWin && taskbarBootBtn) {
            bootClose.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                bootWin.classList.add('is-dismissed');
                taskbarBootBtn.classList.remove('is-active');
                completeBootSequence();
            });
        }

        function showRetroToast(msg) {
            if (!toast || !toastMsg) return;
            toastMsg.textContent = msg;
            toast.classList.add('is-visible');
            setTimeout(function () {
                toast.classList.remove('is-visible');
            }, 2600);
        }

        // Welcome Window Controls
        var minBtn = document.getElementById('win-btn-minimize');
        var maxBtn = document.getElementById('win-btn-maximize');
        var closeBtn = document.getElementById('win-btn-close');

        if (minBtn && win && taskbarWinBtn) {
            minBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                win.classList.add('is-minimized');
                taskbarWinBtn.classList.remove('is-active');
            });
        }

        if (maxBtn && win) {
            maxBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                win.classList.toggle('is-maximized');
                maxBtn.textContent = win.classList.contains('is-maximized') ? '❐' : '□';
            });
        }

        if (closeBtn && win && taskbarWinBtn) {
            closeBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                win.classList.add('is-minimized');
                taskbarWinBtn.classList.remove('is-active');
                var span = taskbarWinBtn.querySelector('span');
                if (span) span.textContent = '[ 🗔 Reopen WELCOME_DESK ]';
                showRetroToast('SYSTEM: WELCOME_DESK.exe closed. Click taskbar to restore.');
            });
        }

        if (taskbarWinBtn && win) {
            taskbarWinBtn.addEventListener('click', function (e) {
                e.preventDefault();
                if (win.classList.contains('is-minimized')) {
                    win.classList.remove('is-minimized');
                    win.style.opacity = '1';
                    win.style.pointerEvents = 'auto';
                    taskbarWinBtn.classList.add('is-active');
                    var span = taskbarWinBtn.querySelector('span');
                    if (span) span.textContent = '[🗔 WELCOME_DESK.exe]';
                } else {
                    win.classList.add('is-minimized');
                    taskbarWinBtn.classList.remove('is-active');
                }
            });
        }

        // Start Menu Pop-up Toggle
        var startBtn = document.getElementById('retro-start-button');
        var startMenu = document.getElementById('retro-start-menu');

        if (startBtn && startMenu) {
            startBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                startMenu.classList.toggle('is-open');
                startBtn.classList.toggle('is-active');
            });

            document.addEventListener('click', function (e) {
                if (!startMenu.contains(e.target) && e.target !== startBtn) {
                    startMenu.classList.remove('is-open');
                    startBtn.classList.remove('is-active');
                }
            });

            startMenu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    startMenu.classList.remove('is-open');
                    startBtn.classList.remove('is-active');
                });
            });
        }

        // Trash Bin Easter Egg
        var trashIcon = document.getElementById('retro-trash-icon');
        if (trashIcon) {
            trashIcon.addEventListener('click', function () {
                showRetroToast('RECYCLE_BIN // 0 items // Memory is clean.');
            });
        }

        // Sub-section Retro Window Controls (About & Contact)
        function bindRetroSectionWindows(containerId, configs, maxSelector, closeBtnId, homeSelector) {
            var containerEl = document.getElementById(containerId);

            configs.forEach(function (cfg) {
                var winEl = document.getElementById(cfg.winId);
                var minEl = document.getElementById(cfg.minId);
                var maxEl = document.getElementById(cfg.maxId);
                var tabEl = document.getElementById(cfg.tabId);
                if (!winEl) return;

                if (minEl) {
                    minEl.addEventListener('click', function (e) {
                        e.preventDefault();
                        var collapsed = winEl.classList.toggle('is-collapsed');
                        if (tabEl) tabEl.classList.toggle('is-active', !collapsed);
                    });
                }

                if (tabEl) {
                    tabEl.addEventListener('click', function (e) {
                        e.preventDefault();
                        if (winEl.classList.contains('is-collapsed')) {
                            winEl.classList.remove('is-collapsed');
                            tabEl.classList.add('is-active');
                        }
                        winEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                }

                if (maxEl && containerEl) {
                    maxEl.addEventListener('click', function (e) {
                        e.preventDefault();
                        var isWide = containerEl.classList.toggle('is-wide');
                        document.querySelectorAll(maxSelector).forEach(function (btn) {
                            btn.textContent = isWide ? '❐' : '□';
                        });
                    });
                }
            });

            var closeEl = closeBtnId ? document.getElementById(closeBtnId) : null;
            if (closeEl) {
                closeEl.addEventListener('click', function (e) {
                    e.preventDefault();
                    var homeTrigger = document.querySelector(homeSelector);
                    if (homeTrigger) homeTrigger.click();
                });
            }
        }

        bindRetroSectionWindows(
            'about-content',
            [
                { winId: 'about-bio-window', minId: 'about-bio-min', maxId: 'about-bio-max', tabId: 'about-taskbar-bio-btn' },
                { winId: 'about-skills-window', minId: 'about-skills-min', maxId: 'about-skills-max', tabId: 'about-taskbar-skills-btn' }
            ],
            '#about-bio-max, #about-skills-max',
            'about-bio-close',
            '#about .retro-start-btn'
        );

        bindRetroSectionWindows(
            'contact-content',
            [
                { winId: 'contact-window', minId: 'contact-win-min', maxId: 'contact-win-max', tabId: 'contact-taskbar-btn' }
            ],
            '#contact-win-max',
            'contact-win-close',
            '#contact .retro-start-btn'
        );

        bindRetroSectionWindows(
            'services-content',
            [
                { winId: 'services-window', minId: 'services-win-min', maxId: 'services-win-max', tabId: 'services-taskbar-btn' }
            ],
            '#services-win-max',
            'services-win-close',
            '#services .retro-start-btn'
        );

        bindRetroSectionWindows(
            'work-content',
            [
                { winId: 'work-window', minId: 'work-win-min', maxId: 'work-win-max', tabId: 'work-taskbar-btn' }
            ],
            '#work-win-max',
            'work-win-close',
            '#work .retro-start-btn'
        );

        bindRetroSectionWindows(
            'blog-content',
            [
                { winId: 'home-blog-window', minId: 'home-blog-win-min', maxId: 'home-blog-win-max', tabId: 'home-blog-taskbar-btn' }
            ],
            '#home-blog-win-max',
            'home-blog-win-close',
            '#blog .retro-start-btn'
        );
    })();
</script>
</body>
</html>
