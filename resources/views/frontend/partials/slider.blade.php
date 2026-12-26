@if(isset($sliders) && $sliders->isNotEmpty())
<div class="relative w-full min-h-[340px] sm:min-h-0 sm:aspect-[1920/1280] overflow-hidden bg-charcoal-900" id="main-slider">
    <!-- Slides Wrapper -->
    @foreach($sliders as $key => $slide)
        <div class="absolute inset-0 transition-all duration-1000 ease-in-out transform {{ $key === 0 ? 'opacity-100 scale-100 z-10' : 'opacity-0 scale-105 z-0' }} slide-item" data-slide-index="{{ $key }}">
            @if(!empty($slide->link) && $slide->link !== '#')
                <a href="{{ $slide->link }}" class="absolute inset-0 z-10" aria-label="{{ lang($slide, 'name') }}"></a>
            @endif

            <picture class="w-full h-full block">
                <source media="(max-width: 767px)" srcset="{{ asset(lang($slide, 'image_mobile')) }}">
                <img src="{{ asset(lang($slide, 'image_desktop')) }}" alt="{{ lang($slide, 'name') }}" width="1920" height="1280" {{ $key === 0 ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"' }} class="w-full h-full object-cover object-center">
            </picture>

            <!-- High-contrast gradient overlay for textual readability -->
            <div class="absolute inset-0 bg-gradient-to-r from-charcoal-900/70 via-charcoal-900/35 to-transparent pointer-events-none"></div>

            <!-- Editorial Textual Overlay -->
            <div class="absolute inset-0 flex items-center pointer-events-none z-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                    <div class="max-w-xl text-white space-y-3 sm:space-y-4 md:space-y-5">
                        @if(!empty(lang($slide, 'name')))
                            <h2 class="text-xl sm:text-3xl md:text-4xl lg:text-5xl font-heading font-semibold leading-tight text-white tracking-tight">
                                {{ lang($slide, 'name') }}
                            </h2>
                        @endif

                        <!-- Action Buttons Row -->
                        <div class="pt-1 sm:pt-2 flex flex-wrap items-center gap-2.5 sm:gap-3 pointer-events-auto">
                            @if(!empty($slide->link) && $slide->link !== '#')
                                <a href="{{ $slide->link }}" class="btn-editorial-light text-xs py-2.5 px-4 sm:py-3 sm:px-5">
                                    <span>Khám Phá Ngay</span>
                                    <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                                </a>
                            @endif
                            <a href="{{ route('web.contact.clean') }}" class="btn-editorial-primary border-white/40 hover:border-taupe-oak text-xs py-2.5 px-4 sm:py-3 sm:px-5">
                                <span>Liên Hệ Tư Vấn</span>
                                <i class="fa-solid fa-phone text-xs" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Navigation arrows (Desktop) -->
    @if($sliders->count() > 1)
        <button type="button" onclick="prevSlide()" class="hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 z-30 w-11 h-11 rounded-[4px] bg-white/90 hover:bg-taupe-oak text-charcoal hover:text-white border border-border-subtle items-center justify-center transition-colors duration-200 cursor-pointer" aria-label="Slide trước">
            <i class="fa-solid fa-chevron-left text-sm" aria-hidden="true"></i>
        </button>
        <button type="button" onclick="nextSlide()" class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 z-30 w-11 h-11 rounded-[4px] bg-white/90 hover:bg-taupe-oak text-charcoal hover:text-white border border-border-subtle items-center justify-center transition-colors duration-200 cursor-pointer" aria-label="Slide kế tiếp">
            <i class="fa-solid fa-chevron-right text-sm" aria-hidden="true"></i>
        </button>

        <!-- Pagination dots (Tap target min 44x44px for accessibility) -->
        <div class="absolute bottom-2 sm:bottom-4 left-1/2 -translate-x-1/2 z-30 flex items-center space-x-1">
            @foreach($sliders as $key => $slide)
                <button type="button" onclick="goToSlide({{ $key }})" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 focus:outline-none cursor-pointer" data-slide-dot="{{ $key }}" aria-label="Chuyển đến Slide {{ $key + 1 }}">
                    <span class="inline-block h-2.5 rounded-[2px] border border-white/60 transition-all duration-300 slide-dot {{ $key === 0 ? 'bg-taupe-oak w-8 border-taupe-oak' : 'bg-white/60 w-3' }}"></span>
                </button>
            @endforeach
        </div>
    @endif
</div>

<script defer src="{{ asset('frontend/js/slider.js') }}?v={{ file_exists(public_path('frontend/js/slider.js')) ? filemtime(public_path('frontend/js/slider.js')) : '1.0' }}"></script>
@endif
