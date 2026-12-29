@extends('layouts.site')
@section('title', 'Gallery')
@section('description', 'See the spaces, therapies, rooms, and quiet moments that shape Takshasheela.')
@section('content')
@include('site.partials.hero', ['eyebrow' => 'A glimpse inside', 'heading' => 'Spaces made for quieter days.', 'copy' => 'See the atmosphere, people, and simple details that support a restorative stay.', 'variant' => 'hero--about'])
<section class="section"><div class="shell"><div class="section-heading section-heading--center" data-reveal><p class="eyebrow">The Aashram</p><h2>Healing has a texture, a pace, and a place.</h2><p class="lede">Warm light, natural materials, attentive hands, nourishing rituals, and room to breathe.</p></div>@if($images->isNotEmpty())<div class="gallery-grid">@foreach($images as $image)<button class="gallery-item" type="button" data-lightbox="{{ $image->imageUrl() }}" data-reveal><img src="{{ $image->imageUrl() }}" alt="{{ $image->image_alt }}" loading="lazy"></button>@endforeach</div>@else<p>No gallery images are published yet.</p>@endif</div></section>
@if($images->isNotEmpty())<dialog class="gallery-dialog" id="gallery-dialog" aria-labelledby="gallery-dialog-title">
    <header class="gallery-dialog__header">
        <h2 id="gallery-dialog-title">Gallery</h2>
        <span class="gallery-dialog__counter" data-gallery-counter aria-live="polite" aria-atomic="true"></span>
        <button class="dialog-close" type="button" data-dialog-close aria-label="Close gallery" autofocus><span aria-hidden="true">×</span></button>
    </header>
    <div class="gallery-dialog__stage" data-gallery-stage>
        <img data-gallery-image alt="" decoding="async">
        <p class="gallery-dialog__status" data-gallery-status role="status">Loading image…</p>
        <button class="gallery-nav gallery-nav--previous" type="button" data-gallery-previous aria-label="Previous image"><span aria-hidden="true">‹</span></button>
        <button class="gallery-nav gallery-nav--next" type="button" data-gallery-next aria-label="Next image"><span aria-hidden="true">›</span></button>
    </div>
    <footer class="gallery-dialog__footer">
        <p class="gallery-dialog__caption" data-gallery-caption></p>
        <span class="gallery-dialog__hint">Use ← → to browse</span>
    </footer>
</dialog>@endif
@include('site.partials.cta', ['eyebrow' => 'Picture yourself here', 'heading' => 'Talk with our team about dates, programs, and the kind of stay you need.'])
@endsection
