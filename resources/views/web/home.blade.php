@extends('web.layouts.app')

@section('title', ($welcomePage->name ?? null ?: config('app.name')) . ' | ' . config('app.name'))
@section('meta_description', Str::limit(strip_tags($welcomePage->description ?? null ?: $aboutPage->description ?? null
    ?: __('website.hero_default_subtitle')), 160))

@section('content')
    @php
        $welcomeBg = settingBackgroundImageUrl('home_welcome_background_image');
        $slidersBg = settingBackgroundImageUrl('home_sliders_background_image');
        $aboutBg = settingBackgroundImageUrl('home_about_background_image');
        $takaraBg = settingBackgroundImageUrl('home_takara_background_image');
        $takaraFileUrl = settingFileUrl('takara_project_file');
        $takaraFileName = getSettingValue('takara_project_file');
    @endphp

    @if ($welcomePage)
        <section id="welcome-section" @class([
            'mj-home-welcome',
            $welcomeBg
                ? 'mj-home-welcome--image mj-bg-section--image'
                : 'mj-home-welcome--light',
        ])
            @if ($welcomeBg) style="--mj-bg-image: url('{{ $welcomeBg }}')" @endif>
            @if ($welcomeBg)
                <div class="mj-bg-section__overlay" aria-hidden="true"></div>
            @endif
            <div class="mj-container mj-home-welcome__inner">
                @include('web.partials.section-heading', [
                    'number' => '01',
                    'label' => __('website.welcome'),
                    'title' => $welcomePage->name,
                    'text' => $welcomePage->sub_title,
                ])
                @if ($welcomePage->description)
                    <div class="mj-content mj-content-narrow mj-reveal mj-home-welcome__description">
                        {!! $welcomePage->description !!}
                    </div>
                @endif
                <div class="mj-home-welcome__actions mj-reveal">
                    <a href="{{ route('web.products.index') }}" @class([
                        'mj-btn',
                        'mj-btn--lg',
                        $welcomeBg ? 'mj-btn--gold' : 'mj-btn--primary',
                    ])>
                        <i class="bi bi-box-seam" aria-hidden="true"></i> {{ __('website.view_products') }}
                    </a>
                    <a href="{{ route('web.request-information.create') }}" @class([
                        'mj-btn',
                        'mj-btn--lg',
                        $welcomeBg ? 'mj-btn--ghost' : 'mj-btn--outline',
                    ])>
                        {{ __('website.request_information') }}
                    </a>
                </div>
            </div>
        </section>
    @endif

    @include('web.partials.home-sliders', [
        'sliders' => $sliders,
        'sectionBackground' => $slidersBg,
    ])
    @if ($aboutPage || $profiles->count())
        <x-web.background-section class="mj-home-about {{ $aboutBg ? '' : 'mj-home-about--plain' }}" :background-image="$aboutBg"
            :overlay="(bool) $aboutBg">
            <div class="mj-container">
                @include('web.partials.section-heading', [
                    'number' => '03',
                    'label' => __('website.about_us'),
                    'title' => $aboutPage?->name ?? __('website.about_us'),
                    'text' => $aboutPage?->sub_title,
                ])
                <div class="row g-4">
                    @if ($aboutPage && $aboutPage->description)
                        <div @class(['mj-reveal', $profiles->count() ? 'col-md-6' : 'col-12'])>
                            <div class="mj-home-about__copy mj-content">{!! $aboutPage->description !!}</div>
                        </div>
                    @endif
                    @foreach ($profiles as $profile)
                        <div class="col-md-6">
                            @include('web.components.info-card', [
                                'title' => $profile->name,
                                'icon' => 'bi-building',
                                'align' => 'start',
                                'description' => $profile->description,
                            ])
                        </div>
                    @endforeach
                </div>
                <div class="mj-text-center mj-mt-section">
                    <a href="{{ route('web.about') }}" class="mj-btn mj-btn--outline">{{ __('website.read_more') }}</a>
                </div>
            </div>
        </x-web.background-section>
    @endif
    {{-- @if ($informationBlocks->count())
        <section class="mj-section mj-section--white">
            <div class="mj-container">
                @include('web.partials.section-heading', [
                    'number' => '03',
                    'label' => __('website.philosophy'),
                    'title' => __('website.philosophy'),
                ])
                <div class="mj-grid mj-grid--3">
                    @foreach ($informationBlocks->take(3) as $block)
                        @include('web.components.info-card', [
                            'title' => $block->name,
                            'icon' => 'bi-gem',
                            'description' => Str::limit(strip_tags($block->description), 220),
                        ])
                    @endforeach
                </div>
            </div>
        </section>
    @endif --}}

    {{-- @if ($whyPage || $informationBlocks->count() > 3)
        <section class="mj-section mj-section--beige">
            <div class="mj-container">
                @include('web.partials.section-heading', [
                    'number' => '04',
                    'label' => __('website.why_mirajawa'),
                    'title' => $whyPage?->name ?? __('website.why_mirajawa'),
                    'text' => $whyPage?->sub_title,
                ])
                @if ($whyPage && $whyPage->description)
                    <div class="mj-content mj-content-narrow mb-4 mj-reveal">{!! $whyPage->description !!}</div>
                @endif
                <div class="mj-grid mj-grid--3">
                    @foreach ($informationBlocks->slice(3) as $block)
                        @include('web.components.info-card', [
                            'title' => $block->name,
                            'icon' => 'bi-shield-check',
                            'description' => Str::limit(strip_tags($block->description), 180),
                        ])
                    @endforeach
                </div>
                <div class="mj-text-center mj-mt-section">
                    <a href="{{ route('web.why-us') }}" class="mj-btn mj-btn--primary">{{ __('website.read_more') }}</a>
                </div>
            </div>
        </section>
    @endif --}}

    {{-- @if ($businessPage)
        <section class="mj-section mj-section--white">
            <div class="mj-container">
                @include('web.partials.section-heading', [
                    'number' => '05',
                    'label' => __('website.business'),
                    'title' => $businessPage->name,
                    'text' => $businessPage->sub_title,
                ])
                @if ($businessPage->description)
                    <div class="mj-content mj-content-narrow mb-4 mj-reveal">{!! $businessPage->description !!}</div>
                @endif
                <div class="mj-text-center">
                    <a href="{{ route('web.business') }}" class="mj-btn mj-btn--outline">{{ __('website.read_more') }}</a>
                </div>
            </div>
        </section>
    @endif --}}
    <x-web.background-section class="mj-home-takara" :background-image="$takaraBg" :overlay="(bool) $takaraBg">
        <div class="mj-container">
            @include('web.partials.section-heading', [
                'number' => '04',
                'label' => __('website.takara_project'),
                'title' => __('website.takara_project'),
            ])
            <div class="mj-content mj-content-narrow mj-text-center mj-reveal">
                <p class="mj-section-heading__text">{{ __('website.takara_project_description') }}</p>
            </div>
            @if ($takaraFileUrl)
                <div class="mj-text-center mj-mt-section mj-reveal mj-home-takara__download">
                    <a href="{{ $takaraFileUrl }}" class="mj-btn mj-btn--gold mj-btn--lg"
                        download="{{ $takaraFileName }}">
                        <i class="bi bi-download" aria-hidden="true"></i> {{ __('website.download_takara_project_file') }}
                    </a>
                </div>
            @endif
        </div>
    </x-web.background-section>

    @if ($branches->count())
        <section class="mj-section mj-section--beige mj-home-branches">
            <div class="mj-container">
                @include('web.partials.section-heading', [
                    'number' => '08',
                    'label' => __('website.branches'),
                    'title' => __('website.facilities'),
                ])
                <div class="row g-4">
                    @foreach ($branches as $branch)
                        <div class="col-md-6">
                            <article class="mj-card mj-reveal h-100">
                                <div class="mj-card__image">
                                    @if ($branch->images->first())
                                        <img src="{{ $branch->images->first()->image_url }}" alt="{{ $branch->name }}"
                                            loading="lazy">
                                    @else
                                        <div class="mj-placeholder-image"><i class="bi bi-building" aria-hidden="true"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="mj-card__body">
                                    <h3 class="mj-card__title">{{ $branch->name }}</h3>
                                    <div class="mj-content">{!! Str::limit(strip_tags($branch->description), 140) !!}</div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                <div class="mj-text-center mj-mt-section">
                    <a href="{{ route('web.branches') }}" class="mj-btn mj-btn--outline">{{ __('website.view_all') }}</a>
                </div>
            </div>
        </section>
    @endif

    @include('web.partials.cta-section')
@endsection
