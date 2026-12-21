@extends('components.layouts.view')

@section('og_url', 'https://michec.vn')
@section('og_image', asset('storage/' . $event->image_represent_path))

@section('content')
<div class="relative w-screen h-screen overflow-hidden font-['Inter']">

    <div class="swiper eventSwiper w-full h-full">
        <div class="swiper-wrapper">
            <!-- Slide 1: Welcome / Main Info -->
            <div class="swiper-slide relative pt-20 flex items-center justify-center overflow-hidden">
                <!-- Background with Gradient & Pattern -->
                <div class="absolute inset-0 bg-gradient-to-br from-[#0f172a] via-[#1e293b] to-[#334155] z-0"></div>
                <div class="absolute inset-0 opacity-10 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] z-0"></div>
                <div class="absolute -top-20 -left-20 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-purple-500/20 rounded-full blur-3xl animate-pulse delay-1000"></div>

                <div class="relative z-10 max-w-6xl w-full mx-auto px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                    <!-- Left: Text Content -->
                    <div class="text-white space-y-6 text-center lg:text-left">
                        @if($event->image_represent_path)
                        <div class="lg:hidden mb-8 flex justify-center">
                            <div class="relative w-48 h-48 rounded-full p-1 bg-gradient-to-tr from-blue-400 to-purple-500 shadow-2xl">
                                <img loading="lazy" src="{{ asset('storage/' . $event->image_represent_path) }}" class="w-full h-full object-cover rounded-full border-4 border-[#0f172a]" />
                            </div>
                        </div>
                        @endif

                        <div>
                            {{-- Limit heading growth so it doesn't push other elements down.
                                 Use single-line truncation and show full name on hover (title). --}}
                            <h1 title="{{ $event->name }}"
                                class="text-xl lg:text-5xl font-black leading-tight tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-white via-blue-100 to-blue-200 drop-shadow-sm  max-w-full lg:max-w-[44rem]">
                                {{ $event->name }}
                            </h1>
                        </div>

                        @if($event->short_description)
                        <p class="text-lg lg:text-xl text-blue-100/80 leading-relaxed max-w-2xl font-light">
                            {{ $event->short_description }}
                        </p>
                        @endif

                        <div class="flex flex-wrap justify-center lg:justify-start gap-6 pt-4">
                            <div class="flex items-center gap-3 bg-white/5 border border-white/10 px-5 py-3 rounded-2xl backdrop-blur-md hover:bg-white/10 transition-colors">
                                <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" [...]
                                            </svg>
                                </div>
                                <div class="text-left">
                                    <p class="text-xs text-blue-200/60 uppercase tracking-wider">Date</p>
                                    <p class="text-white font-bold">{{ $screen['date'] }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 bg-white/5 border border-white/10 px-5 py-3 rounded-2xl backdrop-blur-md hover:bg-white/10 transition-colors">
                                <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center text-purple-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <p class="text-xs text-purple-200/60 uppercase tracking-wider">Time</p>
                                    <p class="text-white font-bold">{{ $screen['time'] }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 bg-white/5 border border-white/10 px-5 py-3 rounded-2xl backdrop-blur-md hover:bg-white/10 transition-colors">
                                <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <p class="text-xs text-emerald-200/60 uppercase tracking-wider">Location</p>
                                    <p class="text-white font-bold">{{ $event->address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Image -->
                    @if($event->image_represent_path)
                    <div class="hidden lg:flex justify-center relative">
                        <div class="absolute inset-0 bg-gradient-to-tr from-blue-500 to-purple-600 blur-[100px] opacity-40 rounded-full"></div>
                        <div class="relative w-[450px] h-[450px] rounded-[2rem] p-2 bg-gradient-to-br from-white/20 to-white/5 backdrop-blur-sm border border-white/20 shadow-2xl rotate-3 hover:rotate-0 transition-transform duration-500">
                            <img loading="lazy" src="{{ asset('storage/' . $event->image_represent_path) }}" class="w-full h-full object-cover rounded-[1.5rem] shadow-inner" />
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Participants: add spacing between items so they aren't cramped --}}
                <div class="relative z-10 max-w-6xl w-full mx-auto px-6 py-6">
                    <div class="space-y-4">
                        @foreach($event->participants as $participant)
                        <div class="flex items-center gap-3">
                            @if($participant->avatar_path)
                            <img loading="lazy" src="{{ asset('storage/' . $participant->avatar_path) }}" class="w-12 h-12 rounded-full" />
                            @else
                            <div class="w-12 h-12 rounded-full bg-gray-500/20 flex items-center justify-center text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7-7h14a7 7 0 00-7 7z" />
                                </svg>
                            </div>
                            @endif
                            <div class="min-w-0">
                                <p class="text-lg text-white font-bold truncate">{{ $participant->user->name }}</p>
                                <p class="text-sm text-gray-300 truncate">{{ App\Utils\Constants\EventUserRole::label($participant->role) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
            <!-- Slide 2: Timeline lịch trình -->
            <div class="swiper-slide relative flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-[#0f172a] via-[#111827] to-[#1e1b4b] z-0"></div>
                <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-indigo-500/10 rounded-full blur-3xl"></div>

                <div class="ms-schedule">
                    <div class="text-center mb-10">
                        <h2 class="text-4xl lg:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-indigo-200 via-white to-indigo-200 drop-shadow-sm mb-3">
                            {{ __('admin.events.schedule') }}
                        </h2>
                        <div class="h-1 w-24 bg-gradient-to-r from-indigo-500 to-purple-500 mx-auto rounded-full"></div>
                    </div>

                    {{-- swiper-no-mousewheel: cuộn danh sách bằng chuột không làm chuyển slide --}}
                    <div class="ms-timeline swiper-no-mousewheel">
                        @forelse($screen['schedules'] as $schedule)
                        <div class="ms-item">
                            <div class="ms-time">
                                <span class="ms-time-range">{{ $schedule['time'] }}</span>
                                @if($schedule['date'] && $schedule['date'] !== $screen['date'])
                                <span class="ms-time-date">{{ $schedule['date'] }}</span>
                                @endif
                            </div>
                            <div class="ms-dot"></div>
                            <div class="ms-card">
                                <h3 class="ms-title">{{ $schedule['title'] }}</h3>
                                @if($schedule['html'])
                                {{-- Đã lọc qua HtmlSanitizer trong EventScreenService --}}
                                <div class="ms-rich">{!! $schedule['html'] !!}</div>
                                @endif
                                @if(count($schedule['files']))
                                <div class="ms-files">
                                    @foreach($schedule['files'] as $file)
                                    @if($file['locked'])
                                    <span class="ms-file ms-file-locked" title="Tài liệu trả phí">
                                        <span class="ms-ext">{{ $file['ext'] }}</span>
                                        <span class="ms-file-name">{{ $file['name'] }}</span>
                                        <span class="ms-file-meta">🔒</span>
                                    </span>
                                    @elseif($file['slide'] !== null)
                                    <button type="button" class="ms-file js-goto-slide" data-slide="{{ $file['slide'] }}">
                                        <span class="ms-ext">{{ $file['ext'] }}</span>
                                        <span class="ms-file-name">{{ $file['name'] }}</span>
                                        <span class="ms-file-meta">Trình chiếu ▶</span>
                                    </button>
                                    @else
                                    <a class="ms-file" href="{{ $file['url'] }}" target="_blank" rel="noopener">
                                        <span class="ms-ext">{{ $file['ext'] }}</span>
                                        <span class="ms-file-name">{{ $file['name'] }}</span>
                                        <span class="ms-file-meta">{{ $file['size'] }}</span>
                                    </a>
                                    @endif
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-20">
                            <div class="text-7xl mb-6">📅</div>
                            <h3 class="text-2xl lg:text-3xl font-bold text-white mb-3">{{ __('admin.events.no_schedule_yet') }}</h3>
                            <p class="text-gray-400 text-lg">{{ __('admin.events.event_schedule_will_be_updated_soon') }}</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Slide trình chiếu: mỗi tài liệu xem được một slide (src nạp khi tới slide) -->
            @foreach($screen['presentations'] as $file)
            <div class="swiper-slide relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-[#0f172a] via-[#111827] to-[#1e1b4b] z-0"></div>
                <div class="ms-present">
                    <div class="ms-present-head">
                        <div class="ms-present-title">
                            <span class="ms-ext">{{ $file['ext'] }}</span>
                            <div>
                                <p class="ms-present-name">{{ $file['name'] }}</p>
                                <p class="ms-present-sub">{{ $file['schedule'] }}</p>
                            </div>
                        </div>
                        <div class="ms-present-actions">
                            <button type="button" class="ms-btn js-fullscreen">⛶ Toàn màn hình</button>
                            <a class="ms-btn" href="{{ $file['url'] }}" target="_blank" rel="noopener" download="{{ $file['name'] }}">Tải xuống</a>
                        </div>
                    </div>
                    <div class="ms-present-body swiper-no-swiping swiper-no-mousewheel js-present" data-kind="{{ $file['kind'] }}" data-src="{{ $file['viewer'] }}">
                        @if($file['kind'] === 'image')
                        <img alt="{{ $file['name'] }}">
                        @elseif($file['kind'] === 'video')
                        <video controls playsinline></video>
                        @else
                        <iframe title="{{ $file['name'] }}" allowfullscreen></iframe>
                        @endif
                        <div class="ms-present-loading">Đang tải trình chiếu…</div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Gallery: ảnh sự kiện (nếu có) -->
            @if($event->images && is_array($event->images) && count($event->images) > 0)

            @foreach($event->images as $image)
            <div class="swiper-slide relative flex items-center justify-center overflow-hidden p-3 sm:p-4 md:p-6 lg:p-8">
                <!-- Background Effects -->
                <div class="absolute inset-0 bg-gradient-to-br from-[#0f172a] via-[#1e293b] to-[#334155] z-0"></div>
                <div class="absolute inset-0 opacity-10 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] z-0"></div>

                <!-- Image Container with Responsive Sizing -->
                <div class="relative z-10 w-full max-w-7xl mx-auto h-full flex items-center justify-center">
                    <div class="relative w-full h-full max-h-[85vh] aspect-auto overflow-hidden rounded-xl sm:rounded-2xl lg:rounded-3xl border border-white/10 bg-white/5 shadow-2xl backdrop-blur-sm group">

                        <!-- Image -->
                        <img loading="lazy"
                            src="{{ asset('storage/' . $image) }}"
                            alt="Event Gallery Image"
                            class="w-full h-full object-contain sm:object-cover transition-all duration-700 group-hover:scale-105" />

                        <!-- Overlay on Hover -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300"></div>

                        <!-- Image Controls (Optional) -->
                        <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="bg-black/60 backdrop-blur-md rounded-full px-4 py-2">
                                <p class="text-white text-xs sm:text-sm font-medium">Ảnh sự kiện</p>
                            </div>

                            <!-- Zoom/Download Button (Optional) -->
                            <button onclick="window.open('{{ asset('storage/' . $image) }}', '_blank')"
                                class="bg-white/20 hover:bg-white/30 backdrop-blur-md rounded-full p-2 sm:p-3 transition-all duration-200">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            @endforeach
            @endif

        </div>

        <!-- Pagination -->
        <div class="swiper-pagination !bottom-8"></div>

        <!-- Navigation -->
        <div class="swiper-button-next !text-white/50 hover:!text-white transition-colors !w-12 !h-12 after:!text-2xl"></div>
        <div class="swiper-button-prev !text-white/50 hover:!text-white transition-colors !w-12 !h-12 after:!text-2xl"></div>
    </div>
</div>

<style>
    .swiper-pagination-bullet {
        background: white;
        opacity: 0.3;
        width: 10px;
        height: 10px;
        transition: all 0.3s;
    }

    .swiper-pagination-bullet-active {
        opacity: 1;
        width: 30px;
        border-radius: 5px;
        background: #6366f1;
        /* Indigo 500 */
    }

    /* ---------- Timeline lịch trình ---------- */
    .ms-schedule { position: relative; z-index: 10; width: 100%; max-width: 72rem; height: 100%; margin: 0 auto; padding: 4rem 5rem 5rem; display: flex; flex-direction: column; justify-content: center; }
    .ms-timeline { position: relative; max-height: calc(100vh - 260px); overflow-y: auto; padding-right: 1rem; scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.15) transparent; }
    .ms-item { display: grid; grid-template-columns: 9.5rem 1.5rem 1fr; gap: 0 1rem; position: relative; padding-bottom: 1.75rem; }
    .ms-item::before { content: ""; position: absolute; left: calc(9.5rem + 1rem + .75rem - 1px); top: 1.4rem; bottom: 0; width: 2px; background: linear-gradient(to bottom, rgba(129,140,248,.5), rgba(129,140,248,.08)); }
    .ms-item:last-child::before { display: none; }
    .ms-time { text-align: right; padding-top: .35rem; }
    .ms-time-range { display: block; color: #c7d2fe; font-weight: 800; font-size: 1.15rem; line-height: 1.3; font-variant-numeric: tabular-nums; }
    .ms-time-date { display: block; color: rgba(165,180,252,.6); font-size: .8rem; margin-top: .2rem; }
    .ms-dot { width: 1rem; height: 1rem; margin: .55rem auto 0; border-radius: 9999px; background: #6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,.25), 0 0 18px rgba(129,140,248,.7); }
    .ms-card { background: linear-gradient(135deg, rgba(255,255,255,.07), rgba(255,255,255,.02)); border: 1px solid rgba(255,255,255,.1); border-radius: 1.25rem; padding: 1.25rem 1.5rem; min-width: 0; }
    .ms-title { color: #fff; font-size: 1.35rem; font-weight: 800; line-height: 1.35; }

    /* Nội dung rich text (bảng thời gian / nội dung) */
    .ms-rich { margin-top: .85rem; color: #d1d5db; font-size: 1rem; line-height: 1.65; }
    /* CSS của Filament đặt màu chữ tối cho p/td: ép lại màu sáng trên nền tối */
    .ms-rich p, .ms-rich td, .ms-rich li, .ms-rich span, .ms-rich div { color: #d1d5db; }
    .ms-rich p { margin: .35rem 0; }
    .ms-rich p:empty { display: none; }
    .ms-rich strong, .ms-rich b { color: #fff; font-weight: 700; }
    .ms-rich em { font-style: italic; }
    .ms-rich ul { list-style: disc; padding-left: 1.4rem; margin: .4rem 0; }
    .ms-rich ol { list-style: decimal; padding-left: 1.4rem; margin: .4rem 0; }
    .ms-rich a { color: #a5b4fc; text-decoration: underline; }
    .ms-rich h1, .ms-rich h2, .ms-rich h3, .ms-rich h4 { color: #fff; font-weight: 800; margin: .75rem 0 .35rem; }
    .ms-rich table { width: 100%; border-collapse: separate; border-spacing: 0; margin: .5rem 0; border: 1px solid rgba(255,255,255,.12); border-radius: .85rem; overflow: hidden; }
    .ms-rich th { background: rgba(99,102,241,.22); color: #e0e7ff; font-weight: 700; text-align: left; text-transform: uppercase; letter-spacing: .04em; font-size: .8rem; }
    .ms-rich th, .ms-rich td { padding: .65rem .9rem; vertical-align: top; border-bottom: 1px solid rgba(255,255,255,.08); }
    .ms-rich tr:last-child td { border-bottom: 0; }
    .ms-rich tr:nth-child(even) td { background: rgba(255,255,255,.025); }
    .ms-rich td:first-child { white-space: nowrap; color: #c7d2fe; font-variant-numeric: tabular-nums; width: 1%; }
    .ms-rich td p, .ms-rich th p { margin: 0; }

    /* Chip tài liệu */
    .ms-files { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,.08); }
    .ms-file { display: inline-flex; align-items: center; gap: .6rem; max-width: 100%; padding: .5rem .75rem; border-radius: .75rem; background: rgba(16,185,129,.08); border: 1px solid rgba(16,185,129,.25); color: #fff; font-size: .9rem; cursor: pointer; transition: background .2s, border-color .2s; }
    .ms-file:hover { background: rgba(16,185,129,.18); border-color: rgba(16,185,129,.5); }
    .ms-file-locked { cursor: default; background: rgba(255,255,255,.04); border-color: rgba(255,255,255,.12); color: #9ca3af; }
    .ms-file-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 26rem; }
    .ms-file-meta { color: #6ee7b7; font-size: .8rem; font-weight: 600; white-space: nowrap; }
    .ms-ext { flex-shrink: 0; padding: .2rem .45rem; border-radius: .4rem; background: rgba(16,185,129,.2); color: #6ee7b7; font-size: .7rem; font-weight: 800; text-transform: uppercase; letter-spacing: .03em; }

    /* ---------- Slide trình chiếu ---------- */
    .ms-present { position: relative; z-index: 10; height: 100%; display: flex; flex-direction: column; gap: 1rem; padding: 1.5rem 5rem 4.5rem; }
    .ms-present-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
    .ms-present-title { display: flex; align-items: center; gap: .9rem; min-width: 0; }
    .ms-present-name { color: #fff; font-size: 1.25rem; font-weight: 800; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ms-present-sub { color: rgba(199,210,254,.7); font-size: .9rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ms-present-actions { display: flex; gap: .6rem; flex-shrink: 0; }
    .ms-btn { padding: .55rem 1rem; border-radius: .75rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.15); color: #e5e7eb; font-size: .9rem; font-weight: 600; cursor: pointer; white-space: nowrap; }
    .ms-btn:hover { background: rgba(255,255,255,.16); color: #fff; }
    .ms-present-body { position: relative; flex: 1; min-height: 0; border-radius: 1rem; overflow: hidden; background: #0b1220; border: 1px solid rgba(255,255,255,.1); box-shadow: 0 25px 50px -12px rgba(0,0,0,.6); }
    .ms-present-body iframe, .ms-present-body img, .ms-present-body video { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; object-fit: contain; background: #0b1220; }
    .ms-present-loading { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: #9ca3af; pointer-events: none; }
    .ms-present-body.is-loaded .ms-present-loading { display: none; }
    .ms-present-body:fullscreen { border-radius: 0; border: 0; }

    @media (max-width: 1023px) {
        .ms-schedule { padding: 3rem 1rem 4.5rem; }
        .ms-item { grid-template-columns: 1fr; }
        .ms-item::before, .ms-dot { display: none; }
        .ms-time { text-align: left; padding: 0 0 .4rem; }
        .ms-present { padding: 1rem 1rem 4rem; }
        .ms-present-head { flex-direction: column; align-items: flex-start; }
    }
</style>

<script>
    // Chạy sau khi screen.js (module, defer) đã tạo Swiper trên .eventSwiper
    document.addEventListener('DOMContentLoaded', function() {
        const swiperEl = document.querySelector('.eventSwiper');
        const swiper = swiperEl && swiperEl.swiper;

        // Nạp tài liệu khi slide được mở (tránh tải mọi file ngay khi vào trang)
        function loadPresentation(slide) {
            const box = slide && slide.querySelector('.js-present');
            if (!box || box.dataset.loaded) return;
            box.dataset.loaded = '1';
            const media = box.querySelector('iframe, img, video');
            const done = function() { box.classList.add('is-loaded'); };
            media.addEventListener('load', done);
            media.addEventListener('loadeddata', done);
            media.src = box.dataset.src;
        }

        if (swiper) {
            swiper.on('slideChange', function() {
                loadPresentation(swiper.slides[swiper.activeIndex]);
            });
            loadPresentation(swiper.slides[swiper.activeIndex]);
        }

        document.querySelectorAll('.js-goto-slide').forEach(function(btn) {
            btn.addEventListener('click', function() {
                if (swiper) swiper.slideTo(parseInt(btn.dataset.slide, 10));
            });
        });

        document.querySelectorAll('.js-fullscreen').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const box = btn.closest('.ms-present').querySelector('.js-present');
                loadPresentation(btn.closest('.swiper-slide'));
                if (box.requestFullscreen) box.requestFullscreen();
                else if (box.webkitRequestFullscreen) box.webkitRequestFullscreen();
            });
        });
    });
</script>
@endsection
