<?php
/** @var array $schema */
?>
<div class="supplier-require-fields">
    <h3><?php esc_html_e('Zorunlu Bilgiler', 'supplier-integration'); ?></h3>
    <?php foreach ($schema as $field) :
        $identifier = sanitize_key($field['identifier'] ?? '');
        $title = $field['title'] ?? $identifier;
        $placeholder = $field['placeholder'] ?? '';
    ?>
        <p>
            <label for="supplier_require_<?php echo esc_attr($identifier); ?>"><?php echo esc_html($title); ?></label>
            <input type="text" id="supplier_require_<?php echo esc_attr($identifier); ?>" name="supplier_require[<?php echo esc_attr($identifier); ?>]" placeholder="<?php echo esc_attr($placeholder); ?>" required />
        </p>
    <?php endforeach; ?>
</div>
