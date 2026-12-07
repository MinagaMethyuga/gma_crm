<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GMA</title>
    <link rel="icon" href="/Global_Mobile_Association_Logo__1_-removebg-preview.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0,1&display=swap" rel="stylesheet">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden bg-[#f8fafd] text-[#1b1b18]">
    @include('components.page-transition')

    @include('components.public-header', ['active' => 'events'])

    <main class="pt-0 relative overflow-hidden bg-[#f8fafd]">

        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] rounded-full bg-[#006a6a]/8 blur-[120px] pointer-events-none animate-float-slow"></div>
        <div class="absolute top-[20%] right-[-10%] w-[600px] h-[600px] rounded-full bg-[#009090]/20 blur-[150px] pointer-events-none animate-float-slow-reverse"></div>
        <div class="absolute top-[50%] left-[20%] w-[450px] h-[450px] rounded-full bg-[#40e0d0]/15 blur-[130px] pointer-events-none animate-float-slow"></div>

        <!-- Hero Section -->
        <section id="hero-section" class="relative min-h-[550px] flex items-center overflow-hidden bg-mesh-glow pt-32 pb-24">
            <div class="absolute inset-0 z-0 bg-gradient-to-br from-[#001e40]/95 via-[#003c70]/85 to-[#006a6a]/80">
                <div class="absolute inset-0 bg-gradient-to-r from-[#001e40] via-[#003c70]/90 to-transparent"></div>
            </div>

            <div class="relative z-10 max-w-[1280px] mx-auto px-4 md:px-10 w-full text-center mt-12">
                <span class="text-[#40e0d0] font-semibold text-[13px] uppercase tracking-[0.2em] mb-4 inline-block relative after:content-[''] after:absolute after:bottom-[-8px] after:left-1/2 after:-translate-x-1/2 after:w-16 after:h-[2px] after:bg-[#40e0d0]">
                    Industry Events
                </span>
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-[4.5rem] font-black mt-6 mb-6 leading-tight text-transparent bg-clip-text bg-gradient-to-br from-white via-[#e0f2f1] to-[#40e0d0] drop-shadow-sm">
                    Events
                </h1>
                <p class="text-lg md:text-2xl text-white/80 max-w-4xl mx-auto leading-relaxed font-light">
                    The Events section provides a comprehensive calendar of conferences, trade shows, networking events, webinars, workshops, and educational programs relevant to the global secondary mobile ecosystem.
                </p>
            </div>

            <div class="absolute bottom-0 left-0 right-0 w-full overflow-hidden leading-[0] z-20">
                <svg viewBox="0 0 1440 92" preserveAspectRatio="none" class="w-full h-[57px] md:h-[92px] block">
                    <path d="M0,90 C360,0 1080,0 1440,90 L1440,92 L0,92 Z" fill="#f0fdfa"/>
                </svg>
            </div>
        </section>

        <!-- Content Section -->
        <section class="py-24 bg-gradient-to-b from-[#f0fdfa] to-[#eff6ff] text-[#1b1b18] relative pb-[120px] -mt-[2px]">
            <div class="absolute inset-0 bg-[#006a6a]/3 opacity-20 pointer-events-none"></div>

            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 md:px-10 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    
                    <!-- Left Column: Info Cards (7 Columns) -->
                    <div class="lg:col-span-7 stagger-children space-y-8">
                        <div class="animate-on-scroll bg-white border border-[#006a6a]/10 p-8 sm:p-10 md:p-12 rounded-3xl shadow-xl hover:-translate-y-1 hover:border-[#006a6a]/30 transition-all duration-500">
                            <p class="text-base sm:text-lg md:text-xl text-[#555] leading-relaxed font-light">
                                Our goal is to help members stay informed about opportunities to learn, connect, and grow&mdash;regardless of the event organizer. We encourage members to explore the events that best align with their business objectives and to let us know about additional industry events that should be included, helping us maintain a valuable and comprehensive resource for the entire community.
                            </p>
                        </div>

                        <div class="animate-on-scroll bg-white border border-[#006a6a]/15 p-8 sm:p-10 md:p-12 rounded-3xl shadow-xl hover:-translate-y-1 hover:border-[#006a6a]/40 hover:shadow-[0_15px_40px_rgba(0,106,106,0.08)] transition-all duration-500">
                            <div class="flex items-start gap-5">
                                <span class="material-symbols-outlined text-[#006a6a] text-4xl mt-1 shrink-0">event_upcoming</span>
                                <div>
                                    <p class="text-base sm:text-lg md:text-xl text-[#555] leading-relaxed font-light">
                                        Know of an event that should be listed? We welcome submissions from across the industry and encourage members to share conferences, trade shows, webinars, and networking events that may benefit the global secondary mobile community.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column: Presentation Showcase (5 Columns) -->
                    <div class="lg:col-span-5 animate-on-scroll animate-fade-in-right">
                        <div class="bg-white border border-[#006a6a]/10 p-6 rounded-[2.5rem] shadow-2xl flex flex-col justify-between">
                            <div class="relative rounded-[2rem] overflow-hidden shadow-md mb-6 aspect-[4/3] lg:aspect-[3/4]">
                                <img loading="lazy" decoding="async" src="/PublicEvents.jpg" alt="Industry Conferences &amp; Workshops" class="w-full h-full object-cover object-center transform hover:scale-103 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 right-6">
                                    <p class="text-[#40e0d0] text-xs font-bold uppercase tracking-widest mb-1">Public Events</p>
                                    <h4 class="text-white font-bold text-lg leading-tight">Secondary Mobile Conferences</h4>
                                </div>
                            </div>
                            <p class="text-[#001e40] font-semibold text-center text-sm mb-1">Global Trade Opportunities</p>
                            <p class="text-[#666] italic text-xs sm:text-sm leading-relaxed text-center font-light">
                                "Connect with key stakeholders, industry pioneers, and global opportunities throughout the year."
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="absolute bottom-0 left-0 right-0 w-full overflow-hidden leading-[0] z-20">
                <svg viewBox="0 0 1440 92" preserveAspectRatio="none" class="w-full h-[57px] md:h-[92px] block">
                    <path d="M0,0 C360,90 1080,90 1440,0 L1440,92 L0,92 Z" fill="#f0fdfa"/>
                </svg>
            </div>
        </section>

        <!-- Upcoming Events Roadmap 2026 -->
        <section class="py-24 bg-[#f0fdfa] relative overflow-hidden -mt-[2px]">
            <style>
                .roadmap-card {
                    width: 100%;
                    flex-shrink: 0;
                }
                .roadmap-card > div {
                    aspect-ratio: 4 / 5 !important;
                }
                @media (min-width: 640px) {
                    .roadmap-card {
                        width: calc(50% - 12px) !important;
                    }
                }
                @media (min-width: 1024px) {
                    .roadmap-card {
                        width: calc(33.333% - 16px) !important;
                    }
                }
                .roadmap-card-inner {
                    position: relative;
                    overflow: hidden;
                    border: 1px solid rgba(255, 255, 255, 0.08);
                    transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
                }
                .roadmap-card-inner::after {
                    content: '';
                    position: absolute;
                    top: -50%;
                    left: -100%;
                    width: 50%;
                    height: 200%;
                    background: linear-gradient(
                        to right,
                        rgba(255, 255, 255, 0) 0%,
                        rgba(255, 255, 255, 0.22) 50%,
                        rgba(255, 255, 255, 0) 100%
                    );
                    transform: rotate(30deg);
                    transition: none;
                    pointer-events: none;
                    opacity: 0;
                    z-index: 10;
                }
                .roadmap-card-inner:hover::after {
                    transition: left 850ms cubic-bezier(0.23, 1, 0.32, 1);
                    left: 150%;
                    opacity: 1;
                }
                .roadmap-card-inner:hover {
                    transform: translateY(-8px);
                    box-shadow: 0 22px 45px -10px rgba(0, 106, 106, 0.25);
                    border-color: rgba(64, 224, 208, 0.35);
                }
            </style>
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 md:px-10 relative z-10">
                
                <!-- Heading -->
                <div class="text-center mb-16 animate-on-scroll">
                    <h2 class="text-4xl sm:text-5xl font-black text-[#001e40] tracking-tight mb-4">
                        Upcoming Events
                    </h2>
                    <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto font-light">
                        Explore upcoming GMA summits, workshops, and industry gatherings.
                    </p>
                </div>

                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="max-w-2xl mx-auto mb-10 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium flex flex-col gap-2 shadow-sm">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-emerald-600 text-[20px]">check_circle</span>
                            <span>{{ session('success') }}</span>
                        </div>
                        @if(session('unlocked_meeting_link'))
                            <div class="pl-7 pt-1 flex items-center gap-3 flex-wrap">
                                <span class="text-xs text-emerald-700 font-semibold">Your Virtual Meeting Link:</span>
                                <a href="{{ session('unlocked_meeting_link') }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-colors">
                                    Join Meeting
                                    <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
                @if(session('error'))
                    <div class="max-w-2xl mx-auto mb-10 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium flex items-center gap-2.5 shadow-sm">
                        <span class="material-symbols-outlined text-rose-600 text-[20px]">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Slider Container -->
                <div class="relative px-4 sm:px-0 animate-on-scroll">
                    @php
                        $viewerIsMember = auth()->check() && auth()->user()->hasActiveMembership();
                    @endphp
                    @if($publicEvents->isNotEmpty())
                    <div id="roadmap-slider" class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory no-scrollbar pb-8 stagger-children" style="scrollbar-width: none; -ms-overflow-style: none;">
                        @foreach ($publicEvents as $event)
                        @php
                            $dateLabel = $event->end_date && ! $event->start_date->isSameDay($event->end_date)
                                ? $event->start_date->format('M j') . ' - ' . $event->end_date->format('M j')
                                : $event->start_date->format('M j, Y');
                            $fullDateRange = $event->start_date->format('M d, Y \a\t g:i A')
                                . ($event->end_date ? ' – ' . $event->end_date->format('M d, Y \a\t g:i A') : '')
                                . ' UTC';
                            $locationLabel = $event->isVirtual()
                                ? 'Virtual Event'
                                : (collect([$event->hall_name, $event->address])->filter()->implode(', ') ?: 'Location TBA');
                            $checkoutUrl = ($event->is_paid && $event->price > 0)
                                ? route('events.public.checkout', $event)
                                : ($event->website_link ?: (auth()->check() ? route('member.events') : route('login')));
                            $viewerPrice = $viewerIsMember
                                ? $event->formattedPrice()
                                : ($event->public_price ? $event->formattedPublicPrice() : $event->formattedPrice());
                        @endphp
                        <!-- Event Card -->
                        <div class="roadmap-card snap-start cursor-pointer"
                             onclick="openPublicEventModal(this)"
                             data-title="{{ $event->title }}"
                             data-description="{{ $event->description ?? '' }}"
                             data-cover="{{ $event->cover_image ? route('events.cover', $event) : '' }}"
                             data-date="{{ $dateLabel }}"
                             data-full-date="{{ $fullDateRange }}"
                             data-format="{{ $event->format ?? 'physical' }}"
                             data-location="{{ $locationLabel }}"
                             data-is-paid="{{ $event->is_paid && $event->price > 0 ? '1' : '0' }}"
                             data-member-price="{{ $event->formattedPrice() }}"
                             data-visitor-price="{{ $event->public_price ? $event->formattedPublicPrice() : $event->formattedPrice() }}"
                             data-viewer-price="{{ $viewerPrice }}"
                             data-checkout-url="{{ $checkoutUrl }}"
                             data-free-register-url="{{ route('events.public.register', $event) }}"
                             data-website-link="{{ $event->website_link ?? '' }}">
                            <div class="roadmap-card-inner relative group overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1"
                                 style="border-radius: 20px; background: #ffffff; border: 1px solid #e2e8f0; box-shadow: 0 12px 32px -12px rgba(0, 30, 64, 0.12);">
                                <!-- Clean Uncropped Banner Image (zero cropping, zero zooming) -->
                                <div class="w-full overflow-hidden flex items-center justify-center shrink-0"
                                     style="aspect-ratio: 16 / 9; background: #ffffff; border-bottom: 1px solid #f1f5f9;">
                                    @if($event->cover_image)
                                        <img loading="lazy" decoding="async" src="{{ route('events.cover', $event) }}" alt="{{ $event->title }}" loading="lazy" class="w-full h-full object-contain">
                                    @else
                                        <div class="w-full h-full bg-slate-100 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-slate-400 text-[52px]">event</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Card Content Cleanly Below Image -->
                                <div class="p-6 flex flex-col flex-1" style="background: #ffffff;">
                                    <!-- Date & Format Badges -->
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span style="color: #006a6a; background: #f0fdfa; border: 1px solid #ccfbf1;" class="inline-flex items-center rounded-full px-3 py-1 font-bold text-[11px] uppercase tracking-wider">
                                            {{ $dateLabel }}
                                        </span>
                                        <span style="color: #475569; background: #f1f5f9; border: 1px solid #e2e8f0;" class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider">
                                            {{ $event->isVirtual() ? 'Virtual' : 'Physical' }}
                                        </span>
                                    </div>

                                    <h3 class="text-lg sm:text-xl font-bold mb-1.5 tracking-tight line-clamp-1" style="color: #001e40;">
                                        {{ $event->title }}
                                    </h3>
                                    <div class="flex items-center gap-1.5 mb-3 text-xs font-medium" style="color: #64748b;">
                                        <span class="material-symbols-outlined text-sm shrink-0" style="color: #006a6a;">{{ $event->isVirtual() ? 'videocam' : 'location_on' }}</span>
                                        <span class="line-clamp-1">{{ $locationLabel }}</span>
                                    </div>
                                    @if($event->description)
                                        <p class="text-xs line-clamp-2 mb-4 leading-relaxed" style="color: #475569;">
                                            {{ $event->description }}
                                        </p>
                                    @endif

                                    <!-- Pricing Summary -->
                                    <div class="flex flex-wrap items-center gap-2 mb-4 mt-auto">
                                        @if($event->is_paid && $event->price > 0)
                                            <span style="color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0;" class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold">
                                                Members {{ $event->formattedPrice() }}
                                            </span>
                                            @if($event->public_price)
                                                <span style="color: #b45309; background: #fffbeb; border: 1px solid #fde68a;" class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold">
                                                    Visitors {{ $event->formattedPublicPrice() }}
                                                </span>
                                            @endif
                                        @else
                                            <span style="color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0;" class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold">
                                                Free Event
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <!-- Action Button Area -->
                                    <div class="flex items-center justify-between pt-3.5" style="border-top: 1px solid #f1f5f9;">
                                        <span class="inline-flex items-center gap-1 font-bold text-xs uppercase tracking-wider" style="color: #006a6a;">
                                            View Details &amp; Reserve
                                            <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform duration-300">chevron_right</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Navigation Controls (shown only when events overflow) -->
                    <div id="slider-controls" class="hidden justify-center gap-4 mt-8">
                        <button id="slider-prev" class="w-12 h-12 rounded-full border border-slate-300 hover:border-[#006a6a] hover:bg-[#006a6a]/5 transition-all duration-300 flex items-center justify-center text-slate-700 hover:text-[#006a6a] cursor-pointer" aria-label="Previous event">
                            <span class="material-symbols-outlined">arrow_back</span>
                        </button>
                        <button id="slider-next" class="w-12 h-12 rounded-full border border-slate-300 hover:border-[#006a6a] hover:bg-[#006a6a]/5 transition-all duration-300 flex items-center justify-center text-slate-700 hover:text-[#006a6a] cursor-pointer" aria-label="Next event">
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                    <script>
                        (function () {
                            function updateSliderControls() {
                                const slider = document.getElementById('roadmap-slider');
                                const controls = document.getElementById('slider-controls');
                                if (!slider || !controls) return;
                                const canScroll = slider.scrollWidth > slider.clientWidth + 4;
                                controls.classList.toggle('hidden', !canScroll);
                                controls.classList.toggle('flex', canScroll);
                            }
                            window.addEventListener('load', updateSliderControls);
                            window.addEventListener('resize', updateSliderControls);
                            updateSliderControls();
                        })();
                    </script>
                    @else
                    <div class="text-center py-16 bg-white/70 border border-slate-200/70 rounded-3xl max-w-xl mx-auto px-6">
                        <span class="material-symbols-outlined text-4xl text-slate-400 mb-3 block">event_upcoming</span>
                        <h3 class="text-lg font-bold text-slate-800 mb-1">No Public Events Scheduled Yet</h3>
                        <p class="text-sm text-slate-500">Check back soon for upcoming GMA summits and public events.</p>
                    </div>
                    @endif
                </div>

                <!-- Centered Zoom-In Public Event Modal -->
                <div id="publicEventModal" style="z-index: 99999;" class="fixed inset-0 hidden bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300 overscroll-contain" onclick="if (event.target === this) closePublicEventModal()">
                    <div id="publicEventModalCard" class="bg-white w-full max-w-2xl rounded-3xl overflow-hidden shadow-2xl transform scale-95 opacity-0 transition-all duration-300 flex flex-col max-h-[90vh]">
                        <!-- Clean Uncropped Banner -->
                        <div class="relative w-full aspect-[16/9] max-h-64 bg-slate-50 border-b border-slate-100 shrink-0 flex items-center justify-center overflow-hidden">
                            <img loading="lazy" decoding="async" id="pubModalCover" src="" alt="Event Cover" class="hidden w-full h-full object-contain">
                            <div id="pubModalCoverFallback" class="hidden w-full h-full bg-slate-900 flex items-center justify-center">
                                <span class="material-symbols-outlined text-slate-600 text-[56px]">event</span>
                            </div>
                            <button type="button" onclick="closePublicEventModal()" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-slate-900/70 hover:bg-slate-900 text-white flex items-center justify-center cursor-pointer transition-colors shadow-sm">
                                <span class="material-symbols-outlined text-lg">close</span>
                            </button>
                        </div>

                        <!-- Scrollable Body -->
                        <div class="flex-1 overflow-y-auto p-6 space-y-6">
                            <!-- Title & Badges Cleanly Below Banner -->
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span id="pubModalDateBadge" style="background-color: #001e40; color: #40e0d0;" class="text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full"></span>
                                    <span id="pubModalFormatBadge" class="bg-slate-100 text-slate-700 text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full"></span>
                                </div>
                                <h3 id="pubModalTitle" class="text-2xl font-extrabold text-slate-900 leading-tight"></h3>
                            </div>
                            <!-- Date & Location -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="flex items-start gap-3 bg-slate-50 rounded-2xl p-3.5 border border-slate-100">
                                    <span class="material-symbols-outlined text-[#006a6a] mt-0.5 text-[20px]">calendar_today</span>
                                    <div>
                                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Date &amp; Time</div>
                                        <div id="pubModalFullDate" class="text-sm font-semibold text-slate-800 mt-0.5"></div>
                                    </div>
                                </div>
                                <div id="pubModalLocationWrap" class="flex items-start gap-3 bg-slate-50 rounded-2xl p-3.5 border border-slate-100">
                                    <span class="material-symbols-outlined text-[#006a6a] mt-0.5 text-[20px]">location_on</span>
                                    <div>
                                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Location</div>
                                        <div id="pubModalLocation" class="text-sm font-semibold text-slate-800 mt-0.5"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Full Description -->
                            <div id="pubModalDescWrap" class="hidden">
                                <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">About This Event</div>
                                <p id="pubModalDescription" class="text-sm text-slate-700 leading-relaxed whitespace-pre-line"></p>
                            </div>

                            <!-- Pricing Section -->
                            <div>
                                <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2.5">Ticket Pricing</div>
                                <div id="pubModalPaidPricing" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @if($viewerIsMember)
                                    <div class="rounded-2xl p-4 border border-[#006a6a] bg-teal-50/50">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-xs font-bold text-slate-600">GMA Members</span>
                                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#006a6a] text-white">Your Rate</span>
                                        </div>
                                        <div id="pubModalMemberPrice" class="text-2xl font-extrabold text-slate-900"></div>
                                    </div>
                                    @else
                                    <a href="{{ route('member.events') }}" class="block rounded-2xl p-4 border border-slate-200 bg-slate-50 hover:border-[#006a6a] hover:bg-teal-50/40 transition-all cursor-pointer group">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-xs font-bold text-slate-600 group-hover:text-[#006a6a] transition-colors">GMA Members</span>
                                            <span class="text-[10px] font-bold text-[#006a6a]">Sign in →</span>
                                        </div>
                                        <div id="pubModalMemberPrice" class="text-2xl font-extrabold text-slate-900"></div>
                                    </a>
                                    @endif
                                    <div class="rounded-2xl p-4 border {{ ! $viewerIsMember ? 'border-[#006a6a] bg-teal-50/50' : 'border-slate-200 bg-slate-50' }}">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-xs font-bold text-slate-600">General Visitors</span>
                                            @if(! $viewerIsMember)
                                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#006a6a] text-white">Your Rate</span>
                                            @endif
                                        </div>
                                        <div id="pubModalVisitorPrice" class="text-2xl font-extrabold text-slate-900"></div>
                                    </div>
                                </div>
                                <div id="pubModalFreePricing" class="hidden rounded-2xl p-4 border border-emerald-200 bg-emerald-50/70 flex items-center justify-between">
                                    <span class="text-sm font-bold text-emerald-800">Free Admission</span>
                                    <span class="text-xl font-extrabold text-emerald-700">$0.00</span>
                                </div>
                            </div>

                            <!-- Inline Free Event Registration Form (for public free events) -->
                            <form id="pubModalFreeForm" method="POST" action="#" class="hidden space-y-3 bg-slate-50 rounded-2xl p-4 border border-slate-200/80">
                                @csrf
                                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Register Your Seat</div>
                                @guest
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="pubFreeGuestName" class="block text-xs font-semibold text-slate-600 mb-1">Full Name</label>
                                        <input type="text" name="guest_name" id="pubFreeGuestName" required placeholder="Jane Doe"
                                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#006a6a]">
                                    </div>
                                    <div>
                                        <label for="pubFreeGuestEmail" class="block text-xs font-semibold text-slate-600 mb-1">Email Address</label>
                                        <input type="email" name="guest_email" id="pubFreeGuestEmail" required placeholder="jane@company.com"
                                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#006a6a]">
                                    </div>
                                </div>
                                @endguest
                                <p class="text-xs text-slate-500">Event details (and the meeting link for virtual events) will be sent to your email.</p>
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#006a6a] hover:bg-[#005555] text-white text-sm font-bold shadow-sm transition-all cursor-pointer">
                                    <span>Confirm Free Registration</span>
                                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                                </button>
                            </form>
                        </div>

                        <!-- Footer Actions -->
                        <div class="p-5 border-t border-slate-100 bg-slate-50/70 flex items-center justify-end gap-3 shrink-0">
                            <button type="button" onclick="closePublicEventModal()" class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:text-slate-800 cursor-pointer transition-colors">
                                Close
                            </button>
                            <a id="pubModalReserveBtn" href="#"
                               class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#006a6a] hover:bg-[#005555] text-white text-sm font-bold shadow-md shadow-teal-900/15 transition-all">
                                <span id="pubModalReserveText">Reserve a Seat</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>

                <script>
                    function openPublicEventModal(card) {
                        const title = card.getAttribute('data-title') || '';
                        const description = card.getAttribute('data-description') || '';
                        const cover = card.getAttribute('data-cover') || '';
                        const date = card.getAttribute('data-date') || '';
                        const fullDate = card.getAttribute('data-full-date') || '';
                        const format = card.getAttribute('data-format') || 'physical';
                        const location = card.getAttribute('data-location') || '';
                        const isPaid = card.getAttribute('data-is-paid') === '1';
                        const memberPrice = card.getAttribute('data-member-price') || 'Free';
                        const visitorPrice = card.getAttribute('data-visitor-price') || 'Free';
                        const viewerPrice = card.getAttribute('data-viewer-price') || 'Free';
                        const checkoutUrl = card.getAttribute('data-checkout-url') || '#';

                        document.getElementById('pubModalTitle').textContent = title;
                        document.getElementById('pubModalDateBadge').textContent = date;
                        document.getElementById('pubModalFormatBadge').textContent = format === 'virtual' ? 'Virtual Event' : 'Physical Event';
                        document.getElementById('pubModalFullDate').textContent = fullDate;

                        const coverImg = document.getElementById('pubModalCover');
                        const coverFallback = document.getElementById('pubModalCoverFallback');
                        if (cover) {
                            coverImg.src = cover;
                            coverImg.classList.remove('hidden');
                            coverFallback.classList.add('hidden');
                        } else {
                            coverImg.removeAttribute('src');
                            coverImg.classList.add('hidden');
                            coverFallback.classList.remove('hidden');
                        }

                        const locWrap = document.getElementById('pubModalLocationWrap');
                        if (format === 'virtual') {
                            locWrap.classList.add('hidden');
                        } else {
                            locWrap.classList.remove('hidden');
                            document.getElementById('pubModalLocation').textContent = location;
                        }

                        const descWrap = document.getElementById('pubModalDescWrap');
                        if (description.trim() !== '') {
                            descWrap.classList.remove('hidden');
                            document.getElementById('pubModalDescription').textContent = description;
                        } else {
                            descWrap.classList.add('hidden');
                        }

                        const paidBox = document.getElementById('pubModalPaidPricing');
                        const freeBox = document.getElementById('pubModalFreePricing');
                        const freeForm = document.getElementById('pubModalFreeForm');
                        const reserveBtn = document.getElementById('pubModalReserveBtn');
                        const reserveText = document.getElementById('pubModalReserveText');
                        const freeRegisterUrl = card.getAttribute('data-free-register-url') || '#';

                        if (isPaid) {
                            paidBox.classList.remove('hidden');
                            freeBox.classList.add('hidden');
                            freeForm.classList.add('hidden');
                            reserveBtn.classList.remove('hidden');
                            document.getElementById('pubModalMemberPrice').textContent = memberPrice;
                            document.getElementById('pubModalVisitorPrice').textContent = visitorPrice;
                            reserveText.textContent = `Pay ${viewerPrice} & Reserve Seat`;
                            reserveBtn.href = checkoutUrl;
                        } else {
                            paidBox.classList.add('hidden');
                            freeBox.classList.remove('hidden');
                            freeForm.action = freeRegisterUrl;
                            freeForm.classList.remove('hidden');
                            reserveBtn.classList.add('hidden');
                        }

                        const modal = document.getElementById('publicEventModal');
                        const modalCard = document.getElementById('publicEventModalCard');
                        if (modal.parentElement !== document.body) {
                            document.body.appendChild(modal);
                        }
                        modal.classList.remove('hidden');
                        document.documentElement.style.overflow = 'hidden';
                        document.body.style.overflow = 'hidden';
                        if (window.lenis && typeof window.lenis.stop === 'function') window.lenis.stop();
                        requestAnimationFrame(() => {
                            modalCard.classList.remove('scale-95', 'opacity-0');
                            modalCard.classList.add('scale-100', 'opacity-100');
                        });
                    }

                    function closePublicEventModal() {
                        const modal = document.getElementById('publicEventModal');
                        const modalCard = document.getElementById('publicEventModalCard');
                        modalCard.classList.add('scale-95', 'opacity-0');
                        modalCard.classList.remove('scale-100', 'opacity-100');
                        setTimeout(() => {
                            modal.classList.add('hidden');
                            document.documentElement.style.overflow = '';
                            document.body.style.overflow = '';
                            if (window.lenis && typeof window.lenis.start === 'function') window.lenis.start();
                        }, 250);
                    }

                    document.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape') {
                            const modal = document.getElementById('publicEventModal');
                            if (modal && !modal.classList.contains('hidden')) {
                                closePublicEventModal();
                            }
                        }
                    });
                </script>

            </div>

            <!-- Curved transition bottom -->
            <div class="absolute bottom-0 left-0 right-0 w-full overflow-hidden leading-[0] z-20">
                <svg viewBox="0 0 1440 92" preserveAspectRatio="none" class="w-full h-[57px] md:h-[92px] block">
                    <path d="M0,0 C360,90 1080,90 1440,0 L1440,92 L0,92 Z" fill="#f0fdfa"/>
                </svg>
            </div>
        </section>

        <!-- Slider Script -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const slider = document.getElementById('roadmap-slider');
                const prevBtn = document.getElementById('slider-prev');
                const nextBtn = document.getElementById('slider-next');

                if (slider && prevBtn && nextBtn) {
                    const scrollAmount = () => {
                        const firstCard = slider.querySelector('.roadmap-card');
                        return firstCard ? firstCard.offsetWidth + 24 : 300;
                    };

                    let isScrolling = false;

                    function customSmoothScroll(element, target, duration) {
                        if (isScrolling) return; // Prevent concurrent scrolls to ensure smoothness
                        isScrolling = true;

                        const start = element.scrollLeft;
                        const change = target - start;
                        const startTime = performance.now();

                        function animate(currentTime) {
                            const elapsed = currentTime - startTime;
                            const progress = Math.min(elapsed / duration, 1);
                            
                            // Cubic Ease-Out curve for liquid fluid animation feel
                            const ease = 1 - Math.pow(1 - progress, 3.5);
                            
                            element.scrollLeft = start + change * ease;

                            if (progress < 1) {
                                requestAnimationFrame(animate);
                            } else {
                                isScrolling = false;
                            }
                        }

                        requestAnimationFrame(animate);
                    }

                    prevBtn.addEventListener('click', function() {
                        const targetScroll = slider.scrollLeft - scrollAmount();
                        customSmoothScroll(slider, targetScroll, 650);
                    });

                    nextBtn.addEventListener('click', function() {
                        const targetScroll = slider.scrollLeft + scrollAmount();
                        customSmoothScroll(slider, targetScroll, 650);
                    });
                }
            });
        </script>

        <!-- Submit an Event -->
        <section class="py-24 bg-gradient-to-br from-[#f0fdfa] to-[#eff6ff] relative overflow-hidden -mt-[2px]">
            <div class="absolute inset-0 bg-mesh-glow opacity-60 pointer-events-none"></div>

            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 md:px-10 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="animate-on-scroll">
                        <span class="text-[#006a6a] font-semibold text-[13px] uppercase tracking-[0.2em] mb-4 inline-block relative after:content-[''] after:absolute after:bottom-[-6px] after:left-0 after:w-16 after:h-[2px] after:bg-[#006a6a]">
                            Contribute
                        </span>
                        <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-[#001e40] mb-6 leading-tight">
                            Know an Event That Should Be Listed?
                        </h2>
                        <p class="text-lg md:text-xl text-[#555] mb-8 leading-relaxed font-light">
                            We welcome submissions from across the industry. Share conferences, trade shows, webinars, and networking events that may benefit the global secondary mobile community.
                        </p>
                        @guest
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="/register" class="bg-gradient-to-r from-[#001e40] to-[#009090] text-white font-bold text-xs uppercase tracking-widest px-8 py-4 rounded-full shadow-lg transition-all duration-300 hover:scale-103 hover:shadow-[0_20px_40px_-10px_rgba(0,106,106,0.4)] active:scale-98 text-center inline-block">
                                Become a Member
                            </a>
                        </div>
                        @endguest
                    </div>

                    <!-- Visual Card with Info Points -->
                    <div class="animate-on-scroll bg-white rounded-3xl shadow-[0_25px_50px_-12px_rgba(0,106,106,0.15)] border border-[#006a6a]/10 overflow-hidden lg:ml-8">
                        <div class="relative h-[220px] overflow-hidden">
                            <img loading="lazy" decoding="async" src="/EventsLastImage.jpg" alt="Industry Calendar Training" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-white via-white/20 to-transparent"></div>
                        </div>
                        <div class="p-8 sm:p-10 space-y-6">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-[#006a6a]/5 text-[#006a6a] flex items-center justify-center shrink-0 border border-[#006a6a]/10">
                                    <span class="material-symbols-outlined text-xl">calendar_month</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-[#001e40] text-base">Help Us Build the Industry Calendar</h4>
                                    <p class="text-sm text-[#666] mt-1">Our goal is to help members stay informed about opportunities to learn, connect, and grow regardless of the event organizer.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 border-t border-slate-100 pt-6">
                                <div class="w-10 h-10 rounded-xl bg-[#001e40]/5 text-[#001e40] flex items-center justify-center shrink-0 border border-[#001e40]/10">
                                    <span class="material-symbols-outlined text-xl">diversity_3</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-[#001e40] text-base">Encourage Member Participation</h4>
                                    <p class="text-sm text-[#666] mt-1">Explore events that align with your business objectives and help us maintain a valuable resource for the entire community.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')

</body>
</html>

