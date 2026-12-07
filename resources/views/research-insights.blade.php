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
    <style>
        @media print {
            body * { display: none !important; visibility: hidden !important; }
            body::after {
                display: block !important; visibility: visible !important;
                content: 'This document is protected and cannot be printed.';
                font-size: 24px; text-align: center; margin-top: 40vh;
            }
        }
    </style>
</head>
<body class="overflow-x-hidden bg-[#f8fafd] text-[#1b1b18]">
    @include('components.page-transition')

    @include('components.public-header', ['active' => 'research-insights'])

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
                    Knowledge Hub
                </span>
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-[4.5rem] font-black mt-6 mb-6 leading-tight text-transparent bg-clip-text bg-gradient-to-br from-white via-[#e0f2f1] to-[#40e0d0] drop-shadow-sm">
                    Research & Insights
                </h1>
                <p class="text-lg md:text-2xl text-white/80 max-w-4xl mx-auto leading-relaxed font-light">
                    The Research & Insights section is designed to provide members with valuable knowledge and actionable intelligence to support better business decisions.
                </p>
            </div>

            <div class="absolute bottom-0 left-0 right-0 w-full overflow-hidden leading-[0] z-20">
                <svg viewBox="0 0 1440 92" preserveAspectRatio="none" class="w-full h-[57px] md:h-[92px] block">
                    <path d="M0,90 C360,0 1080,0 1440,90 L1440,92 L0,92 Z" fill="#003c70"/>
                </svg>
            </div>
        </section>

        <!-- Content Section -->
        <section class="py-24 bg-gradient-to-br from-[#003c70] via-[#005a8c] to-[#006a6a] text-white relative pb-[120px] -mt-[2px]">
            <div class="absolute inset-0 bg-mesh-glow opacity-40 pointer-events-none"></div>

            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 md:px-10 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    
                    <!-- Left Column: Original Info Cards (7 Columns) -->
                    <div class="lg:col-span-7 stagger-children space-y-8">
                        <div class="animate-on-scroll bg-white/10 backdrop-blur-sm border border-white/20 p-8 sm:p-10 md:p-12 rounded-3xl shadow-xl hover:bg-white/20 transition-all duration-500">
                            <p class="text-lg sm:text-xl text-white/95 leading-relaxed font-light">
                                Content may include original research, industry surveys, white papers, case studies, market reports, benchmarking studies, regulatory updates, economic analysis, technology trends, and expert commentary from leaders across the global secondary mobile ecosystem.
                            </p>
                        </div>

                        <div class="animate-on-scroll bg-white/10 backdrop-blur-md border border-[#40e0d0]/40 p-8 sm:p-10 md:p-12 rounded-3xl shadow-xl hover:shadow-[0_10px_30px_rgba(64,224,208,0.2)] hover:border-[#40e0d0] transition-all duration-500">
                            <div class="flex items-start gap-5">
                                <span class="material-symbols-outlined text-[#40e0d0] text-4xl mt-1 shrink-0">auto_stories</span>
                                <div>
                                    <p class="text-lg sm:text-xl text-white/95 leading-relaxed">
                                        As the Association grows, this library will continue to expand, becoming one of the industry's most comprehensive resources for business intelligence and professional development. Somewhat of a &ldquo;knowledge hub.&rdquo;
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column: Microscope Showcase (5 Columns) -->
                    <div class="lg:col-span-5 animate-on-scroll">
                        <div class="bg-white/10 backdrop-blur-sm border border-white/20 p-6 rounded-[2.5rem] shadow-2xl flex flex-col justify-between">
                            <div class="relative rounded-[2rem] overflow-hidden shadow-md mb-6 aspect-[4/3] lg:aspect-[3/4]">
                                <img loading="lazy" decoding="async" src="/Research.jpg" alt="Technical Research &amp; Investigation" class="w-full h-full object-cover object-center transform group-hover:scale-103 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 right-6">
                                    <p class="text-[#40e0d0] text-xs font-bold uppercase tracking-widest mb-1">Knowledge Hub</p>
                                    <h4 class="text-white font-bold text-lg leading-tight">Data-Driven Market Intelligence</h4>
                                </div>
                            </div>
                            <p class="text-white/95 font-semibold text-center text-sm mb-1">In-Depth Technical Insights</p>
                            <p class="text-white/70 italic text-xs sm:text-sm leading-relaxed text-center font-light">
                                "Empowering members with technical benchmarks, economic analyses, and compliance frameworks."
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

        <!-- Public Documents Library -->
        @if(isset($documents) && $documents->isNotEmpty())
        <section class="py-24 bg-gradient-to-br from-[#f0fdfa] to-[#e0f2f1] relative overflow-hidden -mt-[2px]">
            <div class="absolute inset-0 bg-mesh-glow opacity-50 pointer-events-none"></div>
            <div class="absolute top-[-20%] right-[-10%] w-[500px] h-[500px] rounded-full bg-[#006a6a]/5 blur-[120px] pointer-events-none animate-float-slow"></div>

            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 md:px-10 relative z-10">
                <div class="text-center mb-14 animate-on-scroll max-w-4xl mx-auto">
                    <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full bg-[#006a6a]/10 border border-[#006a6a]/20 text-[#006a6a] text-xs font-bold uppercase tracking-[0.2em] mb-8">
                        <span class="material-symbols-outlined text-sm">auto_stories</span> Public Library
                    </div>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-[#001e40] mt-4 mb-5 leading-[1.1] tracking-tight">
                        Featured <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#006a6a] to-[#009090]">Reports &amp; Resources</span>
                    </h2>
                    <p class="text-lg md:text-xl text-[#555] mb-2 leading-relaxed max-w-3xl mx-auto font-light">
                        Browse publicly available research, reports, and insights published by GMA.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($documents as $doc)
                        <a href="{{ route('research-insights.show', $doc) }}"
                            class="animate-on-scroll group bg-white rounded-2xl border border-slate-100 shadow-sm p-6 flex flex-col hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-50 to-red-100/80 flex items-center justify-center shadow-sm">
                                    <span class="material-symbols-outlined text-red-500 text-[28px] fill">picture_as_pdf</span>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-red-50 text-red-600">PDF</span>
                            </div>
                            <h3 class="font-bold text-[#001e40] text-base leading-snug mb-1.5 line-clamp-2 group-hover:text-[#006a6a] transition-colors">{{ $doc->title }}</h3>
                            <p class="text-xs text-slate-400 mb-4 truncate">{{ $doc->original_filename }}</p>
                            <div class="mt-auto flex items-center justify-between pt-4 border-t border-slate-50">
                                <span class="text-xs text-slate-400 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                                    {{ $doc->created_at->format('M d, Y') }}
                                </span>
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-[#006a6a] transition-all group-hover:gap-1.5">
                                    View <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- White Paper Viewer -->
        <section class="py-24 md:py-32 bg-gradient-to-br from-[#001e40] via-[#002d5a] to-[#003c70] relative overflow-hidden -mt-[2px]">
            <!-- Subtle academic pattern overlay -->
            <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle at 1px 1px, #ffffff 1px, transparent 0); background-size: 32px 32px;"></div>
            <div class="absolute top-[-15%] right-[-5%] w-[600px] h-[600px] rounded-full bg-[#006a6a]/20 blur-[150px] pointer-events-none"></div>
            <div class="absolute bottom-[-10%] left-[-5%] w-[500px] h-[500px] rounded-full bg-[#40e0d0]/10 blur-[120px] pointer-events-none"></div>

            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 md:px-10 relative z-10">
                <!-- Header -->
                <div class="text-center mb-14 animate-on-scroll max-w-4xl mx-auto">
                    <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full bg-white/10 border border-white/15 text-[#40e0d0] text-xs font-bold uppercase tracking-[0.2em] mb-8 backdrop-blur-sm">
                        <span class="w-2 h-2 rounded-full bg-[#40e0d0] animate-pulse"></span>
                        White Paper
                    </div>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-white mt-4 mb-5 leading-[1.1] tracking-tight">
                        GMA State of the Global<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#40e0d0] to-[#80f0e0]">Secondary Mobile Ecosystem</span>
                    </h2>
                    <p class="text-white/60 text-base sm:text-lg max-w-3xl mx-auto font-light leading-relaxed">
                        Comprehensive analysis of market trends, growth metrics, and strategic insights shaping the global secondary mobile industry. Scroll through to explore the full report.
                    </p>
                </div>

                <!-- Viewer Card -->
                <div class="animate-on-scroll relative select-none" oncontextmenu="return false;" style="-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none;-webkit-user-drag:none;user-drag:none;">
                    <!-- Decorative top bar -->
                    <div class="flex items-center gap-2 px-4 sm:px-6 py-3 bg-white/5 backdrop-blur-md border-b border-white/10 rounded-t-2xl">
                        <span class="w-3 h-3 rounded-full bg-rose-400/80 shrink-0"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400/80 shrink-0"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-400/80 shrink-0"></span>
                        <span class="ml-3 text-white/30 text-xs font-mono tracking-wider truncate">GMA_White_Paper_2026.pdf</span>
                    </div>
                    <!-- PDF.js Canvas Viewer -->
                    <div id="pdfjs-viewer" class="relative bg-[#0a1628] overflow-y-auto overflow-x-hidden shadow-[0_30px_60px_-15px_rgba(0,0,0,0.5)]" style="height: 80vh; max-height: 90vh; min-height: 300px;">
                        <div id="pdfjs-loading" class="flex items-center justify-center h-full">
                            <div class="text-center">
                                <svg class="animate-spin h-10 w-10 text-[#40e0d0] mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <p class="text-white/50 text-sm">Loading document...</p>
                            </div>
                        </div>
                        <div id="pdfjs-pages" class="flex flex-col items-center gap-4 py-4 px-2 sm:px-4"></div>
                        <!-- Bottom fade hint -->
                        <div class="sticky bottom-0 inset-x-0 h-16 bg-gradient-to-t from-[#0a1628] to-transparent pointer-events-none"></div>
                    </div>
                    <!-- Bottom bar with reading hint -->
                    <div class="flex items-center justify-between px-4 sm:px-6 py-3 bg-white/5 backdrop-blur-md border-t border-white/10 rounded-b-2xl">
                        <div class="flex items-center gap-2 text-white/40 text-xs">
                            <span class="material-symbols-outlined text-base">description</span>
                            <span class="hidden sm:inline">Read-only view — Scroll to navigate</span>
                            <span class="sm:hidden">Read-only</span>
                        </div>
                        <div class="flex items-center gap-2 text-white/30 text-xs">
                            <span class="material-symbols-outlined text-base">block</span>
                            <span class="hidden sm:inline">Download disabled</span>
                            <span class="sm:hidden">Protected</span>
                        </div>
                        <div id="pdfjs-pagination" class="flex items-center gap-2 text-white/50 text-xs ml-auto mr-4">
                            <span id="pdfjs-page-num">-</span><span class="text-white/20">/</span><span id="pdfjs-page-total">-</span>
                        </div>
                    </div>
                </div>

                <!-- Key insights preview -->
                <div class="mt-16 grid grid-cols-1 sm:grid-cols-3 gap-6 animate-on-scroll">
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-xl p-6 text-center hover:bg-white/15 transition-all duration-300">
                        <div class="text-4xl font-black text-[#40e0d0] mb-1 drop-shadow-[0_0_12px_rgba(64,224,208,0.3)]">2026</div>
                        <div class="text-white/80 text-sm font-semibold uppercase tracking-wider">Report Year</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-xl p-6 text-center hover:bg-white/15 transition-all duration-300">
                        <div class="text-4xl font-black text-[#40e0d0] mb-1 drop-shadow-[0_0_12px_rgba(64,224,208,0.3)]">Global</div>
                        <div class="text-white/80 text-sm font-semibold uppercase tracking-wider">Market Coverage</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-xl p-6 text-center hover:bg-white/15 transition-all duration-300">
                        <div class="text-4xl font-black text-[#40e0d0] mb-1 drop-shadow-[0_0_12px_rgba(64,224,208,0.3)]">In-Depth</div>
                        <div class="text-white/80 text-sm font-semibold uppercase tracking-wider">Data &amp; Analysis</div>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-0 left-0 right-0 w-full overflow-hidden leading-[0] z-20">
                <svg viewBox="0 0 1440 92" preserveAspectRatio="none" class="w-full h-[57px] md:h-[92px] block">
                    <path d="M0,0 C360,90 1080,90 1440,0 L1440,92 L0,92 Z" fill="#f0fdfa"/>
                </svg>
            </div>
        </section>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
        <script>
        (function () {
            'use strict';

            if (typeof pdfjsLib === 'undefined') return;

            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

            var container = document.getElementById('pdfjs-viewer');
            var pagesEl  = document.getElementById('pdfjs-pages');
            var loadingEl = document.getElementById('pdfjs-loading');
            var pageNumEl = document.getElementById('pdfjs-page-num');
            var pageTotalEl = document.getElementById('pdfjs-page-total');

            var currentPage = 1;
            var pdfDoc = null;

            // --- Keyboard shortcuts block ---
            document.addEventListener('keydown', function (e) {
                var key = e.key || '';
                var ctrl = e.ctrlKey || e.metaKey;
                if (key === 'PrintScreen' || key === 'F13' ||
                    (ctrl && (key === 'p' || key === 'P' || key === 's' || key === 'S')) ||
                    ((ctrl && e.shiftKey && (key === 'i' || key === 'I' || key === 'j' || key === 'J')) || key === 'F12')) {
                    e.preventDefault();
                    return false;
                }
            });

            // --- Prevent drag/drop ---
            document.addEventListener('dragstart', function (e) { e.preventDefault(); return false; });
            document.addEventListener('drop', function (e) { e.preventDefault(); return false; });

            // --- Render page ---
            function renderPage(num, scale) {
                return pdfDoc.getPage(num).then(function (page) {
                    var viewport = page.getViewport({ scale: scale });
                    var canvas = document.createElement('canvas');
                    var ctx = canvas.getContext('2d');

                    canvas.width = viewport.width;
                    canvas.height = viewport.height;
                    canvas.setAttribute('data-page', num);
                    canvas.className = 'rounded-lg shadow-lg';
                    canvas.style.width = '100%';
                    canvas.style.height = 'auto';
                    canvas.style.display = 'block';
                    canvas.style.maxWidth = '100%';
                    canvas.style.pointerEvents = 'none';

                    var renderTask = page.render({
                        canvasContext: ctx,
                        viewport: viewport
                    });

                    return renderTask.promise.then(function () {
                        return canvas;
                    });
                });
            }

            // --- Determine optimal scale ---
            function getScale() {
                var viewerWidth = container.clientWidth - 32;
                if (viewerWidth < 1) viewerWidth = 800;
                // A4 at 72 DPI is 595.28pt wide
                return viewerWidth / 595.28;
            }

            // --- Render all pages ---
            function renderAllPages() {
                if (!pdfDoc) return;
                var scale = getScale();
                pagesEl.innerHTML = '';
                var promises = [];

                for (var i = 1; i <= pdfDoc.numPages; i++) {
                    promises.push(renderPage(i, scale));
                }

                Promise.all(promises).then(function (canvases) {
                    loadingEl.style.display = 'none';
                    canvases.forEach(function (canvas) {
                        pagesEl.appendChild(canvas);
                    });
                    pageNumEl.textContent = '1';
                    pageTotalEl.textContent = pdfDoc.numPages;
                });
            }

            // --- Load PDF ---
            var pdfUrl = '/GMA%20State%20of%20the%20Global%20Secondary%20Mobile%20Ecosystem%20White%20Paper%20Final.pdf';

            pdfjsLib.getDocument(pdfUrl).promise.then(function (doc) {
                pdfDoc = doc;
                renderAllPages();
            }).catch(function () {
                loadingEl.innerHTML = '<div class="text-center py-16"><span class="material-symbols-outlined text-4xl text-white/30">error_outline</span><p class="text-white/50 text-sm mt-2">Unable to load document</p></div>';
            });

            // --- Resize handler ---
            var resizeTimer;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function () {
                    if (pdfDoc) renderAllPages();
                }, 250);
            });

            // --- Scroll-based pagination indicator ---
            container.addEventListener('scroll', function () {
                var canvases = pagesEl.querySelectorAll('canvas');
                if (!canvases.length) return;
                var mid = container.scrollTop + container.clientHeight / 2;
                var closest = 1;
                var minDist = Infinity;
                canvases.forEach(function (c) {
                    var dist = Math.abs(c.offsetTop - mid);
                    if (dist < minDist) {
                        minDist = dist;
                        closest = parseInt(c.getAttribute('data-page')) || 1;
                    }
                });
                if (closest !== currentPage) {
                    currentPage = closest;
                    pageNumEl.textContent = currentPage;
                }
            });

        })();
        </script>

        <!-- Stay Informed -->
        <section class="py-24 bg-gradient-to-br from-[#f0fdfa] to-[#e0f2f1] relative overflow-hidden -mt-[2px]">
            <div class="absolute inset-0 bg-mesh-glow opacity-50 pointer-events-none"></div>
            <div class="absolute top-[-20%] right-[-10%] w-[500px] h-[500px] rounded-full bg-[#006a6a]/5 blur-[120px] pointer-events-none animate-float-slow"></div>

            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 md:px-10 text-center relative z-10">
                <div class="max-w-4xl mx-auto">
                    <div class="animate-on-scroll inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#006a6a]/10 border border-[#006a6a]/20 text-[#006a6a] text-xs font-bold uppercase tracking-widest mb-8">
                        <span class="material-symbols-outlined text-sm">auto_stories</span> Knowledge Hub
                    </div>

                    <h2 class="animate-on-scroll text-3xl sm:text-4xl md:text-5xl font-black text-[#001e40] mb-6 leading-tight">
                        Stay Informed as the Library Grows
                    </h2>
                    <p class="animate-on-scroll text-lg md:text-xl text-[#555] mb-10 leading-relaxed max-w-3xl mx-auto font-light">
                        The Research &amp; Insights library will continue to expand with original research, market reports, regulatory updates, and expert commentary. Join GMA today to get full access to the Knowledge Hub.
                    </p>

                    <div class="animate-on-scroll flex justify-center">
                        <a href="/register" class="group group-hover:before:duration-500 group-hover:after:duration-500 after:duration-500 hover:border-[#40e0d0] hover:before:[box-shadow:_40px_40px_40px_80px_#009090] duration-500 before:duration-500 hover:duration-500 hover:after:-right-24 hover:after:-top-12 hover:before:right-36 hover:before:-bottom-16 hover:before:blur origin-left hover:text-[#40e0d0] relative bg-[#001e40] h-16 w-64 border border-white/10 flex items-center justify-center text-gray-50 text-base font-bold rounded-xl overflow-hidden before:absolute before:w-12 before:h-12 before:content-[''] before:right-1 before:top-1 before:z-10 before:bg-[#006a6a] before:rounded-full before:blur-lg after:absolute after:z-10 after:w-20 after:h-20 after:content-[''] after:bg-[#40e0d0] after:right-8 after:top-3 after:rounded-full after:blur-lg shadow-lg">
                            <span class="relative z-20 transition-all duration-500 group-hover:scale-112 group-hover:text-white uppercase tracking-widest text-[14px]">Join GMA</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')

</body>
</html>
