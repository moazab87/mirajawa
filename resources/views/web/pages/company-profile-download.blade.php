@extends('web.layouts.app')

@section('title', ($page?->name ?? __('website.company_profile')) . ' | ' . config('app.name'))
@section('meta_description', Str::limit(strip_tags($page?->description ?? ''), 160))

@section('content')
    @php
        $pageBackground = $page?->image_url;
    @endphp

    <section
        @class(['mj-download-page', 'mj-download-page--image' => (bool) $pageBackground])
        @if ($pageBackground) style="--mj-bg-image: url('{{ $pageBackground }}')" @endif
        aria-label="{{ $page?->name ?? __('website.company_profile') }}"
    >
        <div class="mj-download-page__overlay" aria-hidden="true"></div>

        <div class="mj-container mj-download-page__inner">
            @include('web.partials.breadcrumb', [
                'items' => [
                    __('website.breadcrumb_home') => route('web.home'),
                    ($page?->name ?? __('website.company_profile')) => route('web.company-profile.download'),
                ],
            ])

            <div class="mj-download-card mj-reveal">
                <span class="mj-download-card__eyebrow">{{ __('website.company_profile') }}</span>

                @if ($page?->name)
                    <h1 class="mj-download-card__title">{{ $page->name }}</h1>
                @endif

                @if ($page?->sub_title)
                    <p class="mj-download-card__subtitle">{{ $page->sub_title }}</p>
                @endif

                @if ($page?->description)
                    <div class="mj-download-card__text mj-content">
                        {!! $page->description !!}
                    </div>
                @endif

                @if ($companyProfileFileUrl && $fileTypeLabel)
                    <dl class="mj-download-card__meta">
                        <div class="mj-download-card__meta-row">
                            <dt>{{ __('website.file_type') }}</dt>
                            <dd>{{ $fileTypeLabel }}</dd>
                        </div>
                    </dl>
                @endif

                @if ($companyProfileFileUrl)
                    <a
                        href="{{ $companyProfileFileUrl }}"
                        download="{{ $companyProfileFileName }}"
                        class="mj-btn mj-btn--gold mj-btn--lg mj-download-card__btn"
                    >
                        <i class="bi bi-download" aria-hidden="true"></i>
                        {{ __('website.download_now') }}
                    </a>
                @else
                    <p class="mj-download-card__unavailable">{{ __('website.file_not_available') }}</p>
                @endif
            </div>
        </div>
    </section>
@endsection
