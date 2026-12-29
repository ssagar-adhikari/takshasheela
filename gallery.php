<?php
require __DIR__ . '/includes/site.php';
require __DIR__ . '/includes/chronicles.php';
$images = chronicle_gallery();
render_header('Gallery', 'See the spaces, therapies, rooms, and quiet moments that shape Takshasheela.');
render_hero('A glimpse inside', 'Spaces made for quieter days.', 'See the atmosphere, people, and simple details that support a restorative stay.', 'hero--about');
?>
<section class="section"><div class="shell"><div class="section-heading section-heading--center" data-reveal><p class="eyebrow">The Aashram</p><h2>Healing has a texture, a pace, and a place.</h2><p class="lede">Warm light, natural materials, attentive hands, nourishing rituals, and room to breathe.</p></div>
<?php if ($images): ?><div class="gallery-grid"><?php foreach ($images as $image): ?><button class="gallery-item" type="button" data-lightbox="<?= e($image['image']) ?>" data-lightbox-alt="<?= e($image['alt']) ?>" data-reveal><img src="<?= e($image['image']) ?>" alt="<?= e($image['alt']) ?>" loading="lazy"></button><?php endforeach; ?></div><?php else: ?><p>No gallery images are published yet.</p><?php endif; ?>
</div></section>
<?php if ($images): ?><dialog class="gallery-dialog" id="gallery-dialog" aria-labelledby="gallery-dialog-title">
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
</dialog><?php endif; ?>
<?php render_cta('Picture yourself here', 'Talk with our team about dates, programs, and the kind of stay you need.'); render_footer(); ?>
