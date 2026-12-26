<!--=============== basic  ===============-->
    <meta charset="utf-8">
    <title>@yield('module')</title>
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="@yield('description')">
    <meta name="keywords" content="@yield('keywords')">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ $web->favicon }}" sizes="48x48">
    <link rel="icon" type="image/png" href="{{ $web->favicon }}" sizes="48x48">

    <!-- CSS (Font, Vendor, Icon, Plugins & Style CSS files) -->
    <link rel="preload" href="@yield('images')" as="image">
    <link rel="alternate" hreflang="x-default" href="{{ route('web.home') }}">
    @php
        $rawActiveHrefs = $web->active_languages ?? ($systemConfig->active_languages ?? array_keys(config('languages.supported', [])));
        $activeHrefs = (is_array($rawActiveHrefs) ? $rawActiveHrefs : (is_string($rawActiveHrefs) ? json_decode($rawActiveHrefs, true) : null)) ?: array_keys(config('languages.supported', []));
    @endphp
    @foreach($activeHrefs as $hCode)
        <link rel="alternate" hreflang="{{ $hCode }}" href="{{ $hCode === 'vi' ? route('web.home') : url($hCode) }}">
    @endforeach
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}" />

    <!-- Open Graph / Meta Facebook & Zalo & Viber -->
    <meta property="og:locale" content="{{ app()->getLocale() === 'vi' ? 'vi_VN' : (app()->getLocale() . '_' . strtoupper(app()->getLocale())) }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $website->name_vn ?? $website->meta_name ?? 'Base' }}">
    <meta property="og:title" content="@yield('module', $website->meta_title ?? $website->name_vn ?? 'Base')">
    <meta property="og:description" content="@yield('description', $website->description_vn ?? '')">
    <meta property="og:url" content="{{ url()->current() }}">

    @php
        $seoImage = null;
        if (View::hasSection('images') && trim(View::yieldContent('images')) != '') {
            $seoImage = trim(View::yieldContent('images'));
        } elseif (!empty($website->share_image)) {
            $seoImage = $website->share_image;
        } elseif (!empty($website->logo)) {
            $seoImage = $website->logo;
        }
        if ($seoImage && !str_starts_with($seoImage, 'http')) {
            $seoImage = asset($seoImage);
        }
    @endphp
    @if($seoImage)
        <meta property="og:image" content="{{ $seoImage }}">
        <meta property="og:image:secure_url" content="{{ $seoImage }}">
        <meta property="og:image:alt" content="@yield('module', $website->name_vn ?? 'Base')">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta name="twitter:image" content="{{ $seoImage }}">
    @endif

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('module', $website->meta_title ?? $website->name_vn ?? 'Base')">
    <meta name="twitter:description" content="@yield('description', $website->description_vn ?? '')">

    {{-- Schema Structured Data JSON-LD --}}
    @include('frontend.partials.schema')

    {{-- Dynamic Header Scripts (Google Tag Manager, GA4, Search Console, Pixel) --}}
    @if(!empty($website->header_js))
        {!! $website->header_js !!}
    @endif
    <!-- STYLESHEETS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/image-flip.css') }}?v={{ file_exists(public_path('frontend/css/image-flip.css')) ? filemtime(public_path('frontend/css/image-flip.css')) : '1.0' }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/theme-style.css') }}?v={{ file_exists(public_path('frontend/css/theme-style.css')) ? filemtime(public_path('frontend/css/theme-style.css')) : '1.0' }}">

<!-- Font (Inter & Plus Jakarta Sans) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- FontAwesome 6 Icons (Non-blocking async load) -->
<link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>

<!-- Tailwind CSS Play CDN (Editorial Luxury Interior & Architecture Configuration) -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                screens: {
                    xs: '480px',
                },
                fontSize: {
                    '3xs': ['0.625rem', { lineHeight: '0.875rem' }],
                    '2xs': ['0.6875rem', { lineHeight: '1rem' }],
                },
                colors: {
                    cream: {
                        DEFAULT: '#F9F8F6',
                        200: '#EDE8E1',
                    },
                    'cream-surface': '#FFFFFF',
                    'beige-warm': '#F4F0EA',
                    charcoal: {
                        DEFAULT: '#2C2C2A',
                        muted: '#555550',
                        light: '#6E6E6A',
                        900: '#1E1E1C',
                        800: '#2C2C2A',
                        700: '#3D3D3A',
                        600: '#555550',
                        500: '#6E6E6A',
                        400: '#9E9E98',
                        300: '#C7C5BF',
                        200: '#E8E4DE',
                        100: '#F4F0EA',
                    },
                    taupe: {
                        oak: '#8C7A6B',
                        light: '#A69282',
                        dark: '#6F5E50',
                        50: '#F9F7F5',
                        100: '#F2EDE7',
                    },
                    'border-subtle': '#E8E2D9',
                    'border-warm': '#E2DBD0',
                },
                fontFamily: {
                    sans: ['Inter', '"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    heading: ['Inter', '"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                }
            }
        }
    }
</script>
