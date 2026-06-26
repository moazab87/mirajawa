@props([
    'backgroundImage' => null,
    'overlay' => true,
    'class' => '',
    'id' => null,
])

<section
    @class(array_filter(['mj-bg-section', $class, $backgroundImage ? 'mj-bg-section--image' : null]))
    @if($id) id="{{ $id }}" @endif
    @if($backgroundImage) style="--mj-bg-image: url('{{ $backgroundImage }}')" @endif
>
    @if($overlay && $backgroundImage)
        <div class="mj-bg-section__overlay" aria-hidden="true"></div>
    @endif
    <div class="mj-bg-section__content">
        {{ $slot }}
    </div>
</section>
