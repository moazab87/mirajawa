@props(['title', 'subtitle' => null, 'breadcrumbs' => [], 'backgroundImage' => null])

<section @class(['mj-page-hero', 'mj-about-page-hero' => (bool) $backgroundImage]) @if($backgroundImage) style="--mj-bg-image: url('{{ $backgroundImage }}')" @endif>
    @if($backgroundImage)
        <div class="mj-bg-section__overlay mj-page-hero__overlay" aria-hidden="true"></div>
    @endif
    <div class="mj-container mj-page-hero__inner">
        @include('web.partials.breadcrumb', ['items' => $breadcrumbs])
        <h1 class="mj-page-hero__title">{{ $title }}</h1>
        @if($subtitle)
            <p class="mj-page-hero__subtitle">{{ $subtitle }}</p>
        @endif
    </div>
</section>
