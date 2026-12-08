<?php
$showPrice = $showPrice ?? false;
$hasImage  = image_exists($product['main_image'] ?? null);
?>
<a href="<?= base_url('produk/' . $product['slug']) ?>" class="tp-product">
    <div class="tp-product-media">
        <?php if ($hasImage): ?>
            <img src="<?= base_url($product['main_image']) ?>"
                 alt="<?= esc($product['name'], 'attr') ?>" loading="lazy">
        <?php else: ?>
            <div class="tp-noimg" aria-hidden="true"><i class="bi bi-image"></i></div>
        <?php endif; ?>

        <div class="tp-product-caption">
            <span class="tp-product-name"><?= esc($product['name']) ?></span>
            <span class="tp-product-cat"><?= esc($product['category_name']) ?></span>
        </div>
    </div>

    <?php if ($showPrice): ?>
        <div class="tp-product-price">
            <span>Mulai dari</span>
            <strong><?= rupiah($product['min_price']) ?></strong>
        </div>
    <?php endif; ?>
</a>