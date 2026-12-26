@extends('frontend.master')
@section('module', lang($page_detail, 'name'))
@section('keywords', lang($page_detail, 'keyword'))
@section('description', lang($page_detail, 'description'))
@section('images', lang($page_detail, 'image') ?? $web->logo)

@section('content')
    <div class="bg-beige-warm/60 py-3 border-b border-border-subtle">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-5 text-xs text-charcoal-light flex items-center space-x-2">
            <a href="{{ route('web.home') }}" class="hover:text-taupe-oak transition-colors">Trang chủ</a>
            <i class="fa-solid fa-chevron-right text-3xs text-charcoal-400" aria-hidden="true"></i>
            <span class="text-charcoal font-semibold truncate">{{ lang($page_detail, 'name') }}</span>
        </div>
    </div>

    <section class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-5 py-6 md:py-8">
        <article class="bg-white rounded-[2px] border border-border-subtle p-4 sm:p-6 md:p-8 space-y-5">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-heading font-bold text-charcoal text-center border-b border-border-subtle pb-4">
                {{ lang($page_detail, 'name') }}
            </h1>

            <div class="prose prose-slate max-w-none text-sm sm:text-base text-charcoal-muted leading-7 space-y-4 pt-1">
                {!! lang($page_detail, 'content') !!}
            </div>
        </article>
    </section>
@endsection
