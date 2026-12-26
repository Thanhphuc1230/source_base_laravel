<!-- Floating Contact Channels (Dynamic from tp_contact_channels) & Move to Top -->
<div class="fixed right-3 bottom-4 md:right-5 md:bottom-5 z-50 flex flex-col gap-3 items-center" aria-label="Kênh liên hệ nhanh">
    @if(isset($contact_channels) && $contact_channels->isNotEmpty())
        @foreach($contact_channels as $channel)
            @php
                $href = $channel->resolved_href;
                $bgColor = $channel->bg_color ?: '#2563eb';
            @endphp
            @if($href !== '#')
                <a href="{{ $href }}"
                   @if($channel->shouldOpenNewTab()) target="_blank" rel="noopener noreferrer" @endif
                   aria-label="{{ $channel->name }}"
                   class="group relative flex items-center justify-center w-12 h-12 md:w-13 md:h-13 rounded-full text-white border border-black/10 hover:scale-105 transition-transform duration-200"
                   style="background-color: {{ $bgColor }};">
                    @if($channel->pulse)
                        <span class="absolute inset-0 rounded-full animate-ping opacity-30 pointer-events-none" style="background-color: {{ $bgColor }};"></span>
                    @endif
                    @if($channel->avatar_url)
                        <img src="{{ $channel->avatar_url }}"
                             alt="{{ $channel->name }}"
                             width="52" height="52" loading="lazy" decoding="async"
                             class="w-full h-full object-cover rounded-full relative z-10">
                    @else
                        <i class="{{ $channel->default_icon_class }} text-lg relative z-10" aria-hidden="true"></i>
                    @endif
                    <span class="absolute right-14 bg-charcoal text-white text-xs font-medium px-3 py-1.5 rounded-[4px] opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap pointer-events-none border border-white/10">
                        {{ $channel->name }}
                    </span>
                </a>
            @endif
        @endforeach
    @else
        {{-- Graceful fallback from $web when contact_channels table has no active rows --}}
        @if(!empty($web->phone))
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $web->phone) }}"
               aria-label="Hotline: {{ $web->phone }}"
               class="group relative flex items-center justify-center w-12 h-12 md:w-13 md:h-13 rounded-full bg-red-600 text-white border border-black/10 hover:scale-105 transition-transform duration-200">
                <span class="absolute inset-0 rounded-full bg-red-600/35 animate-ping pointer-events-none"></span>
                <i class="fas fa-phone-volume text-lg relative z-10" aria-hidden="true"></i>
                <span class="absolute right-14 bg-charcoal text-white text-xs font-medium px-3 py-1.5 rounded-[4px] opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap pointer-events-none">
                    Hotline: {{ $web->phone }}
                </span>
            </a>
        @endif

        @php
            $zaloPhone = preg_replace('/[^0-9]/', '', $web->zalo ?? $web->phone ?? '');
            $zaloUrl = !empty($zaloPhone) ? 'https://zalo.me/' . $zaloPhone : ($web->zalo ?? '');
        @endphp
        @if(!empty($zaloUrl))
            <a href="{{ $zaloUrl }}" target="_blank" rel="noopener noreferrer"
               aria-label="Chat Zalo tư vấn"
               class="group relative flex items-center justify-center w-12 h-12 md:w-13 md:h-13 rounded-full bg-[#0084FF] text-white border border-black/10 hover:scale-105 transition-transform duration-200">
                <i class="fas fa-comment-dots text-lg relative z-10" aria-hidden="true"></i>
                <span class="absolute right-14 bg-charcoal text-white text-xs font-medium px-3 py-1.5 rounded-[4px] opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap pointer-events-none">
                    Chat Zalo tư vấn
                </span>
            </a>
        @endif
    @endif

    <!-- Move to Top Button -->
    <button id="moveToTopBtn" type="button" aria-label="Lên đầu trang"
            class="group relative items-center justify-center w-12 h-12 md:w-13 md:h-13 rounded-full bg-charcoal hover:bg-taupe-oak text-white border border-border-subtle hover:scale-105 transition-all duration-200 cursor-pointer"
            style="display: none;">
        <i class="fas fa-arrow-up text-base" aria-hidden="true"></i>
        <span class="absolute right-14 bg-charcoal text-white text-xs font-medium px-3 py-1.5 rounded-[4px] opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap pointer-events-none">
            Lên đầu trang
        </span>
    </button>
</div>
