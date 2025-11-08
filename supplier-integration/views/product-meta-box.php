<?php
/** @var int $post */
/** @var string $supplierId */
/** @var string $buyPrice */
/** @var string $source */
?>
<p>
    <label for="supplier_source"><?php esc_html_e('Tedarikçi', 'supplier-integration'); ?></label>
    <select name="supplier_source" id="supplier_source">
        <option value="">—</option>
        <option value="inovapin" <?php selected($source, 'inovapin'); ?>>Inovapin</option>
        <option value="lotus" <?php selected($source, 'lotus'); ?>>Lotus</option>
    </select>
</p>
<p><?php esc_html_e('Tedarikçi Ürün ID:', 'supplier-integration'); ?> <strong><?php echo esc_html((string) $supplierId); ?></strong></p>
<p><?php esc_html_e('Alış Fiyatı:', 'supplier-integration'); ?> <strong><?php echo esc_html(number_format_i18n((float) $buyPrice, 2)); ?></strong></p>
