@php
    $sectionBg = $sectionBackground ?? settingBackgroundImageUrl('home_sliders_background_image');
    $globalFallbackBg = websiteBackgroundImage();
    $carouselId = 'mj-home-slider-carousel';

    $carouselSlides = [];

    foreach ($sliders as $slider) {
        $media = sliderMediaUrl($slider);
        $slideBg = ($media && !$media['is_video']) ? $media['url'] : ($sectionBg ?: $globalFallbackBg);
        $slideTitle = trim(strip_tags((string) ($slider->title ?? '')));
        $slideDescription = trim(strip_tags((string) ($slider->description ?? '')));
        $hasVisual = ($media && $media['is_video']) || $slideBg;

        if (!$hasVisual) {
            continue;
        }

        $carouselSlides[] = [
            'media' => $media,
            'slideBg' => $slideBg,
            'slideTitle' => $slideTitle,
            'slideDescription' => $slideDescription,
            'hasText' => $slideTitle !== '' || $slideDescription !== '',
            'imageAlt' => $slideTitle !== '' ? $slideTitle : __('website.mirajawa_slider'),
        ];
    }

    $multipleSlides = count($carouselSlides) > 1;
@endphp

@if (count($carouselSlides))
    <section class="mj-home-slider-section" aria-label="{{ __('website.sliders') }}">
        <div
            id="{{ $carouselId }}"
            @class(['carousel', 'slide', 'carousel-fade', 'mj-home-slider-carousel'])
            @if ($multipleSlides)
                data-bs-ride="carousel"
                data-bs-interval="5000"
                data-bs-pause="hover"
                data-bs-touch="true"
                data-bs-wrap="true"
            @endif
            role="region"
            aria-roledescription="carousel"
            aria-label="{{ __('website.sliders') }}"
        >
            <div class="carousel-inner">
                @foreach ($carouselSlides as $slide)
                    <div @class(['carousel-item', 'mj-home-slider-carousel__item', 'active' => $loop->first])>
                        @if ($slide['media'] && $slide['media']['is_video'])
                            <video class="mj-home-slider-carousel__image" autoplay muted loop playsinline>
                                <source src="{{ $slide['media']['url'] }}" type="{{ $slide['media']['mime'] }}">
                            </video>
                        @elseif ($slide['slideBg'])
                            <img
                                src="{{ $slide['slideBg'] }}"
                                alt="{{ $slide['imageAlt'] }}"
                                class="mj-home-slider-carousel__image"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                            >
                        @else
                            <div class="mj-home-slider-carousel__image mj-home-slider-carousel__image--fallback" role="img"
                                aria-label="{{ $slide['imageAlt'] }}"></div>
                        @endif

                        @if ($slide['hasText'])
                            <div class="mj-home-slider-carousel__overlay" aria-hidden="true"></div>
                            <div class="mj-home-slider-carousel__caption">
                                @if ($slide['slideTitle'] !== '')
                                    <h2 class="mj-home-slider-carousel__title">{{ $slide['slideTitle'] }}</h2>
                                @endif
                                @if ($slide['slideDescription'] !== '')
                                    <p class="mj-home-slider-carousel__description">{!! Str::limit($slide['slideDescription'], 220) !!}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($multipleSlides)
                <div class="carousel-indicators mj-home-slider-carousel__indicators">
                    @foreach ($carouselSlides as $slide)
                        <button
                            type="button"
                            data-bs-target="#{{ $carouselId }}"
                            data-bs-slide-to="{{ $loop->index }}"
                            @class(['active' => $loop->first])
                            @if ($loop->first) aria-current="true" @endif
                            aria-label="{{ __('website.slide') }} {{ $loop->iteration }}"
                        ></button>
                    @endforeach
                </div>

                <button
                    class="carousel-control-prev mj-home-slider-carousel__control"
                    type="button"
                    data-bs-target="#{{ $carouselId }}"
                    data-bs-slide="prev"
                >
                    <span class="mj-home-slider-carousel__control-icon" aria-hidden="true"><i
                            class="bi bi-chevron-left"></i></span>
                    <span class="visually-hidden">{{ __('website.carousel_previous') }}</span>
                </button>
                <button
                    class="carousel-control-next mj-home-slider-carousel__control"
                    type="button"
                    data-bs-target="#{{ $carouselId }}"
                    data-bs-slide="next"
                >
                    <span class="mj-home-slider-carousel__control-icon" aria-hidden="true"><i
                            class="bi bi-chevron-right"></i></span>
                    <span class="visually-hidden">{{ __('website.carousel_next') }}</span>
                </button>
            @endif
        </div>
    </section>
@endif
