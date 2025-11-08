<?php
/** @var array $items */
/** @var bool $frontend */
?>
<div class="supplier-delivery-panel">
    <h2><?php esc_html_e('Teslimat Bilgisi', 'supplier-integration'); ?></h2>
    <?php if (empty($items)) : ?>
        <p><?php esc_html_e('Henüz teslimat bilgisi bulunmuyor.', 'supplier-integration'); ?></p>
    <?php else : ?>
        <?php foreach ($items as $item) : ?>
            <div class="supplier-delivery-item">
                <h3><?php echo esc_html($item['name']); ?></h3>
                <p><strong><?php esc_html_e('Durum:', 'supplier-integration'); ?></strong> <?php echo esc_html($item['status'] ?: 'pending'); ?></p>
                <?php if (! empty($item['content'])) : ?>
                    <p><strong><?php esc_html_e('Kodlar:', 'supplier-integration'); ?></strong><br /><?php echo nl2br(esc_html($item['content'])); ?></p>
                <?php endif; ?>
                <?php if (! empty($item['note'])) : ?>
                    <p><strong><?php esc_html_e('Not:', 'supplier-integration'); ?></strong><br /><?php echo nl2br(esc_html($item['note'])); ?></p>
                <?php endif; ?>
                <p><strong><?php esc_html_e('Tedarikçi Sipariş ID:', 'supplier-integration'); ?></strong> <?php echo esc_html($item['order_id']); ?></p>
                <p><strong><?php esc_html_e('Teslimat ID:', 'supplier-integration'); ?></strong> <?php echo esc_html($item['deliver_id']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
