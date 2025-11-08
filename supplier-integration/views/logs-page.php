<?php
/** @var array $logs */
?>
<div class="wrap">
    <h1><?php esc_html_e('Tedarikçi Logları', 'supplier-integration'); ?></h1>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('supplier_integration_download_logs'); ?>
        <input type="hidden" name="action" value="supplier_integration_download_logs" />
        <?php submit_button(__('Logları indir', 'supplier-integration'), 'secondary'); ?>
    </form>
    <pre class="supplier-log-area"><?php echo esc_html(implode("\n", $logs)); ?></pre>
</div>
